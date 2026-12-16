@extends('layouts.frontend')

@section('title', $site['homeTitle'] ?: $site['seoTitle'])
@section('description', $site['homeDescription'] ?: $site['seoDescription'])

@section('content')
  <main>
    <section class="section">
      <div class="wrap">
        <p class="eyebrow">Dev Consultancy Limited</p>
        <h1>{{ $site['name'] }}</h1>
      </div>
    </section>
  </main>
@endsection
