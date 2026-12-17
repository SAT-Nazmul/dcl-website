<article class="blog-card">
  <a class="blog-card-media" href="{{ route('blog.show', $article['slug']) }}" tabindex="-1" aria-hidden="true">
    @if ($article['image_url'])
      <img src="{{ $article['image_url'] }}" alt="">
    @else
      <span class="blog-card-fallback">{{ $article['category'] }}</span>
    @endif
  </a>
  <div class="blog-card-body">
    <p class="blog-card-meta">
      <a href="{{ route('blog.category', $article['category_slug']) }}">{{ $article['category'] }}</a>
      @if ($article['published_label'])
        <time datetime="{{ $article['published_on'] }}">{{ $article['published_label'] }}</time>
      @endif
    </p>
    @if ($heading === 'h3')
      <h3><a href="{{ route('blog.show', $article['slug']) }}">{{ $article['title'] }}</a></h3>
    @else
      <h2><a href="{{ route('blog.show', $article['slug']) }}">{{ $article['title'] }}</a></h2>
    @endif
    <p class="blog-excerpt">{{ $article['excerpt'] }}</p>
    <a class="text-link" href="{{ route('blog.show', $article['slug']) }}">Read article</a>
  </div>
</article>
