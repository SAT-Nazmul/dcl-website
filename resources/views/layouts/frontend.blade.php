<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $site['seoTitle'])</title>
    <meta name="description" content="@yield('description', $site['seoDescription'])">
    <meta property="og:title" content="@yield('title', $site['seoTitle'])">
    <meta property="og:description" content="@yield('description', $site['seoDescription'])">
    <meta property="og:type" content="website">
    @hasSection('image')
      <meta property="og:image" content="@yield('image')">
    @endif
    <link rel="canonical" href="{{ request()->url() }}">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Sora:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/frontend/css/app.css">
  </head>
  <body>
    <a class="skip-link" href="#content">Skip to content</a>
    @include('frontend.partials.header')
    <div id="content">
      @yield('content')
    </div>
    @include('frontend.partials.footer')
    @include('frontend.partials.whatsapp')
    <script src="/frontend/js/nav.js"></script>
  </body>
</html>
