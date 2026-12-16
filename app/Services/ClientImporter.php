<?php

namespace App\Services;

use App\Models\Client;
use App\Models\ClientContact;
use App\Models\ClientImport;

class ClientImporter
{
    /** @var list<string> */
    public const HEADERS = [
        'client_type',
        'name',
        'contact_person',
        'designation',
        'country',
        'address',
        'preferred_language',
        'time_zone',
        'status',
        'primary_email',
        'additional_emails',
        'primary_phone',
        'additional_phones',
        'tin',
        'bin',
        'company_registration',
        'license_references',
        'notes',
    ];

    /**
     * A matching email or phone skips the row. A matching name is only a warning.
     * Existing clients are never updated by an import.
     *
     * @return array{rows: list<array<string, mixed>>, summary: array{create: int, skip: int, invalid: int}}
     */
    public function preview(string $csv): array
    {
        $parsed = $this->parse($csv);
        $seenEmails = [];
        $seenPhones = [];
        $rows = [];
        $summary = ['create' => 0, 'skip' => 0, 'invalid' => 0];

        foreach ($parsed as $row) {
            $messages = $row['errors'];
            $email = $this->email($row['data']['primary_email'] ?? '');
            $phone = $this->phone($row['data']['primary_phone'] ?? '');
            $outcome = 'create';

            if ($messages !== []) {
                $outcome = 'invalid';
            } elseif (($email !== '' && isset($seenEmails[$email])) || ($phone !== '' && isset($seenPhones[$phone]))) {
                $outcome = 'skip';
                $messages[] = 'This email or phone is repeated in the file.';
            } elseif ($this->exists($email, $phone)) {
                $outcome = 'skip';
                $messages[] = 'An existing client already uses this email or phone. The import does not overwrite it.';
            } else {
                $name = trim((string) ($row['data']['name'] ?? ''));
                if ($name !== '' && Client::query()->whereRaw('lower(name) = ?', [mb_strtolower($name)])->exists()) {
                    $messages[] = 'A client with this name already exists. The name is not treated as a duplicate, so this row can still be created.';
                }
                if ($email === '' && $phone === '') {
                    $messages[] = 'This row has no email or phone, so a later file cannot match it.';
                }
            }

            if ($email !== '') {
                $seenEmails[$email] = true;
            }
            if ($phone !== '') {
                $seenPhones[$phone] = true;
            }

            $summary[$outcome]++;
            $rows[] = [
                'line' => $row['line'],
                'name' => (string) ($row['data']['name'] ?? ''),
                'outcome' => $outcome,
                'messages' => $messages,
                'data' => $row['data'],
            ];
        }

        return ['rows' => $rows, 'summary' => $summary];
    }

    /**
     * @return array{created: int, skipped: int, failed: int, updated: int, succeeded: list<array<string, mixed>>, failures: list<array<string, mixed>>}
     */
    public function commit(ClientImport $import): array
    {
        $created = 0;
        $skipped = 0;
        $failed = 0;
        $succeeded = [];
        $failures = [];

        foreach ($import->rows as $row) {
            if (($row['outcome'] ?? '') === 'invalid') {
                $failed++;
                $failures[] = $this->listedRow($row, $this->reason($row, 'This row is not valid.'));

                continue;
            }
            if (($row['outcome'] ?? '') === 'skip') {
                $skipped++;
                $failures[] = $this->listedRow($row, $this->reason($row, 'This row was skipped.'));

                continue;
            }

            $data = $row['data'] ?? [];
            $email = $this->email((string) ($data['primary_email'] ?? ''));
            $phone = $this->phone((string) ($data['primary_phone'] ?? ''));

            if ($this->exists($email, $phone)) {
                $skipped++;
                $failures[] = $this->listedRow($row, 'An existing client already uses this email or phone.');

                continue;
            }

            $client = Client::query()->create([
                'client_code' => 'pending',
                'type' => $data['client_type'],
                'name' => $data['name'],
                'contact_person' => $data['contact_person'] ?: null,
                'designation' => $data['designation'] ?: null,
                'country' => $data['country'] ?: null,
                'address' => $data['address'] ?: null,
                'preferred_language' => $data['preferred_language'] ?: null,
                'time_zone' => $data['time_zone'] ?: null,
                'status' => $data['status'] ?: 'active',
                'tin' => $data['tin'] ?: null,
                'bin' => $data['bin'] ?: null,
                'company_registration' => $data['company_registration'] ?: null,
                'license_references' => $data['license_references'] ?: null,
                'notes' => $data['notes'] ?: null,
            ]);
            $code = 'C-'.str_pad((string) $client->id, 5, '0', STR_PAD_LEFT);
            $client->update(['client_code' => $code]);
            $this->storeContacts($client->id, $data);
            $created++;
            $succeeded[] = $this->listedRow($row, null, $code);
        }

        return [
            'created' => $created,
            'skipped' => $skipped,
            'failed' => $failed,
            'updated' => 0,
            'succeeded' => $succeeded,
            'failures' => $failures,
        ];
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>
     */
    private function listedRow(array $row, ?string $reason = null, ?string $code = null): array
    {
        $data = is_array($row['data'] ?? null) ? $row['data'] : [];
        $listed = [
            'line' => $row['line'] ?? null,
            'name' => (string) ($data['name'] ?? $row['name'] ?? ''),
            'email' => (string) ($data['primary_email'] ?? ''),
            'phone' => (string) ($data['primary_phone'] ?? ''),
        ];
        if ($reason !== null) {
            $listed['reason'] = $reason;
        }
        if ($code !== null) {
            $listed['client_code'] = $code;
        }

        return $listed;
    }

    /**
     * @param  array<string, mixed>  $row
     */
    private function reason(array $row, string $fallback): string
    {
        $messages = array_values(array_filter($row['messages'] ?? [], fn ($message) => is_string($message) && $message !== ''));

        return $messages === [] ? $fallback : implode(' ', $messages);
    }

    /**
     * @return list<array{line: int, data: array<string, string>, errors: list<string>}>
     */
    private function parse(string $csv): array
    {
        $handle = fopen('php://temp', 'r+');
        fwrite($handle, $csv);
        rewind($handle);
        $header = fgetcsv($handle);
        if (! is_array($header) || array_map(fn ($value) => trim((string) $value), $header) !== self::HEADERS) {
            fclose($handle);

            throw new \InvalidArgumentException('The file must use the client import template columns, in that order.');
        }

        $rows = [];
        $line = 1;
        while (($cells = fgetcsv($handle)) !== false) {
            $line++;
            if ($cells === [null] || (count($cells) === 1 && trim((string) $cells[0]) === '')) {
                continue;
            }
            $data = [];
            foreach (self::HEADERS as $index => $column) {
                $data[$column] = trim((string) ($cells[$index] ?? ''));
            }
            $rows[] = ['line' => $line, 'data' => $data, 'errors' => $this->errors($data)];
        }
        fclose($handle);

        return $rows;
    }

    /**
     * @param  array<string, string>  $data
     * @return list<string>
     */
    private function errors(array $data): array
    {
        $errors = [];
        if (! in_array($data['client_type'], ['individual', 'company'], true)) {
            $errors[] = 'client_type must be individual or company.';
        }
        if (mb_strlen($data['name']) < 2) {
            $errors[] = 'name is required.';
        }
        if ($data['status'] !== '' && ! in_array($data['status'], ['active', 'inactive', 'archived'], true)) {
            $errors[] = 'status must be active, inactive, or archived.';
        }
        if ($data['primary_email'] !== '' && filter_var($data['primary_email'], FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = 'primary_email is not a valid email.';
        }

        return $errors;
    }

    private function exists(string $email, string $phone): bool
    {
        if ($email !== '' && ClientContact::query()->where('kind', 'email')->where('value', $email)->exists()) {
            return true;
        }

        if ($phone === '') {
            return false;
        }

        return ClientContact::query()
            ->where('kind', 'phone')
            ->get(['value'])
            ->contains(fn (ClientContact $contact) => $this->phone($contact->value) === $phone);
    }

    /**
     * @param  array<string, string>  $data
     */
    private function storeContacts(int $clientId, array $data): void
    {
        $emails = array_filter(array_map(
            fn (string $email) => $this->email($email),
            [$data['primary_email'], ...$this->split($data['additional_emails'])],
        ));
        $phones = array_filter([$data['primary_phone'], ...$this->split($data['additional_phones'])]);
        $primaryEmail = $this->email($data['primary_email']);

        foreach (array_values(array_unique($emails)) as $index => $email) {
            ClientContact::query()->create([
                'client_id' => $clientId,
                'kind' => 'email',
                'value' => $email,
                'is_primary' => $email === $primaryEmail || ($primaryEmail === '' && $index === 0),
            ]);
        }

        foreach (array_values($phones) as $index => $phone) {
            ClientContact::query()->create([
                'client_id' => $clientId,
                'kind' => 'phone',
                'value' => trim($phone),
                'is_primary' => $index === 0,
            ]);
        }
    }

    /** @return list<string> */
    private function split(string $value): array
    {
        if ($value === '') {
            return [];
        }

        return array_map('trim', explode(';', $value));
    }

    private function email(string $value): string
    {
        return mb_strtolower(trim($value));
    }

    /**
     * Digits only, without the Bangladesh country code or a trunk 0.
     * 018…, 88018…, and +88018… then match. The stored number is left as typed.
     */
    private function phone(string $value): string
    {
        $digits = preg_replace('/\D+/', '', $value) ?? '';

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }
        if (str_starts_with($digits, '880') && strlen($digits) > 10) {
            $digits = substr($digits, 3);
        }
        if (str_starts_with($digits, '0') && strlen($digits) >= 10) {
            $digits = substr($digits, 1);
        }

        return $digits;
    }
}
