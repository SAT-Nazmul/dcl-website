@extends('layouts.backend')

@section('title', $blog->exists ? 'Edit article' : 'New article')

@section('content')
  @php $isNew = ! $blog->exists; @endphp
  <form class="client-form" method="post" action="{{ $isNew ? route('admin.blog.store') : route('admin.blog.update', $blog) }}">
    @csrf
    @unless ($isNew) @method('PUT') @endunless
    <header class="client-form-head">
      <div>
        <p class="client-crumb"><a href="{{ route('admin.blog.index') }}">Blog</a><span>/</span>{{ $isNew ? 'New article' : $blog->title }}</p>
        <h1>{{ $isNew ? 'New article' : 'Edit article' }}</h1>
        <p>Nothing is public until the status is published.</p>
      </div>
      <div class="client-form-actions">
        <a class="admin-btn ghost" href="{{ route('admin.blog.index') }}">Cancel</a>
        <button class="admin-btn solid" type="submit">Save</button>
      </div>
    </header>
    @if ($errors->any())<p class="form-error">Please correct the highlighted fields.</p>@endif
    <section class="client-form-grid">
      <div class="client-card">
        <h2>Article</h2>
        <div class="client-fields">
          <label class="client-field">Title *<input name="title" value="{{ old('title', $blog->title) }}" required></label>
          <label class="client-field">Slug<input name="slug" value="{{ old('slug', $blog->slug) }}"><small>Leave blank to generate from the title.</small></label>
          <label class="client-field is-wide">Excerpt *<textarea name="excerpt" rows="3" required>{{ old('excerpt', $blog->excerpt) }}</textarea></label>
          <label class="client-field is-wide">Body *<textarea name="body" rows="8" required>{{ old('body', $blog->body) }}</textarea></label>
          <label class="client-field">Source URL<input name="source_url" value="{{ old('source_url', $blog->source_url) }}"></label>
          <label class="client-field">Issuing authority<input name="issuing_authority" value="{{ old('issuing_authority', $blog->issuing_authority) }}"></label>
          <label class="client-field">Reference<input name="reference" value="{{ old('reference', $blog->reference) }}"></label>
          <label class="client-field">Effective on<input name="effective_on" type="date" value="{{ old('effective_on', $blog->effective_on?->toDateString()) }}"></label>
          <label class="client-field is-wide">Verification note<textarea name="verification_note" rows="3">{{ old('verification_note', $blog->verification_note) }}</textarea></label>
        </div>
      </div>
      <div>
        <div class="client-card">
          <h2>Publishing</h2>
          <div class="client-fields">
            <label class="client-field">Category *
              <select name="blog_category_id" required>
                <option value="">Choose a category</option>
                @foreach ($categories as $item)
                  <option value="{{ $item->id }}" @selected((string) old('blog_category_id', $blog->blog_category_id) === (string) $item->id)>{{ $item->name }}</option>
                @endforeach
              </select>
            </label>
            <label class="client-field">Status
              <select name="status">
                @foreach (['draft' => 'Draft', 'published' => 'Published'] as $value => $label)
                  <option value="{{ $value }}" @selected(old('status', $blog->status ?: 'draft') === $value)>{{ $label }}</option>
                @endforeach
              </select>
            </label>
            <label class="client-field is-wide">SEO title<input name="seo_title" value="{{ old('seo_title', $blog->seo_title) }}"></label>
            <label class="client-field is-wide">SEO description<textarea name="seo_description" rows="3">{{ old('seo_description', $blog->seo_description) }}</textarea></label>
          </div>
        </div>
      </div>
    </section>
  </form>
@endsection
