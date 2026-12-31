@extends('layouts.frontend')

@if ($service)
  @section('title', $service['name'].' | Dev Consultancy Limited')
  @section('description', $service['summary'])
@else
  @section('title', 'Service not found | Dev Consultancy Limited')
  @section('description', 'This service page is not part of the Dev Consultancy Limited catalogue.')
@endif

@section('content')
  @if (! $service)
    <main>
      <section class="page-hero">
        <div class="wrap">
          <h1>This service is not listed</h1>
          <p class="lede">Choose a service from the catalogue.</p>
          <a class="button" href="{{ route('services') }}">All services</a>
        </div>
      </section>
    </main>
  @else
    @php
      $group = collect($groups)->firstWhere('slug', $service['group_slug']);
      $others = collect($group['services'] ?? [])->where('slug', '!=', $service['slug'])->values();
    @endphp
    <main>
      <section class="page-hero">
        <div class="wrap">
          <p class="eyebrow">{{ $service['group_name'] }}</p>
          <h1>{{ $service['name'] }}</h1>
          <p class="lede">{{ $service['summary'] }}</p>
        </div>
      </section>
      <section class="section">
        <div class="wrap prose-layout">
          <article class="prose card-panel">
            <div class="rich-text">{!! \App\Support\RichText::html($service['body']) !!}</div>
            <a class="button" href="{{ route('consultation', ['service' => $service['slug']]) }}">Ask about this service</a>
          </article>
          <aside class="side-note">
            <h2>In this group</h2>
            <ul class="related-list">
              @foreach ($others as $item)
                <li>
                  <a href="{{ route('services.show', $item['slug']) }}">{{ $item['name'] }}</a>
                </li>
              @endforeach
            </ul>
            @if ($group)
              <p>
                <a href="{{ route('services') }}#{{ $group['slug'] }}">All {{ $group['name'] }}</a>
              </p>
            @endif
          </aside>
        </div>
      </section>
    </main>
  @endif
@endsection
