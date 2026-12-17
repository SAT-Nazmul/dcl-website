@extends('layouts.backend')

@section('title', $staffUser->exists ? 'Edit user' : 'New user')

@section('content')
  @php $isNew = ! $staffUser->exists; @endphp
  <form class="client-form" method="post" action="{{ $isNew ? route('admin.users.store') : route('admin.users.update', $staffUser) }}">
    @csrf
    @unless ($isNew) @method('PUT') @endunless
    <header class="client-form-head">
      <div>
        <p class="client-crumb"><a href="{{ route('admin.users.index') }}">Users</a><span>/</span>{{ $isNew ? 'New user' : $staffUser->name }}</p>
        <h1>{{ $isNew ? 'New user' : 'Edit user' }}</h1>
        <p>Staff sign in with the email and password on this form.</p>
      </div>
      <div class="client-form-actions">
        <a class="admin-btn ghost" href="{{ route('admin.users.index') }}">Cancel</a>
        <button class="admin-btn solid" type="submit">Save</button>
      </div>
    </header>
    @if ($errors->any())<p class="form-error">Please correct the highlighted fields.</p>@endif
    <section class="client-form-grid">
      <div class="client-card">
        <h2>Account</h2>
        <div class="client-fields">
          <label class="client-field">Name *<input name="name" value="{{ old('name', $staffUser->name) }}" required></label>
          <label class="client-field">Email *<input name="email" type="email" value="{{ old('email', $staffUser->email) }}" required></label>
          <label class="client-field">Phone<input name="phone" value="{{ old('phone', $staffUser->phone) }}"></label>
          <label class="client-field">NID<input name="nid" value="{{ old('nid', $staffUser->nid) }}"></label>
          <label class="client-field is-wide">Address<input name="address" value="{{ old('address', $staffUser->address) }}"></label>
          <label class="client-field">Password {{ $isNew ? '*' : '' }}
            <input name="password" type="password" autocomplete="new-password" placeholder="{{ $isNew ? 'At least 8 characters' : 'Leave blank to keep the current password' }}" @if($isNew) required @endif>
            <small>{{ $isNew ? 'At least 8 characters.' : 'Leave blank to keep the current password.' }}</small>
            @error('password')<small class="client-field-error">{{ $message }}</small>@enderror
          </label>
        </div>
      </div>
      <div class="client-card">
        <h2>Role</h2>
        <label class="client-field is-wide">Role *
          <select name="role_id" required>
            <option value="">Choose a role</option>
            @foreach ($roles as $item)
              <option value="{{ $item->id }}" @selected((string) old('role_id', $staffUser->role_id) === (string) $item->id)>{{ $item->name }}</option>
            @endforeach
          </select>
        </label>
      </div>
    </section>
  </form>
@endsection
