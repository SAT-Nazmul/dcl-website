@extends('layouts.backend')
@section('title', $rule->exists ? 'Edit rule' : 'New rule')
@section('content')
  @php $isNew = ! $rule->exists; @endphp
  <section class="clients-page email-page">
    @include('backend.partials.email-nav')
    <form class="client-form" method="post" action="{{ $isNew ? route('admin.email.rules.store') : route('admin.email.rules.update', $rule) }}">
      @csrf
      @unless ($isNew) @method('PUT') @endunless
      <header class="clients-head">
        <div><h1>{{ $isNew ? 'New rule' : 'Edit rule' }}</h1><p>Offsets are days before the expiry date, separated by commas.</p></div>
        <div class="clients-actions">
          <a class="admin-btn ghost" href="{{ route('admin.email.rules') }}">Back</a>
          <button class="admin-btn solid" type="submit">Save</button>
        </div>
      </header>
      <section class="client-card">
        <div class="client-fields">
          <label class="client-field">Name *<input name="name" value="{{ old('name', $rule->name) }}" required></label>
          <label class="client-field">Applies to *<input name="applies_to" value="{{ old('applies_to', $rule->applies_to) }}" required></label>
          <label class="client-field">Send time *<input name="send_time" type="time" value="{{ old('send_time', $rule->send_time ? substr((string) $rule->send_time, 0, 5) : '09:00') }}" required></label>
          <label class="client-field">Template
            <select name="email_template_id">
              <option value="">None</option>
              @foreach ($templates as $template)
                <option value="{{ $template->id }}" @selected((string) old('email_template_id', $rule->email_template_id) === (string) $template->id)>{{ $template->name }}</option>
              @endforeach
            </select>
          </label>
          <label class="client-field">Offsets<input name="offsets" value="{{ old('offsets', is_array($rule->offsets) ? implode(', ', $rule->offsets) : $rule->offsets) }}" placeholder="30, 15, 7"></label>
          <label class="client-field">Status
            <select name="status">
              @foreach (['active' => 'Active', 'paused' => 'Paused', 'manual' => 'Manual'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $rule->status ?: 'active') === $value)>{{ $label }}</option>
              @endforeach
            </select>
          </label>
        </div>
      </section>
    </form>
  </section>
@endsection
