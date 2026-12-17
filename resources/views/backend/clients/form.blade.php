@extends('layouts.backend')

@section('title', $client->exists ? 'Edit client' : 'New client')

@section('content')
  @php
    $isNew = ! $client->exists;
    $sensitive = auth()->user()->hasPermission('clients.sensitive');
    $type = old('type', $client->type ?: 'individual');
  @endphp
  <form class="client-form" method="post" enctype="multipart/form-data" action="{{ $isNew ? route('admin.clients.store') : route('admin.clients.update', $client) }}">
    @csrf
    @unless ($isNew)
      @method('PUT')
    @endunless
    <header class="client-form-head">
      <div>
        <p class="client-crumb">
          <a href="{{ route('admin.clients.index') }}">Clients</a>
          <span>/</span>
          {{ $isNew ? 'New client' : ($client->client_code ?: 'Client') }}
        </p>
        <h1>{{ $isNew ? 'New client' : 'Edit client' }}</h1>
        <p>{{ $isNew ? 'Add a client record. Fields marked * are required.' : 'Update this client record. Fields marked * are required.' }}</p>
      </div>
      <div class="client-form-actions">
        <a class="admin-btn ghost" href="{{ route('admin.clients.index') }}">Cancel</a>
        @if (auth()->user()->hasPermission('clients.manage'))
          <button class="admin-btn solid" type="submit"><x-check-icon /> Save client</button>
        @endif
      </div>
    </header>

    @if ($errors->any())
      <p class="form-error">Please correct the highlighted fields.</p>
    @endif

    <section class="client-form-grid" aria-label="Client details">
      <div>
        <div class="client-card">
          <h2>Client type</h2>
          <p class="client-card-hint">Choose who this client is.</p>
          <div class="type-choices">
            <label @class(['type-choice', 'is-on' => $type === 'individual'])>
              <input type="radio" name="type" value="individual" @checked($type === 'individual')>
              <span class="type-ico" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="3"></circle><path d="M5.5 19.5c1.2-3 3.4-4.5 6.5-4.5s5.3 1.5 6.5 4.5"></path></svg>
              </span>
              <span><strong>Individual</strong><small>A single person</small></span>
            </label>
            <label @class(['type-choice', 'is-on' => $type === 'company'])>
              <input type="radio" name="type" value="company" @checked($type === 'company')>
              <span class="type-ico" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 20V6.5A1.5 1.5 0 0 1 5.5 5H11v15"></path><path d="M11 20V9h6.5A1.5 1.5 0 0 1 19 10.5V20"></path><path d="M3 20h18M7 9h2M7 13h2M14 13h2M14 16h2"></path></svg>
              </span>
              <span><strong>Company</strong><small>A business or organization</small></span>
            </label>
          </div>
        </div>

        <div class="client-card">
          <h2>Basic information</h2>
          <p class="client-card-hint">How we identify and reach this client.</p>
          <div class="client-fields">
            <label class="client-field">Full name *<input name="name" value="{{ old('name', $client->name) }}" placeholder="e.g. Client full name" required>@error('name')<small class="client-field-error">{{ $message }}</small>@enderror</label>
            <label class="client-field">Client ID<input name="client_code" value="{{ old('client_code', $client->client_code) }}" placeholder="Auto-generated if left blank" @unless($isNew) readonly @endunless>@if ($isNew)<small>Leave empty to generate automatically.</small>@endif @error('client_code')<small class="client-field-error">{{ $message }}</small>@enderror</label>
            <label class="client-field">Email *<input name="email" type="email" value="{{ old('email', $email) }}" placeholder="name@example.com" required>@error('email')<small class="client-field-error">{{ $message }}</small>@enderror</label>
            <label class="client-field">Phone<input name="phone" value="{{ old('phone', $phone) }}" placeholder="+880 1XXX-XXXXXX">@error('phone')<small class="client-field-error">{{ $message }}</small>@enderror</label>
          </div>
        </div>

        <div class="client-card">
          <h2>Address</h2>
          <p class="client-card-hint">Optional. Used for documents and correspondence.</p>
          <div class="client-fields">
            <label class="client-field">Country
              <select name="country">
                @foreach ($countries as $country)
                  <option value="{{ $country }}" @selected(old('country', $client->country ?: 'Bangladesh') === $country)>{{ $country }}</option>
                @endforeach
              </select>
            </label>
            <label class="client-field">City<input name="city" value="{{ old('city', $client->city) }}" placeholder="City"></label>
            <label class="client-field is-wide">Street address<input name="address" value="{{ old('address', $client->address) }}" placeholder="House, road, area"></label>
          </div>
        </div>

        <div class="client-card">
          <h2>Registration</h2>
          @if ($sensitive)
            <p class="client-card-hint">Tax and registration numbers held for this client.</p>
            <div class="client-fields">
              <label class="client-field">TIN<input name="tin" value="{{ old('tin', $client->tin) }}" placeholder="Tax identification number"></label>
              <label class="client-field">BIN<input name="bin" value="{{ old('bin', $client->bin) }}" placeholder="Business identification number"></label>
              @if ($type === 'company')
                <label class="client-field">Company registration number<input name="company_registration" value="{{ old('company_registration', $client->company_registration) }}" placeholder="RJSC registration number"></label>
                <label class="client-field is-wide">Other registration details<textarea name="license_references" rows="3" placeholder="Trade licence, VAT, or other registration references">{{ old('license_references', $client->license_references) }}</textarea></label>
              @endif
            </div>
          @else
            <p class="client-card-hint">TIN, BIN, and registration numbers are hidden for this role.</p>
          @endif
        </div>
      </div>

      <div>
        @php
          $removedImages = array_map('strval', old('remove_images', []));
          $clientImages = $client->exists
              ? $client->images
                  ->reject(fn ($image) => in_array((string) $image->id, $removedImages, true))
                  ->map(fn ($image) => [
                      'id' => $image->id,
                      'name' => $image->original_name ?: 'Image',
                      'url' => \App\Models\Setting::publicUrl($image->path),
                  ])->all()
              : [];
        @endphp
        <div class="client-card">
          <h2>Images</h2>
          <p class="client-card-hint">JPEG, PNG, or WebP. You can add more than one.</p>
          <x-image-uploader name="images" :multiple="true" :images="$clientImages" :error="$errors->first('images') ?: $errors->first('images.*')" />
        </div>
        <div class="client-card">
          <h2>Status</h2>
          <p class="client-card-hint">Controls whether the client is active.</p>
          <label class="client-field">Client status
            <select name="status">
              @foreach (['active' => 'Active', 'inactive' => 'Inactive', 'archived' => 'Archived'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $client->status ?: 'active') === $value)>{{ $label }}</option>
              @endforeach
            </select>
          </label>
        </div>
        <div class="client-card">
          <h2>Internal notes</h2>
          <p class="client-card-hint">Only visible to staff.</p>
          <label class="client-field">Notes<textarea name="notes" rows="4" placeholder="Anything the team should know">{{ old('notes', $client->notes) }}</textarea></label>
        </div>
        @if (auth()->user()->hasPermission('clients.manage'))
          <div class="client-card client-side-actions">
            <button class="admin-btn solid" type="submit">Save client</button>
            @if ($isNew)
              <button class="admin-btn ghost" type="submit" name="another" value="1">Save and add another</button>
            @endif
            <a href="{{ route('admin.clients.index') }}">Cancel</a>
          </div>
        @endif
      </div>
    </section>
  </form>
@endsection
