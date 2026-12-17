@extends('layouts.backend')
@section('title', 'Home banner')
@section('content')
  <form class="client-form" method="post" enctype="multipart/form-data" action="{{ route('admin.settings.banner.update') }}">
    @csrf
    @method('PUT')
    @include('backend.partials.settings-head', ['title' => 'Home banner', 'intro' => 'The headline, text, and buttons on the left of the home hero.'])
    <section class="client-card">
      <h2>Banner</h2>
      <div class="client-fields">
        <label class="client-field is-wide">Eyebrow *<input name="eyebrow" value="{{ old('eyebrow', $banner->eyebrow) }}" required></label>
        <label class="client-field is-wide">Headline *<input name="headline" value="{{ old('headline', $banner->headline) }}" required></label>
        <label class="client-field is-wide">Short text *<textarea name="body" rows="4" required>{{ old('body', $banner->body) }}</textarea></label>
        <label class="client-field">Primary button *<input name="primary_label" value="{{ old('primary_label', $banner->primary_label) }}" required></label>
        <label class="client-field">Primary path *<input name="primary_path" value="{{ old('primary_path', $banner->primary_path) }}" required><small>A site path such as /consultation, or an https URL.</small></label>
        <label class="client-field">Secondary button<input name="secondary_label" value="{{ old('secondary_label', $banner->secondary_label) }}"></label>
        <label class="client-field">Secondary path<input name="secondary_path" value="{{ old('secondary_path', $banner->secondary_path) }}"></label>
        <label class="client-field">Order<input name="sort_order" type="number" min="0" value="{{ old('sort_order', $banner->sort_order ?? 1) }}"></label>
      </div>
    </section>
    <section class="client-card">
      <h2>Image</h2>
      <p class="client-card-hint">Optional. JPEG, PNG, or WebP, up to 4 MB.</p>
      <x-image-uploader
        :images="(! old('remove_image') && $banner->image_path) ? [['id' => 'current', 'name' => 'Current image', 'url' => \App\Models\Setting::publicUrl($banner->image_path)]] : []"
        :error="$errors->first('image')"
      />
    </section>
  </form>
@endsection
