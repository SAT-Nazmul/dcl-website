@extends('layouts.frontend')

@if ($article)
  @section('title', $article['title'].' | Dev Consultancy Limited')
  @section('description', $article['excerpt'])
@else
  @section('title', 'Article not found | Dev Consultancy Limited')
  @section('description', 'This article is not published on the Dev Consultancy Limited site.')
@endif

@section('content')
  @if (! $article)
    <main>
      <section class="page-hero">
        <div class="wrap">
          <h1>This article is not published</h1>
          <p class="lede">Return to the blog.</p>
          <a class="button" href="{{ route('blog') }}">All articles</a>
        </div>
      </section>
    </main>
  @else
    <main>
      <section class="page-hero">
        <div class="wrap">
          <p class="eyebrow">
            <a href="{{ route('blog.category', $article['category_slug']) }}">{{ $article['category'] }}</a>
          </p>
          <h1>{{ $article['title'] }}</h1>
          <p class="lede">{{ $article['published_label'] }}</p>
        </div>
      </section>
      <section class="section">
        <div class="wrap prose">
          @if ($article['image_url'])
            <img class="record-image" src="{{ $article['image_url'] }}" alt="">
          @endif
          <div class="rich-text">{!! \App\Support\RichText::html($article['body']) !!}</div>
          @if ($article['source_url'])
            <p>
              <a href="{{ $article['source_url'] }}" target="_blank" rel="noreferrer">
                Source{{ $article['reference'] ? ': '.$article['reference'] : '' }}
              </a>
            </p>
          @endif
          <a class="text-link" href="{{ route('blog') }}">All articles</a>
        </div>
      </section>
    </main>
  @endif
@endsection
