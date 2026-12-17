@extends('layouts.backend')
@section('title', 'Social links')
@section('content')
  <form class="client-form" method="post" action="{{ route('admin.settings.social.update') }}">
    @csrf
    @method('PUT')
    @include('backend.partials.settings-head', ['title' => 'Social links', 'intro' => 'Shown in the footer when a URL is saved.'])
    @foreach ($links as $index => $link)
      <section class="client-card">
        <h2>{{ $link->platform ?: 'Link' }}</h2>
        <div class="client-fields">
          <label class="client-field">Platform *<input name="links[{{ $index }}][platform]" value="{{ old('links.'.$index.'.platform', $link->platform) }}" required></label>
          <label class="client-field">URL<input name="links[{{ $index }}][url]" value="{{ old('links.'.$index.'.url', $link->url) }}" placeholder="https://"><small>https only. Leave blank to hide it.</small></label>
          <label class="client-field">Order<input name="links[{{ $index }}][sort_order]" type="number" min="0" value="{{ old('links.'.$index.'.sort_order', $link->sort_order) }}"></label>
        </div>
      </section>
    @endforeach
  </form>
@endsection
