@extends('layouts.backend')
@section('title', 'Email')
@section('content')
  @php $canManage = auth()->user()->hasPermission('reminders.manage'); @endphp
  <section class="clients-page email-page">
    @include('backend.partials.email-nav')
    <header class="clients-head">
      <div>
        <h1>Watch what is coming</h1>
        <p>Today: {{ \Illuminate\Support\Carbon::parse($overview['today'])->format('j M Y') }}. Send now sends one reminder immediately. Automatic ones go out on the scheduled day after the send time.</p>
      </div>
    </header>
    <div class="dash-stats">
      @foreach (['Expiring in 7 days' => $overview['expiring_in_7_days'], 'Expiring in 15 days' => $overview['expiring_in_15_days'], 'Emails sent this week' => $overview['sent_this_week'], 'Failed' => $overview['failed']] as $label => $value)
        <article class="dash-stat"><span>{{ $label }}</span><strong>{{ $value }}</strong></article>
      @endforeach
    </div>
    <div class="clients-table-wrap">
      <div class="email-card-head"><h2>Upcoming expiries</h2></div>
      <table class="clients-table email-table">
        <thead>
          <tr><th>Client</th><th>Item</th><th>Expiry</th><th>Left</th><th>Next email</th><th>Action</th></tr>
        </thead>
        <tbody>
          @foreach ($overview['items'] as $item)
            <tr>
              <td data-label="Client"><a class="row-link" href="{{ route('admin.email.items.edit', $item['id']) }}">{{ $item['client_name'] }}</a></td>
              <td data-label="Item">{{ $item['type'] }}</td>
              <td data-label="Expiry">{{ \Illuminate\Support\Carbon::parse($item['expiry_date'])->format('j M Y') }}</td>
              <td data-label="Left"><span class="days-pill {{ \App\Support\AdminLook::daysClass($item['days_left']) }}">{{ \App\Support\AdminLook::daysLabel($item['days_left']) }}</span></td>
              <td data-label="Next email">{{ $item['next_email'] }}</td>
              <td data-label="Action">
                @if ($canManage && $item['can_send'])
                  <form method="post" action="{{ route('admin.email.items.send', $item['id']) }}">
                    @csrf
                    <button class="row-btn" type="submit">Send now</button>
                  </form>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
      @if (count($overview['items']) === 0)
        <p class="clients-empty">No expiries in the next window.</p>
      @endif
    </div>
  </section>
@endsection
