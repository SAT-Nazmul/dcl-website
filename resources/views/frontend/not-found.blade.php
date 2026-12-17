@extends('layouts.frontend')

@section('title', 'Page not found | Dev Consultancy Limited')
@section('description', 'This page is not part of the Dev Consultancy Limited website.')

@section('content')
  <main>
    <section class="page-hero">
      <div class="wrap">
        <h1>Page not found</h1>
        <p class="lede">The address does not match a page on this site.</p>
        <a class="button" href="{{ route('home') }}">Back to home</a>
      </div>
    </section>
  </main>
@endsection
