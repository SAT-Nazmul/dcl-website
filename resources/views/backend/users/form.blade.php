@extends('layouts.backend')

@section('title', $staffUser->exists ? 'Edit user' : 'New user')

@section('content')
  @php
    $isNew = ! $staffUser->exists;
    $currentImage = (! old('remove_image') && $staffUser->image)
        ? [['id' => 'current', 'name' => 'Current image', 'url' => $staffUser->image_url]]
        : [];
  @endphp
  <form class="client-form" method="post" enctype="multipart/form-data" action="{{ $isNew ? route('admin.users.store') : route('admin.users.update', $staffUser) }}">
    @csrf
    @unless ($isNew) @method('PUT') @endunless
    <header class="client-form-head">
      <div>
        <p class="client-crumb"><a href="{{ route('admin.users.index') }}">Users</a><span>/</span>{{ $isNew ? 'New user' : $staffUser->name }}</p>
        <h1>{{ $isNew ? 'New user' : 'Edit user' }}</h1>
        <p>{{ $isNew ? 'Add a user account. Fields marked * are required.' : 'Update this user. Fields marked * are required.' }}</p>
      </div>
      <div class="client-form-actions">
        <a class="admin-btn ghost" href="{{ route('admin.users.index') }}">Cancel</a>
        <button class="admin-btn solid" type="submit"><x-check-icon /> Save account</button>
      </div>
    </header>
    @if ($errors->any())<p class="form-error">Please correct the highlighted fields.</p>@endif
    <section class="client-form-grid" aria-label="User account">
      <div>
        <div class="client-card">
          <h2>Account</h2>
          <p class="client-card-hint">How this person signs in.</p>
          <div class="client-fields">
            <label class="client-field">Name *<input name="name" value="{{ old('name', $staffUser->name) }}" placeholder="Full name" required>@error('name')<small class="client-field-error">{{ $message }}</small>@enderror</label>
            <label class="client-field">Email *<input name="email" type="email" value="{{ old('email', $staffUser->email) }}" placeholder="name@dcl.local" required @unless($isNew) readonly @endunless>@error('email')<small class="client-field-error">{{ $message }}</small>@enderror</label>
            <label class="client-field">Phone<input name="phone" value="{{ old('phone', $staffUser->phone) }}" placeholder="+880 1XXX-XXXXXX"></label>
            <label class="client-field">NID<input name="nid" value="{{ old('nid', $staffUser->nid) }}" placeholder="National ID number"></label>
            <label class="client-field is-wide">Address<input name="address" value="{{ old('address', $staffUser->address) }}" placeholder="House, road, area"></label>
          </div>
        </div>
      </div>
      <div>
        <div class="client-card">
          <h2>Image</h2>
          <p class="client-card-hint">Optional. JPEG, PNG, or WebP, up to 4 MB.</p>
          <x-image-uploader :images="$currentImage" :error="$errors->first('image')" />
        </div>
        <div class="client-card">
          <h2>Access</h2>
          <p class="client-card-hint">The role controls what this person can open.</p>
          <div class="client-fields">
            <label class="client-field is-wide">Role *
              <select name="role_id" required>
                <option value="">Choose a role</option>
                @foreach ($roles as $item)
                  <option value="{{ $item->id }}" @selected((string) old('role_id', $staffUser->role_id) === (string) $item->id)>{{ $item->name }}</option>
                @endforeach
              </select>
              @error('role_id')<small class="client-field-error">{{ $message }}</small>@enderror
            </label>
            <label class="client-field is-wide">Password {{ $isNew ? '*' : '' }}
              <input name="password" type="password" autocomplete="new-password" placeholder="{{ $isNew ? 'At least 8 characters' : 'Leave blank to keep the current password' }}" @if($isNew) required @endif>
              <small>{{ $isNew ? 'At least 8 characters.' : 'Leave blank to keep the current password.' }}</small>
              @error('password')<small class="client-field-error">{{ $message }}</small>@enderror
            </label>
          </div>
        </div>
        <div class="client-card client-side-actions">
          <button class="admin-btn solid" type="submit">Save account</button>
          @if ($isNew)
            <button class="admin-btn ghost" type="submit" name="another" value="1">Save and add another</button>
          @endif
          <a href="{{ route('admin.users.index') }}">Cancel</a>
        </div>
      </div>
    </section>
  </form>
@endsection
