@extends('layouts.frontend')

@section('title', 'About | Dev Consultancy Limited')
@section('description', 'Dev Consultancy Limited is a Purana Paltan practice led by Gourango Narayan Dev, Managing Director and CEO.')

@section('content')
  <main>
    <section class="page-hero">
      <div class="wrap">
        <p class="eyebrow">About</p>
        <h1>{{ $site['name'] }}</h1>
        <p class="lede">A consultancy office in Purana Paltan, led by {{ $site['person'] }}.</p>
      </div>
    </section>
    <section class="section">
      <div class="wrap prose-layout">
        <article class="prose card-panel">
          <p>
            {{ $site['person'] }} is {{ $site['role'] }}. The qualifications printed on
            his card are {{ $site['qualifications'] }}. They are shown here in that
            wording.
          </p>
          <p>
            The firm’s card lists tax, VAT, TIN, VAT registration, accounts
            preparation, trade licence, BIDA, IRC, ERC, trade mark, copyright,
            patent registration, memorandum drafting, name clearance, a
            certificate of incorporation, secretarial services, company law,
            and internal audit and accounts.
          </p>
          <p>
            A visit to the website is not an engagement. Scope, documents, and
            fees are agreed with the office before work begins.
          </p>
          <a class="button" href="{{ route('consultation') }}">Request a consultation</a>
        </article>
        <aside class="practice-card">
          <p class="practice-kicker">Office</p>
          <h2>{{ $site['person'] }}</h2>
          <p>{{ $site['qualifications'] }}</p>
          <p class="practice-role">{{ $site['role'] }}</p>
          <address>
            {{ $site['addressLines'][0] }}
            <br>
            {{ $site['addressLines'][1] }}
          </address>
          @if ($site['officeHours'])
            <p>{{ $site['officeHours'] }}</p>
          @endif
          <p>
            <a href="{{ $site['phoneHref'] }}">{{ $site['phoneDisplay'] }}</a>
            <br>
            <a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a>
          </p>
          <p>
            <a href="{{ $site['mapHref'] }}" target="_blank" rel="noreferrer">Map</a>
          </p>
        </aside>
      </div>
    </section>
  </main>
@endsection
