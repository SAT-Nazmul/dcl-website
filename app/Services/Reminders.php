<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\ComplianceItem;
use App\Models\EmailTemplate;
use App\Models\ReminderEmail;
use App\Models\ReminderRule;
use App\Models\User;
use App\Support\RichText;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class Reminders
{
    /** @var array<string, string> */
    public const SAMPLE = [
        'client_name' => 'Example Traders',
        'licence_type' => 'Trade License',
        'reference' => 'TL-0000',
        'expiry_date' => '15 Jan 2027',
        'days_left' => '15',
    ];

    /**
     * @param  array<string, string>  $values
     * @return array{subject: string, body: string}
     */
    public function fill(EmailTemplate $template, array $values): array
    {
        $bodyValues = $values;
        if (RichText::looksLikeHtml($template->body)) {
            $bodyValues = array_map(fn (string $value): string => e($value), $values);
        }

        return [
            'subject' => $this->replace($template->subject, $values),
            'body' => $this->replace($template->body, $bodyValues),
        ];
    }

    public function dispatchDue(): int
    {
        $today = now()->startOfDay();
        $sent = 0;
        $rules = $this->rulesByType(ReminderRule::query()->where('status', 'active')->with('template')->get());

        $items = ComplianceItem::query()
            ->with('client')
            ->where('reminders_enabled', true)
            ->whereDate('expiry_date', '>=', $today->copy()->subDay()->toDateString())
            ->whereHas('client')
            ->get();

        foreach ($items as $item) {
            $rule = $rules[$this->typeKey($item->type)] ?? null;
            if ($rule === null || $rule->template === null || $item->client_email === '') {
                continue;
            }

            foreach ($this->offsets($rule) as $offset) {
                $sendOn = $item->expiry_date->copy()->startOfDay()->subDays($offset);
                $isToday = $sendOn->equalTo($today);
                $isYesterday = $sendOn->equalTo($today->copy()->subDay());
                if (! $isToday && ! $isYesterday) {
                    continue;
                }
                if ($isToday && now()->format('H:i') < $this->sendTime($rule)) {
                    continue;
                }
                if ($this->alreadySent($item->id, $offset)) {
                    continue;
                }
                $this->deliver($item, $rule, $rule->template, $offset, null, 'reminder.automatic');
                $sent++;
            }
        }

        return $sent;
    }

    public function sendNow(ComplianceItem $item, ?int $userId): ReminderEmail
    {
        $item->loadMissing('client');
        $rule = $this->matchingRule($item);
        if ($item->client_email === '') {
            throw new \InvalidArgumentException('Add a client email on this item before sending.');
        }
        if ($rule === null) {
            throw new \InvalidArgumentException('No reminder rule matches this licence type.');
        }
        $rule->loadMissing('template');
        if ($rule->template === null) {
            throw new \InvalidArgumentException('Choose an email template on the matching rule before sending.');
        }

        return $this->deliver($item, $rule, $rule->template, $this->nextOffset($item, $rule), $userId, 'reminder.sent');
    }

    public function sendTest(EmailTemplate $template, User $user): ReminderEmail
    {
        $filled = $this->fill($template, self::SAMPLE);

        return $this->storeMail(
            item: null,
            rule: null,
            template: $template,
            recipient: $user->email,
            clientName: self::SAMPLE['client_name'],
            kind: 'Test · '.$template->name,
            offset: null,
            subject: '[Test] '.$filled['subject'],
            body: $filled['body'],
            userId: $user->id,
            action: 'reminder.tested',
        );
    }

    public function retry(ReminderEmail $email, int $userId): ReminderEmail
    {
        if ($email->status !== 'failed') {
            throw new \InvalidArgumentException('Only a failed email can be retried.');
        }

        $delivered = $this->transmit($email->recipient, $email->subject, $email->body);
        $email->status = $delivered ? 'sent' : 'failed';
        $email->error = $delivered ? null : 'The email could not be sent.';
        $email->sent_at = now();
        $email->save();
        AuditLog::record($userId, 'reminder.retried', ReminderEmail::class, $email->id, 'Retried '.$email->kind.' to '.$email->recipient);

        return $email;
    }

    /**
     * @return array<string, mixed>
     */
    public function overview(): array
    {
        $today = now()->startOfDay();
        $items = ComplianceItem::query()
            ->with(['client', 'assignee'])
            ->whereHas('client')
            ->whereDate('expiry_date', '>=', $today->copy()->subDays(30)->toDateString())
            ->orderBy('expiry_date')
            ->limit(50)
            ->get();
        $rules = $this->rulesByType(ReminderRule::query()->with('template')->orderBy('id')->get());

        return [
            'today' => $today->toDateString(),
            'expiring_in_7_days' => $this->expiringCount($today, 7),
            'expiring_in_15_days' => $this->expiringCount($today, 15),
            'sent_this_week' => ReminderEmail::query()
                ->where('status', 'sent')
                ->where('sent_at', '>=', $today->copy()->startOfWeek())
                ->count(),
            'failed' => ReminderEmail::query()->where('status', 'failed')->count(),
            'items' => $items->map(fn (ComplianceItem $item) => $this->upcomingRow($item, $rules[$this->typeKey($item->type)] ?? null))->values(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function itemPayload(ComplianceItem $item): array
    {
        $item->loadMissing(['client', 'assignee']);

        return [
            'id' => $item->id,
            'client_id' => $item->client_id,
            'client_name' => $item->client?->name,
            'type' => $item->type,
            'reference_no' => $item->reference_no,
            'issue_date' => $item->issue_date?->toDateString(),
            'expiry_date' => $item->expiry_date->toDateString(),
            'days_left' => $this->daysLeft($item->expiry_date),
            'client_email' => $item->client_email,
            'assigned_user_id' => $item->assigned_user_id,
            'assigned_name' => $item->assignee?->name,
            'reminders_enabled' => $item->reminders_enabled,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function rulePayload(ReminderRule $rule): array
    {
        $rule->loadMissing('template');
        $offsets = $this->offsets($rule);

        return [
            'id' => $rule->id,
            'name' => $rule->name,
            'applies_to' => $rule->applies_to,
            'send_time' => $this->sendTime($rule),
            'template_id' => $rule->email_template_id,
            'template_name' => $rule->template?->name,
            'offsets' => $offsets,
            'status' => $rule->status,
            'schedule' => $this->scheduleLabel($offsets, $rule->status),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function emailPayload(ReminderEmail $email, bool $withBody = false): array
    {
        $payload = [
            'id' => $email->id,
            'client_name' => $email->client_name,
            'recipient' => $email->recipient,
            'kind' => $email->kind,
            'status' => $email->status,
            'subject' => $email->subject,
            'error' => $email->error,
            'sent_at' => $email->sent_at?->toIso8601String(),
        ];
        if ($withBody) {
            $payload['body'] = $email->body;
        }

        return $payload;
    }

    /**
     * @param  iterable<int, ReminderRule>  $rules
     * @return array<string, ReminderRule>
     */
    private function rulesByType(iterable $rules): array
    {
        $byType = [];
        foreach ($rules as $rule) {
            $key = $this->typeKey($rule->applies_to);
            if (! isset($byType[$key])) {
                $byType[$key] = $rule;
            }
        }

        return $byType;
    }

    private function matchingRule(ComplianceItem $item): ?ReminderRule
    {
        return ReminderRule::query()->orderBy('id')->get()->first(
            fn (ReminderRule $rule) => $this->typeKey($rule->applies_to) === $this->typeKey($item->type)
        );
    }

    private function deliver(
        ComplianceItem $item,
        ReminderRule $rule,
        EmailTemplate $template,
        ?int $offset,
        ?int $userId,
        string $action,
    ): ReminderEmail {
        $item->loadMissing('client');
        $days = $this->daysLeft($item->expiry_date);
        $filled = $this->fill($template, [
            'client_name' => $item->client?->name ?? 'Client',
            'licence_type' => $item->type,
            'reference' => $item->reference_no ?: '—',
            'expiry_date' => $item->expiry_date->format('j M Y'),
            'days_left' => (string) max($days, 0),
        ]);

        return $this->storeMail(
            item: $item,
            rule: $rule,
            template: $template,
            recipient: $item->client_email,
            clientName: $item->client?->name,
            kind: $this->kind($item->type, $offset),
            offset: $offset,
            subject: $filled['subject'],
            body: $filled['body'],
            userId: $userId,
            action: $action,
        );
    }

    private function storeMail(
        ?ComplianceItem $item,
        ?ReminderRule $rule,
        ?EmailTemplate $template,
        string $recipient,
        ?string $clientName,
        string $kind,
        ?int $offset,
        string $subject,
        string $body,
        ?int $userId,
        string $action,
    ): ReminderEmail {
        $delivered = $this->transmit($recipient, $subject, $body);
        $email = ReminderEmail::query()->create([
            'compliance_item_id' => $item?->id,
            'client_id' => $item?->client_id,
            'reminder_rule_id' => $rule?->id,
            'email_template_id' => $template?->id,
            'client_name' => $clientName,
            'recipient' => $recipient,
            'kind' => $kind,
            'offset_days' => $offset,
            'subject' => $subject,
            'body' => $body,
            'status' => $delivered ? 'sent' : 'failed',
            'error' => $delivered ? null : 'The email could not be sent.',
            'sent_at' => now(),
        ]);
        AuditLog::record($userId, $action, ReminderEmail::class, $email->id, ucfirst($email->status).' '.$kind.' to '.$recipient);

        return $email;
    }

    private function transmit(string $recipient, string $subject, string $body): bool
    {
        try {
            Mail::html(RichText::html($body), function ($message) use ($recipient, $subject) {
                $message->to($recipient)->subject($subject);
            });

            return true;
        } catch (\Throwable $exception) {
            report($exception);

            return false;
        }
    }

    private function alreadySent(int $itemId, int $offset): bool
    {
        return ReminderEmail::query()
            ->where('compliance_item_id', $itemId)
            ->where('offset_days', $offset)
            ->where('status', 'sent')
            ->exists();
    }

    private function expiringCount(Carbon $today, int $days): int
    {
        return ComplianceItem::query()
            ->whereHas('client')
            ->whereDate('expiry_date', '>=', $today->toDateString())
            ->whereDate('expiry_date', '<=', $today->copy()->addDays($days)->toDateString())
            ->count();
    }

    /**
     * @return array<string, mixed>
     */
    private function upcomingRow(ComplianceItem $item, ?ReminderRule $rule): array
    {
        $days = $this->daysLeft($item->expiry_date);

        return [
            'id' => $item->id,
            'client_name' => $item->client?->name,
            'type' => $item->type,
            'expiry_date' => $item->expiry_date->toDateString(),
            'days_left' => $days,
            'next_email' => $this->nextLabel($item, $rule),
            'can_send' => $item->client_email !== '' && $rule?->email_template_id !== null,
        ];
    }

    private function nextLabel(ComplianceItem $item, ?ReminderRule $rule): string
    {
        if ($rule === null) {
            return 'No matching rule';
        }
        if (! $item->reminders_enabled) {
            return 'Reminders off';
        }
        if ($rule->status === 'manual' || $this->offsets($rule) === []) {
            return 'Manual send';
        }
        $offset = $this->nextOffset($item, $rule);
        if ($offset === null) {
            return 'No further reminder';
        }
        if ($offset === 0) {
            return 'On expiry date';
        }
        $sendOn = $item->expiry_date->copy()->startOfDay()->subDays($offset);
        $when = $sendOn->format($sendOn->year === now()->year ? 'j M' : 'j M Y');

        return $when.' ('.$offset.' '.Str::plural('day', $offset).' before)';
    }

    private function nextOffset(ComplianceItem $item, ReminderRule $rule): ?int
    {
        $today = now()->startOfDay();
        $chosen = null;
        $chosenOn = null;
        foreach ($this->offsets($rule) as $offset) {
            $sendOn = $item->expiry_date->copy()->startOfDay()->subDays($offset);
            if ($sendOn->lessThan($today)) {
                continue;
            }
            if ($chosenOn === null || $sendOn->lessThan($chosenOn)) {
                $chosen = $offset;
                $chosenOn = $sendOn;
            }
        }

        return $chosen;
    }

    /**
     * @param  list<int>  $offsets
     */
    public function scheduleLabel(array $offsets, string $status): string
    {
        if ($status === 'manual' || $offsets === []) {
            return 'Manual send';
        }

        $days = array_values(array_filter($offsets, fn (int $day) => $day > 0));
        rsort($days);
        $parts = [];
        if ($days !== []) {
            $labels = array_map(fn (int $day) => (string) $day, $days);
            if (count($labels) === 1) {
                $parts[] = $labels[0].' '.Str::plural('day', (int) $labels[0]).' before';
            } else {
                $last = array_pop($labels);
                $parts[] = implode(', ', $labels).' and '.$last.' days before';
            }
        }
        if (in_array(0, $offsets, true)) {
            $parts[] = 'on the expiry date';
        }

        return ucfirst(implode(', and ', $parts));
    }

    private function kind(string $type, ?int $offset): string
    {
        if ($offset === null) {
            return $type.' · sent now';
        }
        if ($offset === 0) {
            return $type.' · on the expiry date';
        }

        return $type.' · '.$offset.' '.Str::plural('day', $offset).' before';
    }

    /**
     * @param  array<string, string>  $values
     */
    private function replace(string $text, array $values): string
    {
        return (string) preg_replace_callback('/\{([a-z_]+)\}/i', function (array $match) use ($values) {
            return $values[strtolower($match[1])] ?? $match[0];
        }, $text);
    }

    private function daysLeft(Carbon $expiry): int
    {
        return (int) round(($expiry->copy()->startOfDay()->timestamp - now()->startOfDay()->timestamp) / 86400);
    }

    /**
     * @return list<int>
     */
    private function offsets(ReminderRule $rule): array
    {
        return collect($rule->offsets ?? [])
            ->map(fn ($day) => (int) $day)
            ->unique()
            ->sortDesc()
            ->values()
            ->all();
    }

    private function sendTime(ReminderRule $rule): string
    {
        return substr((string) $rule->send_time, 0, 5);
    }

    private function typeKey(string $value): string
    {
        return Str::lower(trim($value));
    }
}
