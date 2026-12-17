@extends('layouts.backend')

@section('title', 'Enquiries')

@section('content')
  <section class="clients-page">
    <header class="clients-head">
      <div>
        <h1>Enquiries</h1>
        <p>Messages sent from the website. Opening one does not change it.</p>
      </div>
    </header>
    <form class="clients-panel" method="get" action="{{ route('admin.enquiries.index') }}">
      <div class="clients-search">
        <label class="clients-search-field">
          @include('backend.partials.search-icons', ['icon' => 'search'])
          <input name="q" value="{{ $q }}" placeholder="Search name, phone, email, or message" aria-label="Search enquiries" autocomplete="off">
          @if ($q !== '')
            <a class="clients-search-clear" href="{{ route('admin.enquiries.index') }}" aria-label="Clear search">@include('backend.partials.search-icons', ['icon' => 'clear'])</a>
          @endif
        </label>
        <a class="admin-btn ghost" href="{{ route('admin.enquiries.index') }}">Clear</a>
        <button class="admin-btn solid" type="submit">Search</button>
      </div>
    </form>
    <div class="clients-table-wrap">
      <table class="clients-table enquiries-table">
        <thead>
          <tr>
            <th class="col-name">Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Service</th>
            <th>Received</th>
            <th class="col-actions">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($enquiries as $enquiry)
            <tr>
              <td class="col-name" data-label="Name">
                <div class="client-person">
                  <span class="client-avatar" style="{{ \App\Support\AdminLook::toneStyle($enquiry->name) }}">{{ \App\Support\AdminLook::initials($enquiry->name) }}</span>
                  <strong>{{ $enquiry->name }}</strong>
                </div>
              </td>
              <td class="client-contact" data-label="Phone">{{ $enquiry->phone }}</td>
              <td class="client-contact" data-label="Email">{{ $enquiry->email }}</td>
              <td data-label="Service">{{ $services[$enquiry->service_slug] ?? '—' }}</td>
              <td data-label="Received">{{ $enquiry->created_at?->format('j M Y') ?? '—' }}</td>
              <td class="col-actions" data-label="Actions">
                <div class="row-actions"><a class="row-btn" href="{{ route('admin.enquiries.show', $enquiry) }}">Open</a></div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
      @if ($enquiries->isEmpty())
        <p class="clients-empty">{{ $q !== '' ? 'No enquiries match this search.' : 'No enquiries yet.' }}</p>
      @endif
      @include('backend.partials.pager', ['rows' => $enquiries, 'noun' => $enquiries->total() === 1 ? 'enquiry' : 'enquiries', 'emptyNoun' => 'enquiries'])
    </div>
  </section>
@endsection
