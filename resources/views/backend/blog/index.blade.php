@extends('layouts.backend')

@section('title', 'Blog')

@section('content')
  <section class="clients-page">
    <header class="clients-head">
      <div>
        <h1>Blog</h1>
        <p>Search and manage articles.</p>
      </div>
      <div class="clients-actions">
        <a class="admin-btn solid" href="{{ route('admin.blog.create') }}">
          @include('backend.partials.search-icons', ['icon' => 'plus'])
          New article
        </a>
      </div>
    </header>
    <form class="clients-panel" method="get" action="{{ route('admin.blog.index') }}">
      <div class="clients-search">
        <label class="clients-search-field">
          @include('backend.partials.search-icons', ['icon' => 'search'])
          <input name="q" value="{{ $q }}" placeholder="Search title, excerpt, or slug" aria-label="Search articles" autocomplete="off">
        </label>
        <a class="admin-btn ghost" href="{{ route('admin.blog.index') }}">Clear</a>
        <button class="admin-btn solid" type="submit">Search</button>
      </div>
      <div class="clients-filters">
        <span>Filter</span>
        <a href="{{ route('admin.blog.index', request()->except('status', 'page')) }}" @class(['filter-chip', 'is-on' => $status === ''])>All</a>
        <a href="{{ route('admin.blog.index', array_merge(request()->except('page'), ['status' => 'published'])) }}" @class(['filter-chip', 'is-on' => $status === 'published'])>Published</a>
        <a href="{{ route('admin.blog.index', array_merge(request()->except('page'), ['status' => 'draft'])) }}" @class(['filter-chip', 'is-on' => $status === 'draft'])>Draft</a>
        <span class="filter-gap"></span>
        @foreach ($categories as $item)
          <a href="{{ route('admin.blog.index', $category === $item->slug ? request()->except('category', 'page') : array_merge(request()->except('page'), ['category' => $item->slug])) }}" @class(['filter-chip', 'is-on' => $category === $item->slug])>{{ $item->name }}</a>
        @endforeach
      </div>
    </form>
    <div class="clients-table-wrap">
      <table class="clients-table">
        <thead>
          <tr>
            <th>Title</th>
            <th>Category</th>
            <th>Status</th>
            <th class="actions">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($blogs as $blog)
            <tr>
              <td><div class="service-name"><strong>{{ $blog->title }}</strong><span>{{ $blog->excerpt }}</span></div></td>
              <td>{{ $blog->category?->name ?? '—' }}</td>
              <td><span class="status-label {{ $blog->status }}">{{ \App\Support\AdminLook::label($blog->status) }}</span></td>
              <td>
                <div class="row-actions">
                  <a class="row-btn" href="{{ route('admin.blog.edit', $blog) }}">Edit</a>
                  <a class="row-btn danger" href="{{ route('admin.blog.index', array_merge(request()->query(), ['delete' => $blog->id])) }}">Delete</a>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
      @if ($blogs->isEmpty())
        <p class="clients-empty">No articles match this search.</p>
      @endif
      @include('backend.partials.pager', ['rows' => $blogs, 'noun' => $blogs->total() === 1 ? 'article' : 'articles', 'emptyNoun' => 'articles'])
    </div>
    @include('backend.partials.confirm', ['confirm' => $deleting ? [
      'title' => 'Delete article?',
      'body' => 'Are you sure you want to delete '.$deleting->title.'?',
      'cancel' => route('admin.blog.index', request()->except('delete')),
      'action' => route('admin.blog.destroy', $deleting),
    ] : null])
  </section>
@endsection
