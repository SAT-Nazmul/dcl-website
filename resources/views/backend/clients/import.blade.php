@extends('layouts.backend')

@section('title', 'Import clients')

@section('content')
  <section class="clients-page">
    <header class="clients-head">
      <div>
        <p class="client-crumb">
          <a href="{{ route('admin.clients.index') }}">Clients</a>
          <span>/</span>
          Import
        </p>
        <h1>Import clients</h1>
        <p>Upload a CSV file. A matching email or phone is skipped, and existing records are not overwritten.</p>
      </div>
      <div class="clients-actions">
        <a class="admin-btn ghost" href="{{ route('admin.clients.template') }}">Download template</a>
        <a class="admin-btn ghost" href="{{ route('admin.clients.index') }}">Back to clients</a>
      </div>
    </header>

    <form class="clients-panel import-panel" method="post" action="{{ route('admin.clients.import.store') }}" enctype="multipart/form-data">
      @csrf
      <x-csv-upload :error="$errors->first('file')" />
      <div class="import-actions">
        <button class="admin-btn solid" type="submit" disabled>Upload</button>
      </div>
    </form>

    @if ($result)
      @foreach ([['Imported', $result['succeeded'] ?? [], 'success', 'No clients were imported.'], ['Not imported', $result['failures'] ?? [], 'failure', 'No rows failed.']] as [$title, $rows, $kind, $empty])
        <div class="clients-table-wrap" data-import-results data-page-size="25">
          <div class="import-summary">
            <h2>{{ $title }}</h2>
            <span>{{ count($rows) }}</span>
          </div>
          <table class="clients-table">
            <thead>
              <tr>
                <th>Line</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                @if ($kind === 'success')
                  <th class="import-client-id">Client ID</th>
                @else
                  <th class="import-reason">Reason</th>
                @endif
              </tr>
            </thead>
            <tbody>
              @foreach ($rows as $row)
                <tr>
                  <td class="client-id">{{ $row['line'] ?? '—' }}</td>
                  <td>{{ $row['name'] ?: '—' }}</td>
                  <td class="client-contact">{{ $row['email'] ?: '—' }}</td>
                  <td class="client-contact">{{ $row['phone'] ?: '—' }}</td>
                  <td class="{{ $kind === 'success' ? 'import-client-id' : 'import-reason' }}">{{ $kind === 'success' ? ($row['client_code'] ?: '—') : ($row['reason'] ?: '—') }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
          @if (count($rows) === 0)
            <p class="clients-empty">{{ $empty }}</p>
          @else
            <div class="clients-pager">
              <span data-range></span>
              <div class="pager-actions">
                <button type="button" data-prev>Previous</button>
                <button type="button" data-next>Next</button>
              </div>
            </div>
          @endif
        </div>
      @endforeach
    @endif
  </section>
@endsection
