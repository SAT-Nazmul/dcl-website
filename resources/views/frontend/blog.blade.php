@extends('layouts.frontend')

@php
  $selected = collect($categories)->firstWhere('slug', $categorySlug);
  $visible = $categorySlug === ''
    ? $blogs
    : array_values(array_filter($blogs, fn (array $article) => $article['category_slug'] === $categorySlug));
  $categoryLabel = $selected['name'] ?? $categorySlug;
@endphp

@section('title', $selected ? $selected['name'].' | Blog | Dev Consultancy Limited' : 'Blog | Dev Consultancy Limited')
@section('description', 'Notes and articles from Dev Consultancy Limited. Nothing is published here until it has been checked.')

@section('content')
  <main>
    <section class="page-hero">
      <div class="wrap">
        <p class="eyebrow">Blog</p>
        <h1>{{ $selected ? $selected['name'] : 'Notes and articles' }}</h1>
        <p class="lede">
          Tax, VAT, licensing, and company notes appear here after they have been checked and published.
        </p>
      </div>
    </section>
    <section class="section">
      <div class="wrap">
        <nav class="filters" aria-label="Blog categories">
          <a href="{{ route('blog') }}" @class(['chip', 'active' => $categorySlug === '']) @if ($categorySlug === '') aria-current="page" @endif>All</a>
          @foreach ($categories as $category)
            <a
              href="{{ route('blog.category', $category['slug']) }}"
              @class(['chip', 'active' => $category['slug'] === $categorySlug])
              @if ($category['slug'] === $categorySlug) aria-current="page" @endif
            >{{ $category['name'] }}</a>
          @endforeach
        </nav>
        @if (count($visible) === 0)
          <p class="empty" role="status">
            {{ $categorySlug !== '' ? 'No articles in '.$categoryLabel.' yet.' : 'No articles yet.' }}
          </p>
        @else
          <ul class="blog-grid">
            @foreach ($visible as $article)
              <li>
                @include('frontend.partials.blog-card', ['article' => $article, 'heading' => 'h2'])
              </li>
            @endforeach
          </ul>
        @endif
      </div>
    </section>
  </main>
@endsection
