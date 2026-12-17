@extends('layouts.backend')

@section('title', 'Settings')

@section('content')
  <section>
    <header class="clients-head">
      <div>
        <h1>Settings</h1>
        <p>Public site facts. Clients, services, blogs, and staff stay on their own menus.</p>
      </div>
    </header>
    <div class="settings-grid">
      @foreach ([
        ['admin.settings.banner', 'Home banner', 'The headline, text, and buttons on the left of the home hero.'],
        ['admin.settings.social', 'Social links', 'Facebook, LinkedIn, and other profiles shown in the footer.'],
        ['admin.settings.contact', 'Contact', 'Public phone, WhatsApp, site email, and the floating buttons.'],
        ['admin.settings.office', 'Office', 'Firm name, address, map, office hours, footer line, and logo.'],
        ['admin.settings.seo', 'SEO', 'Default title, description, home page text, and the share image.'],
        ['admin.settings.enquiries', 'Enquiry notice', 'Where a new enquiry email is sent. Mail server details stay in the environment.'],
      ] as [$route, $title, $text])
        <a href="{{ route($route) }}">
          <strong>{{ $title }}</strong>
          <span>{{ $text }}</span>
        </a>
      @endforeach
    </div>
  </section>
@endsection
