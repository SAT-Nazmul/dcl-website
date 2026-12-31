<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Client;
use App\Models\ClientImage;
use App\Models\ClientImport;
use App\Services\ClientImporter;
use App\Support\RichText;
use App\Support\StoredImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ClientController extends Controller
{
    /** @var list<string> */
    public const COUNTRIES = [
        'Bangladesh', 'India', 'Nepal', 'Bhutan', 'Pakistan', 'Sri Lanka', 'Maldives',
        'United Arab Emirates', 'Saudi Arabia', 'Qatar', 'Singapore', 'Malaysia',
        'United Kingdom', 'United States', 'Canada', 'Australia',
    ];

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $type = (string) $request->query('type', '');
        $status = (string) $request->query('status', '');

        $clients = Client::query()
            ->with('contacts')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('name', 'like', "%{$q}%")
                        ->orWhere('client_code', 'like', "%{$q}%")
                        ->orWhere('address', 'like', "%{$q}%")
                        ->orWhere('city', 'like', "%{$q}%")
                        ->orWhereHas('contacts', fn ($contacts) => $contacts->where('value', 'like', "%{$q}%"));
                });
            })
            ->when(in_array($type, ['individual', 'company'], true), fn ($query) => $query->where('type', $type))
            ->when(in_array($status, ['active', 'inactive', 'archived'], true), fn ($query) => $query->where('status', $status))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $deleting = null;
        if ($request->filled('delete') && $request->user()->hasPermission('clients.manage')) {
            $deleting = Client::query()->find($request->integer('delete'));
        }

        return view('backend.clients.index', compact('clients', 'q', 'type', 'status', 'deleting'));
    }

    public function create(): View
    {
        return view('backend.clients.form', [
            'client' => new Client(['type' => 'individual', 'status' => 'active', 'country' => 'Bangladesh']),
            'email' => '',
            'phone' => '',
            'countries' => self::COUNTRIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $client = DB::transaction(function () use ($request, $data) {
            $code = trim((string) $request->input('client_code', ''));
            $client = Client::query()->create([
                ...$data,
                'client_code' => $code !== '' ? $code : 'pending',
            ]);
            if ($code === '') {
                $client->update(['client_code' => 'C-'.str_pad((string) $client->id, 5, '0', STR_PAD_LEFT)]);
            }
            $this->syncContacts($client, $request);
            $this->syncImages($request, $client);

            return $client;
        });
        AuditLog::record($request->user()->id, 'client.created', Client::class, $client->id, 'Created '.$client->client_code);

        return $this->saved($request, $client->name.' was saved');
    }

    public function edit(Client $client): View
    {
        $client->load(['contacts', 'images']);

        return view('backend.clients.form', [
            'client' => $client,
            'email' => $this->contact($client, 'email'),
            'phone' => $this->contact($client, 'phone'),
            'countries' => in_array($client->country, self::COUNTRIES, true) || $client->country === null
                ? self::COUNTRIES
                : array_merge([$client->country], self::COUNTRIES),
        ]);
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        $client->fill($this->validated($request, $client));
        if ($request->user()->hasPermission('clients.manage') && trim((string) $request->input('client_code', '')) !== '') {
            $client->client_code = trim((string) $request->input('client_code'));
        }
        $client->save();
        $this->syncContacts($client, $request);
        $this->syncImages($request, $client);
        AuditLog::record($request->user()->id, 'client.updated', Client::class, $client->id, 'Updated '.$client->client_code);

        return $this->saved($request, $client->name.' was saved');
    }

    public function emailForm(Client $client): View
    {
        $client->load('contacts');

        return view('backend.clients.email', [
            'client' => $client,
            'email' => $this->contact($client, 'email'),
        ]);
    }

    public function sendEmail(Request $request, Client $client): RedirectResponse
    {
        $client->load('contacts');
        $email = $this->contact($client, 'email');
        if ($email === '') {
            return redirect()->route('admin.clients.email', $client)->with('toast', 'This client has no email address.');
        }

        $request->merge(['body' => RichText::incoming($request->input('body'))]);
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'max:20000'],
        ]);

        try {
            $html = RichText::html($data['body']);
            Mail::html($html, function ($message) use ($email, $data) {
                $message->to($email)->subject($data['subject']);
            });
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('admin.clients.email', $client)->withInput()->with('toast', 'The email could not be sent.');
        }

        AuditLog::record($request->user()->id, 'client.emailed', Client::class, $client->id, 'Emailed '.$client->name);

        return redirect()->route('admin.clients.index')->with('toast', 'Email sent to '.$client->name);
    }

    public function destroy(Request $request, Client $client): RedirectResponse
    {
        $name = $client->name;
        $code = $client->client_code;
        $client->delete();
        AuditLog::record($request->user()->id, 'client.deleted', Client::class, $client->id, 'Deleted '.$code);

        return redirect()->route('admin.clients.index')->with('toast', $name.' was deleted');
    }

    public function template(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ClientImporter::HEADERS);
            fclose($handle);
        }, 'client-import-template.csv', ['Content-Type' => 'text/csv']);
    }

    public function importForm(): View
    {
        return view('backend.clients.import', ['result' => session('import_result')]);
    }

    public function import(Request $request, ClientImporter $importer): RedirectResponse
    {
        $request->validate(['file' => ['required', 'file', 'mimes:csv,txt', 'max:5120']]);
        $csv = $request->file('file')->get();
        $preview = $importer->preview($csv);
        $import = ClientImport::query()->create([
            'user_id' => $request->user()->id,
            'filename' => $request->file('file')->getClientOriginalName(),
            'status' => 'previewed',
            'rows' => $preview['rows'],
            'summary' => $preview['summary'],
        ]);
        $result = $importer->commit($import);
        $import->update(['status' => 'committed', 'summary' => $result]);

        return redirect()->route('admin.clients.import')->with('import_result', $result)->with('toast', $result['created'].' clients imported');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Client $client = null): array
    {
        $sensitive = $request->user()->hasPermission('clients.sensitive');
        $rules = [
            'name' => ['required', 'string', 'max:160'],
            'type' => ['required', Rule::in(['individual', 'company'])],
            'status' => ['required', Rule::in(['active', 'inactive', 'archived'])],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'country' => ['nullable', 'string', 'max:80'],
            'city' => ['nullable', 'string', 'max:80'],
            'address' => ['nullable', 'string', 'max:240'],
            'notes' => ['nullable', 'string', 'max:2000'],
            ...StoredImage::rules('images', true),
            'client_code' => ['nullable', 'string', 'max:40', 'regex:/^[A-Za-z0-9][A-Za-z0-9-]*$/', Rule::unique('clients', 'client_code')->ignore($client?->id)],
        ];
        if ($sensitive) {
            $rules['tin'] = ['nullable', 'string', 'max:40'];
            $rules['bin'] = ['nullable', 'string', 'max:40'];
            $rules['company_registration'] = ['nullable', 'string', 'max:80'];
            $rules['license_references'] = ['nullable', 'string', 'max:2000'];
        }

        $data = $request->validate($rules);
        unset($data['email'], $data['phone'], $data['client_code'], $data['images'], $data['remove_images']);
        if (! $sensitive && $client) {
            unset($data['tin'], $data['bin'], $data['company_registration'], $data['license_references']);
        }

        return $data;
    }

    private function syncImages(Request $request, Client $client): void
    {
        $remove = array_filter(array_map('intval', (array) $request->input('remove_images', [])));
        if ($remove !== []) {
            $client->images()->whereIn('id', $remove)->get()->each(function (ClientImage $image) {
                Storage::disk('public')->delete($image->path);
                $image->delete();
            });
        }
        foreach ($request->file('images', []) as $file) {
            $client->images()->create([
                'path' => $file->store('clients', 'public'),
                'original_name' => $file->getClientOriginalName(),
            ]);
        }
    }

    private function saved(Request $request, string $message): RedirectResponse
    {
        if ($request->boolean('another')) {
            return redirect()->route('admin.clients.create')->with('toast', $message);
        }

        return redirect()->route('admin.clients.index')->with('toast', $message);
    }

    private function syncContacts(Client $client, Request $request): void
    {
        foreach (['email', 'phone'] as $kind) {
            $value = trim((string) $request->input($kind, ''));
            $client->contacts()->where('kind', $kind)->delete();
            if ($value !== '') {
                $client->contacts()->create(['kind' => $kind, 'value' => $value, 'is_primary' => true]);
            }
        }
    }

    private function contact(Client $client, string $kind): string
    {
        return (string) ($client->contacts->first(fn ($contact) => $contact->kind === $kind && $contact->is_primary)?->value
            ?? $client->contacts->firstWhere('kind', $kind)?->value
            ?? '');
    }
}
