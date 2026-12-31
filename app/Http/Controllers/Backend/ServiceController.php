<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Support\RichText;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $services = Service::query()
            ->when($q !== '', fn ($query) => $query->where(function ($inner) use ($q) {
                $inner->where('name', 'like', "%{$q}%")->orWhere('summary', 'like', "%{$q}%")->orWhere('group_name', 'like', "%{$q}%")->orWhere('slug', 'like', "%{$q}%");
            }))
            ->when(in_array($status, ['published', 'draft'], true), fn ($query) => $query->where('status', $status))
            ->orderBy('display_order')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();
        $deleting = $request->filled('delete') ? Service::query()->find($request->integer('delete')) : null;

        return view('backend.services.index', compact('services', 'q', 'status', 'deleting'));
    }

    public function create(): View
    {
        return view('backend.services.form', ['service' => new Service(['status' => 'draft', 'display_order' => 0])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $service = Service::query()->create($this->validated($request));

        return $this->saved($request, $service->name.' was saved');
    }

    public function edit(Service $service): View
    {
        return view('backend.services.form', compact('service'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $service->update($this->validated($request, $service));

        return $this->saved($request, $service->name.' was saved');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $name = $service->name;
        $service->delete();

        return redirect()->route('admin.services.index')->with('toast', $name.' was deleted');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Service $service = null): array
    {
        $request->merge(['body' => RichText::incoming($request->input('body'))]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:160', Rule::unique('services', 'slug')->ignore($service?->id)],
            'summary' => ['required', 'string', 'max:240'],
            'body' => ['required', 'string', 'max:20000'],
            'group_name' => ['required', 'string', 'max:160'],
            'group_summary' => ['required', 'string', 'max:240'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'seo_title' => ['nullable', 'string', 'max:160'],
            'seo_description' => ['nullable', 'string', 'max:240'],
        ]);
        $data['slug'] = Str::slug($data['slug'] ?: $data['name']);
        $data['group_slug'] = Str::slug($data['group_name']);
        $data['display_order'] = (int) ($data['display_order'] ?? 0);

        return $data;
    }

    private function saved(Request $request, string $message): RedirectResponse
    {
        if ($request->boolean('another')) {
            return redirect()->route('admin.services.create')->with('toast', $message);
        }

        return redirect()->route('admin.services.index')->with('toast', $message);
    }
}
