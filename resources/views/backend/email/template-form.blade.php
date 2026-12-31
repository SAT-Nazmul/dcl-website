@extends('layouts.backend')
@section('title', $template->exists ? 'Edit template' : 'New template')
@section('content')
  @php $isNew = ! $template->exists; @endphp
  <section class="clients-page email-page">
    @include('backend.partials.email-nav')
    <form class="client-form" method="post" action="{{ $isNew ? route('admin.email.templates.store') : route('admin.email.templates.update', $template) }}">
      @csrf
      @unless ($isNew) @method('PUT') @endunless
      <header class="clients-head">
        <div><h1>{{ $isNew ? 'New template' : 'Edit template' }}</h1></div>
        <div class="clients-actions">
          <a class="admin-btn ghost" href="{{ route('admin.email.templates') }}">Back</a>
          <button class="admin-btn solid" type="submit">Save</button>
        </div>
      </header>
      <section class="client-card">
        <div class="client-fields">
          <label class="client-field">Name *<input name="name" value="{{ old('name', $template->name) }}" required></label>
          <label class="client-field is-wide">Subject *<input name="subject" value="{{ old('subject', $template->subject) }}" required></label>
          <div class="client-field is-wide">Body *
            <x-rich-editor name="body" :value="old('body', $template->body)" placeholder="Write the email" />
            @error('body')<small class="client-field-error">{{ $message }}</small>@enderror
          </div>
        </div>
      </section>
    </form>
  </section>
@endsection
