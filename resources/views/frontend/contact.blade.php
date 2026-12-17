@extends('layouts.frontend')

@section('title', 'Contact | Dev Consultancy Limited')
@section('description', 'Call, email, or write to Dev Consultancy Limited at Alrazi Complex, Purana Paltan, Dhaka-1000.')

@section('content')
  <main>
    <section class="page-hero">
      <div class="wrap">
        <p class="eyebrow">Contact</p>
        <h1>Reach the office</h1>
        <p class="lede">The phone, email, and address below are the ones printed on the card.</p>
      </div>
    </section>
    <section class="section">
      <div class="wrap prose-layout">
        <div>
          <h2>Send a message</h2>
          @include('frontend.partials.enquiry-form', ['source' => 'contact', 'initialService' => ''])
        </div>
        <aside class="practice-card">
          <p class="practice-kicker">Office</p>
          <dl class="contact-rows">
            <div>
              <dt>Phone</dt>
              <dd><a href="{{ $site['phoneHref'] }}">{{ $site['phoneDisplay'] }}</a></dd>
            </div>
            <div>
              <dt>WhatsApp</dt>
              <dd>
                <a href="{{ $site['whatsappHref'] }}" target="_blank" rel="noreferrer">{{ $site['whatsappLabel'] }}</a>
              </dd>
            </div>
            <div>
              <dt>Email</dt>
              <dd><a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></dd>
            </div>
            <div>
              <dt>Address</dt>
              <dd>
                {{ $site['addressLines'][0] }}
                <br>
                {{ $site['addressLines'][1] }}
              </dd>
            </div>
            @if ($site['officeHours'])
              <div>
                <dt>Hours</dt>
                <dd>{{ $site['officeHours'] }}</dd>
              </div>
            @endif
          </dl>
          <p>
            <a href="{{ $site['mapHref'] }}" target="_blank" rel="noreferrer">Open the address in Google Maps</a>
          </p>
        </aside>
      </div>
    </section>
  </main>
@endsection
