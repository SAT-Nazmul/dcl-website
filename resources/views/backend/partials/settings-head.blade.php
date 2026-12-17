<header class="client-form-head">
  <div>
    <p class="client-crumb"><a href="{{ route('admin.settings.index') }}">Settings</a><span>/</span>{{ $title }}</p>
    <h1>{{ $title }}</h1>
    <p>{{ $intro }}</p>
  </div>
  <div class="client-form-actions">
    <a class="admin-btn ghost" href="{{ route('admin.settings.index') }}">Back</a>
    <button class="admin-btn solid" type="submit">Save</button>
  </div>
</header>
@if ($errors->any())
  <p class="form-error">Please correct the highlighted fields.</p>
@endif
