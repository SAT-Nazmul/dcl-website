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
        <p>{{ $isNew ? 'Add a service to the catalogue. Fields marked * are required.' : 'Update this service. Fields marked * are required.' }}</p>
      </div>
      <div class="client-form-actions">
        <a class="admin-btn ghost" href="{{ route('admin.services.index') }}">Cancel</a>
        <button class="admin-btn solid" type="submit"><x-check-icon /> Save service</button>
      </div>
    </header>
    @if ($errors->any())<p class="form-error">Please correct the highlighted fields.</p>@endif
    <section class="client-form-grid" aria-label="Service details">
      <div>
        <div class="client-card">
          <h2>Service</h2>
          <p class="client-card-hint">The name and copy visitors see on the public site.</p>
          <div class="client-fields">
            <label class="client-field">Name *<input name="name" value="{{ old('name', $service->name) }}" placeholder="e.g. VAT Registration" required>@error('name')<small class="client-field-error">{{ $message }}</small>@enderror</label>
            <label class="client-field">Slug<input name="slug" value="{{ old('slug', $service->slug) }}" placeholder="vat-registration"><small>Leave blank to generate from the name.</small>@error('slug')<small class="client-field-error">{{ $message }}</small>@enderror</label>
            <label class="client-field is-wide">Summary *<input name="summary" value="{{ old('summary', $service->summary) }}" placeholder="One short line for cards and search" maxlength="240" required>@error('summary')<small class="client-field-error">{{ $message }}</small>@enderror</label>
            <div class="client-field is-wide">Description *
              <x-rich-editor name="body" :value="old('body', $service->body)" placeholder="The full description for the service page" />
              @error('body')<small class="client-field-error">{{ $message }}</small>@enderror
            </div>
          </div>
        </div>
        <div class="client-card">
          <h2>Group</h2>
          <p class="client-card-hint">Services in the same group appear together on the public site.</p>
          <div class="client-fields">
            <label class="client-field">Group name *<input name="group_name" value="{{ old('group_name', $service->group_name) }}" placeholder="e.g. Tax, VAT & TIN" required>@error('group_name')<small class="client-field-error">{{ $message }}</small>@enderror</label>
            <label class="client-field">Group summary *<input name="group_summary" value="{{ old('group_summary', $service->group_summary) }}" placeholder="Short line for the group" maxlength="240" required>@error('group_summary')<small class="client-field-error">{{ $message }}</small>@enderror</label>
          </div>
        </div>
      </div>
      <div>
        <div class="client-card">
          <h2>Publishing</h2>
          <p class="client-card-hint">Draft services stay off the public site.</p>
          <div class="client-fields publishing-fields">
            <label class="client-field">Status
              <select name="status">
                @foreach (['draft' => 'Draft', 'published' => 'Published'] as $value => $label)
                  <option value="{{ $value }}" @selected(old('status', $service->status ?: 'draft') === $value)>{{ $label }}</option>
                @endforeach
              </select>
            </label>
            <label class="client-field">Display order<input name="display_order" inputmode="numeric" value="{{ old('display_order', $service->display_order ?? 0) }}" placeholder="0"><small>Lower numbers appear first.</small>@error('display_order')<small class="client-field-error">{{ $message }}</small>@enderror</label>
          </div>
        </div>
        <div class="client-card">
          <h2>Search listing</h2>
          <p class="client-card-hint">Optional. Used when this page is shared or indexed.</p>
          <div class="client-fields">
            <label class="client-field is-wide">SEO title<input name="seo_title" value="{{ old('seo_title', $service->seo_title) }}" placeholder="Leave blank to use the service name" maxlength="160"></label>
            <label class="client-field is-wide">SEO description<textarea name="seo_description" rows="3" maxlength="240" placeholder="Leave blank to use the summary">{{ old('seo_description', $service->seo_description) }}</textarea></label>
          </div>
        </div>
        <div class="client-card client-side-actions">
          <button class="admin-btn solid" type="submit">Save service</button>
          @if ($isNew)
            <button class="admin-btn ghost" type="submit" name="another" value="1">Save and add another</button>
          @endif
          <a href="{{ route('admin.services.index') }}">Cancel</a>
        </div>
      </div>
    </section>
  </form>
@endsection
