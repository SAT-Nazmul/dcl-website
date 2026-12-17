@extends('layouts.frontend')

@section('title', 'Get consultation | Dev Consultancy Limited')
@section('description', 'Send a consultation request to Dev Consultancy Limited. The office confirms the scope before work begins.')

@section('content')
  <main>
    <section class="page-hero">
      <div class="wrap">
        <p class="eyebrow">Consultation</p>
        <h1>Tell the office what you need</h1>
        <p class="lede">
          @if ($requestedService)
            This form starts with {{ $requestedService['name'] }} selected. You can change it.
          @else
            A short message is enough. DCL will say what it needs next.
          @endif
        </p>
      </div>
    </section>
    <section class="section">
      <div class="wrap form-narrow">
        @include('frontend.partials.enquiry-form', [
          'source' => 'consultation',
          'initialService' => is_array($requestedService) ? $requestedService['slug'] : '',
        ])
      </div>
    </section>
  </main>
@endsection
