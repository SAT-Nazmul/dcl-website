<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ComplianceItem;
use App\Models\EmailTemplate;
use App\Models\ReminderEmail;
use App\Models\ReminderRule;
use App\Models\User;
use App\Services\Reminders;
use App\Support\RichText;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class EmailController extends Controller
{
    public function upcoming(Reminders $reminders): View
    {
        return view('backend.email.upcoming', ['overview' => $reminders->overview()]);
    }

    public function send(Request $request, ComplianceItem $item, Reminders $reminders): RedirectResponse
    {
        try {
            $email = $reminders->sendNow($item, $request->user()->id);
            $message = $email->status === 'failed'
                ? ($email->error ?: 'The email could not be sent.')
                : 'Reminder sent to '.($item->client?->name ?? 'the client');
        } catch (Throwable $exception) {
            report($exception);
            $message = 'The email could not be sent.';
        }

        return back()->with('toast', $message);
    }

    public function items(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $items = ComplianceItem::query()
            ->with('client')
            ->when($q !== '', fn ($query) => $query->where(function ($inner) use ($q) {
                $inner->where('type', 'like', "%{$q}%")
                    ->orWhere('reference_no', 'like', "%{$q}%")
                    ->orWhere('client_email', 'like', "%{$q}%")
                    ->orWhereHas('client', fn ($client) => $client->where('name', 'like', "%{$q}%"));
            }))
            ->orderBy('expiry_date')
            ->paginate(15)
            ->withQueryString();

        return view('backend.email.items', compact('items', 'q'));
    }

    public function createItem(): View
    {
        return view('backend.email.item-form', [
            'item' => new ComplianceItem(['reminders_enabled' => true]),
            'clients' => Client::query()->orderBy('name')->get(['id', 'name']),
            'staff' => User::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function storeItem(Request $request): RedirectResponse
    {
        ComplianceItem::query()->create($this->itemData($request));

        return redirect()->route('admin.email.items')->with('toast', 'Expiry date saved');
    }

    public function editItem(ComplianceItem $item): View
    {
        return view('backend.email.item-form', [
            'item' => $item,
            'clients' => Client::query()->orderBy('name')->get(['id', 'name']),
            'staff' => User::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function updateItem(Request $request, ComplianceItem $item): RedirectResponse
    {
        $item->update($this->itemData($request));

        return redirect()->route('admin.email.items')->with('toast', 'Expiry date saved');
    }

    public function rules(Reminders $reminders): View
    {
        $rules = ReminderRule::query()->with('template')->orderBy('name')->get()
            ->map(fn (ReminderRule $rule) => $reminders->rulePayload($rule));

        return view('backend.email.rules', ['rules' => $rules]);
    }

    public function createRule(): View
    {
        return view('backend.email.rule-form', [
            'rule' => new ReminderRule(['status' => 'active', 'offsets' => [30, 15, 7]]),
            'templates' => EmailTemplate::query()->orderBy('name')->get(),
        ]);
    }

    public function storeRule(Request $request): RedirectResponse
    {
        ReminderRule::query()->create($this->ruleData($request));

        return redirect()->route('admin.email.rules')->with('toast', 'Reminder rule saved');
    }

    public function editRule(ReminderRule $rule): View
    {
        return view('backend.email.rule-form', [
            'rule' => $rule,
            'templates' => EmailTemplate::query()->orderBy('name')->get(),
        ]);
    }

    public function updateRule(Request $request, ReminderRule $rule): RedirectResponse
    {
        $rule->update($this->ruleData($request));

        return redirect()->route('admin.email.rules')->with('toast', 'Reminder rule saved');
    }

    public function templates(): View
    {
        return view('backend.email.templates', [
            'templates' => EmailTemplate::query()->orderBy('name')->get(),
        ]);
    }

    public function createTemplate(): View
    {
        return view('backend.email.template-form', ['template' => new EmailTemplate]);
    }

    public function storeTemplate(Request $request): RedirectResponse
    {
        $request->merge(['body' => RichText::incoming($request->input('body'))]);
        EmailTemplate::query()->create($request->validate([
            'name' => ['required', 'string', 'max:120'],
            'subject' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string'],
        ]));

        return redirect()->route('admin.email.templates')->with('toast', 'Template saved');
    }

    public function editTemplate(EmailTemplate $template): View
    {
        return view('backend.email.template-form', compact('template'));
    }

    public function updateTemplate(Request $request, EmailTemplate $template): RedirectResponse
    {
        $request->merge(['body' => RichText::incoming($request->input('body'))]);
        $template->update($request->validate([
            'name' => ['required', 'string', 'max:120'],
            'subject' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string'],
        ]));

        return redirect()->route('admin.email.templates')->with('toast', 'Template saved');
    }

    public function log(Request $request, Reminders $reminders): View
    {
        $emails = ReminderEmail::query()->latest('id')->paginate(15)->withQueryString();

        return view('backend.email.log', [
            'emails' => $emails,
            'rows' => $emails->getCollection()->map(fn (ReminderEmail $email) => $reminders->emailPayload($email)),
        ]);
    }

    public function showLog(ReminderEmail $email, Reminders $reminders): View
    {
        return view('backend.email.log-show', ['email' => $reminders->emailPayload($email, true)]);
    }

    /**
     * @return array<string, mixed>
     */
    private function itemData(Request $request): array
    {
        $data = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'type' => ['required', 'string', 'max:80'],
            'reference_no' => ['nullable', 'string', 'max:80'],
            'issue_date' => ['nullable', 'date'],
            'expiry_date' => ['required', 'date'],
            'client_email' => ['nullable', 'email', 'max:160'],
            'assigned_user_id' => ['nullable', 'exists:users,id'],
        ]);
        $data['reminders_enabled'] = $request->boolean('reminders_enabled');

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function ruleData(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'applies_to' => ['required', 'string', 'max:80'],
            'send_time' => ['required', 'date_format:H:i'],
            'email_template_id' => ['nullable', 'exists:email_templates,id'],
            'offsets' => ['nullable', 'string', 'max:80'],
            'status' => ['required', Rule::in(['active', 'paused', 'manual'])],
        ]);
        $data['offsets'] = collect(explode(',', (string) ($data['offsets'] ?? '')))
            ->map(fn ($value) => (int) trim($value))
            ->filter(fn ($value) => $value > 0)
            ->values()
            ->all();

        return $data;
    }
}
