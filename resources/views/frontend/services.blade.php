@extends('layouts.frontend')

@section('title', 'Services | Dev Consultancy Limited')
@section('description', 'Tax, VAT, TIN, accounts, trade license, BIDA, IRC, ERC, trade mark, copyright, patent, and company services from Dev Consultancy Limited.')

@section('content')
  <main class="catalogue">
    <section class="page-hero">
      <div class="wrap">
        <p class="eyebrow eyebrow-mark">What we offer</p>
        <h1>Every service named on the card.</h1>
        <p class="lede">
          Tax, VAT, TIN, accounts, licensing, intellectual property, and
          company work. Open a card to read that item.
        </p>
      </div>
    </section>
    @if ($catalogueError)
      <p class="wrap empty">{{ $catalogueError }}</p>
    @endif
    @foreach ($groups as $group)
      <section id="{{ $group['slug'] }}" class="section">
        <div class="wrap">
          <div class="section-head">
            <h2>{{ $group['name'] }}</h2>
            <p>{{ $group['summary'] }}</p>
          </div>
          <div class="tile-grid">
            @foreach ($group['services'] as $service)
              <a class="service-tile" href="{{ route('services.show', $service['slug']) }}">
                <span>
                  {{ $service['name'] }}
                  <small>{{ $service['summary'] }}</small>
                </span>
                <span class="tile-arrow" aria-hidden="true">→</span>
              </a>
            @endforeach
          </div>
        </div>
      </section>
    @endforeach
  </main>
@endsection
