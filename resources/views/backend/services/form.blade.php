@extends('layouts.backend')

@section('title', $service->exists ? 'Edit service' : 'New service')

@section('content')
  @php $isNew = ! $service->exists; @endphp
  <form class="client-form" method="post" action="{{ $isNew ? route('admin.services.store') : route('admin.services.update', $service) }}">
    @csrf
    @unless ($isNew) @method('PUT') @endunless
    <header class="client-form-head">
      <div>
        <p class="client-crumb"><a href="{{ route('admin.services.index') }}">Services</a><span>/</span>{{ $isNew ? 'New service' : $service->name }}</p>
        <h1>{{ $isNew ? 'New service' : 'Edit service' }}</h1>
        <p>Fields marked * are required.</p>
      </div>
      <div class="client-form-actions">
        <a class="admin-btn ghost" href="{{ route('admin.services.index') }}">Cancel</a>
        <button class="admin-btn solid" type="submit">Save</button>
      </div>
    </header>
    @if ($errors->any())<p class="form-error">Please correct the highlighted fields.</p>@endif
    <section class="client-form-grid">
      <div class="client-card">
        <h2>Service</h2>
        <div class="client-fields">
          <label class="client-field">Name *<input name="name" value="{{ old('name', $service->name) }}" required>@error('name')<small class="client-field-error">{{ $message }}</small>@enderror</label>
          <label class="client-field">Slug<input name="slug" value="{{ old('slug', $service->slug) }}"><small>Leave blank to generate from the name.</small></label>
          <label class="client-field is-wide">Summary *<input name="summary" value="{{ old('summary', $service->summary) }}" required></label>
          <label class="client-field is-wide">Description *<textarea name="body" rows="6" required>{{ old('body', $service->body) }}</textarea></label>
          <label class="client-field">Group name *<input name="group_name" value="{{ old('group_name', $service->group_name) }}" required></label>
          <label class="client-field">Group summary *<input name="group_summary" value="{{ old('group_summary', $service->group_summary) }}" required></label>
        </div>
      </div>
      <div>
        <div class="client-card">
          <h2>Publishing</h2>
          <div class="client-fields">
            <label class="client-field">Status
              <select name="status">
                @foreach (['draft' => 'Draft', 'published' => 'Published'] as $value => $label)
                  <option value="{{ $value }}" @selected(old('status', $service->status ?: 'draft') === $value)>{{ $label }}</option>
                @endforeach
              </select>
            </label>
            <label class="client-field">Display order<input name="display_order" type="number" min="0" value="{{ old('display_order', $service->display_order ?? 0) }}"><small>Lower numbers appear first.</small></label>
            <label class="client-field is-wide">SEO title<input name="seo_title" value="{{ old('seo_title', $service->seo_title) }}"></label>
            <label class="client-field is-wide">SEO description<textarea name="seo_description" rows="3">{{ old('seo_description', $service->seo_description) }}</textarea></label>
          </div>
        </div>
      </div>
    </section>
  </form>
@endsection
