@extends('layouts.backend')

@section('title', $blog->exists ? 'Edit article' : 'New article')

@section('content')
  @php
    $isNew = ! $blog->exists;
    $currentImage = (! old('remove_image') && $blog->image)
        ? [['id' => 'current', 'name' => 'Current image', 'url' => $blog->image_url]]
        : [];
  @endphp
  <form class="client-form" method="post" enctype="multipart/form-data" action="{{ $isNew ? route('admin.blog.store') : route('admin.blog.update', $blog) }}">
    @csrf
    @unless ($isNew) @method('PUT') @endunless
    <header class="client-form-head">
      <div>
        <p class="client-crumb"><a href="{{ route('admin.blog.index') }}">Blog</a><span>/</span>{{ $isNew ? 'New article' : $blog->title }}</p>
        <h1>{{ $isNew ? 'New article' : 'Edit article' }}</h1>
        <p>{{ $isNew ? 'Add an article. Fields marked * are required.' : 'Update this article. Fields marked * are required.' }}</p>
      </div>
      <div class="client-form-actions">
        <a class="admin-btn ghost" href="{{ route('admin.blog.index') }}">Cancel</a>
        <button class="admin-btn solid" type="submit"><x-check-icon /> Save article</button>
      </div>
    </header>
    @if ($errors->any())<p class="form-error">Please correct the highlighted fields.</p>@endif
    <section class="client-form-grid" aria-label="Article details">
      <div>
        <div class="client-card">
          <h2>Article</h2>
          <p class="client-card-hint">The title and copy visitors see on the public site.</p>
          <div class="client-fields">
            <label class="client-field">Title *<input name="title" value="{{ old('title', $blog->title) }}" placeholder="Article title" required>@error('title')<small class="client-field-error">{{ $message }}</small>@enderror</label>
            <label class="client-field">Slug<input name="slug" value="{{ old('slug', $blog->slug) }}" placeholder="article-title"><small>Leave blank to generate from the title.</small>@error('slug')<small class="client-field-error">{{ $message }}</small>@enderror</label>
            <label class="client-field is-wide">Excerpt *<input name="excerpt" value="{{ old('excerpt', $blog->excerpt) }}" placeholder="One short line for cards and search" maxlength="300" required>@error('excerpt')<small class="client-field-error">{{ $message }}</small>@enderror</label>
            <div class="client-field is-wide">Body *
              <x-rich-editor name="body" :value="old('body', $blog->body)" placeholder="The full article" />
              @error('body')<small class="client-field-error">{{ $message }}</small>@enderror
            </div>
          </div>
        </div>
        <div class="client-card">
          <h2>Source</h2>
          <p class="client-card-hint">Optional. Use this when the article refers to an official notice.</p>
          <div class="client-fields">
            <label class="client-field">Source URL<input name="source_url" value="{{ old('source_url', $blog->source_url) }}" placeholder="https://">@error('source_url')<small class="client-field-error">{{ $message }}</small>@enderror</label>
            <label class="client-field">Issuing authority<input name="issuing_authority" value="{{ old('issuing_authority', $blog->issuing_authority) }}" placeholder="e.g. NBR"></label>
            <label class="client-field">Reference<input name="reference" value="{{ old('reference', $blog->reference) }}" placeholder="Notice or circular number"></label>
            <label class="client-field">Effective on<input name="effective_on" type="date" value="{{ old('effective_on', $blog->effective_on?->toDateString()) }}"></label>
            <label class="client-field is-wide">Verification note<textarea name="verification_note" rows="3" placeholder="How this was checked">{{ old('verification_note', $blog->verification_note) }}</textarea></label>
          </div>
        </div>
      </div>
      <div>
        <div class="client-card">
          <h2>Publishing</h2>
          <p class="client-card-hint">Draft articles stay off the public site.</p>
          <div class="client-fields">
            <label class="client-field">Category *
              <select name="blog_category_id" required>
                <option value="">Select a category</option>
                @foreach ($categories as $item)
                  <option value="{{ $item->id }}" @selected((string) old('blog_category_id', $blog->blog_category_id) === (string) $item->id)>{{ $item->name }}</option>
                @endforeach
              </select>
              @error('blog_category_id')<small class="client-field-error">{{ $message }}</small>@enderror
            </label>
            <label class="client-field">Status
              <select name="status">
                @foreach (['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'] as $value => $label)
                  <option value="{{ $value }}" @selected(old('status', $blog->status ?: 'draft') === $value)>{{ $label }}</option>
                @endforeach
              </select>
            </label>
          </div>
        </div>
        <div class="client-card">
          <h2>Image</h2>
          <p class="client-card-hint">Optional. JPEG, PNG, or WebP, up to 4 MB.</p>
          <x-image-uploader :images="$currentImage" :error="$errors->first('image')" />
        </div>
        <div class="client-card">
          <h2>Search listing</h2>
          <p class="client-card-hint">Optional. Used when this page is shared or indexed.</p>
          <div class="client-fields">
            <label class="client-field is-wide">SEO title<input name="seo_title" value="{{ old('seo_title', $blog->seo_title) }}" placeholder="Leave blank to use the title" maxlength="160"></label>
            <label class="client-field is-wide">SEO description<textarea name="seo_description" rows="3" maxlength="240" placeholder="Leave blank to use the excerpt">{{ old('seo_description', $blog->seo_description) }}</textarea></label>
          </div>
        </div>
        <div class="client-card client-side-actions">
          <button class="admin-btn solid" type="submit">Save article</button>
          @if ($isNew)
            <button class="admin-btn ghost" type="submit" name="another" value="1">Save and add another</button>
          @endif
          <a href="{{ route('admin.blog.index') }}">Cancel</a>
        </div>
      </div>
    </section>
  </form>
@endsection
