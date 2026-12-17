@extends('layouts.backend')
@section('title', 'SEO')
@section('content')
  <form class="client-form" method="post" enctype="multipart/form-data" action="{{ route('admin.settings.seo.update') }}">
    @csrf
    @method('PUT')
    @include('backend.partials.settings-head', ['title' => 'SEO', 'intro' => 'Titles and descriptions used when a page does not set its own.'])
    <section class="client-card">
      <h2>Search and share</h2>
      <div class="client-fields">
        <label class="client-field is-wide">Default title *<input name="seo_title" value="{{ old('seo_title', $setting->seo_title) }}" required></label>
        <label class="client-field is-wide">Default description *<textarea name="seo_description" rows="3" required>{{ old('seo_description', $setting->seo_description) }}</textarea></label>
        <label class="client-field is-wide">Home title *<input name="home_title" value="{{ old('home_title', $setting->home_title) }}" required></label>
        <label class="client-field is-wide">Home description *<textarea name="home_description" rows="3" required>{{ old('home_description', $setting->home_description) }}</textarea></label>
      </div>
    </section>
    <section class="client-card">
      <h2>Share image</h2>
      <p class="client-card-hint">Used when the home page is shared. JPEG, PNG, or WebP.</p>
      <x-image-uploader
        name="share_image"
        :images="(! old('remove_share_image') && $setting->share_image_path) ? [['id' => 'current', 'name' => 'Current image', 'url' => \App\Models\Setting::publicUrl($setting->share_image_path)]] : []"
        :error="$errors->first('share_image')"
      />
    </section>
  </form>
@endsection
