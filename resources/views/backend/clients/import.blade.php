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
      <label class="client-field">CSV file
        <input type="file" name="file" accept=".csv,text/csv" required>
        @error('file')<small class="client-field-error">{{ $message }}</small>@enderror
      </label>
      <div class="import-actions">
        <button class="admin-btn solid" type="submit">Upload</button>
      </div>
    </form>

    @if ($result)
      @foreach ([['Imported', $result['succeeded'] ?? [], 'success'], ['Not imported', $result['failures'] ?? [], 'failure']] as [$title, $rows, $kind])
        <div class="clients-table-wrap">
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
              @forelse ($rows as $row)
                <tr>
                  <td class="client-id">{{ $row['line'] ?? '—' }}</td>
                  <td>{{ $row['name'] ?: '—' }}</td>
                  <td class="client-contact">{{ $row['email'] ?: '—' }}</td>
                  <td class="client-contact">{{ $row['phone'] ?: '—' }}</td>
                  <td class="{{ $kind === 'success' ? 'import-client-id' : 'import-reason' }}">{{ $kind === 'success' ? ($row['client_code'] ?: '—') : ($row['reason'] ?: '—') }}</td>
                </tr>
              @empty
                <tr><td colspan="5">{{ $kind === 'success' ? 'No clients were imported.' : 'No rows failed.' }}</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      @endforeach
    @endif
  </section>
@endsection
