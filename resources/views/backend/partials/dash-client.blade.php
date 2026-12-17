<span class="client-avatar" style="{{ \App\Support\AdminLook::toneStyle($client->name) }}">{{ \App\Support\AdminLook::initials($client->name) }}</span>
<span class="dash-list-copy">
  <strong>{{ $client->name }}</strong>
  <small>{{ $client->client_code }}</small>
</span>
<span class="status-label {{ $client->status }}">{{ \App\Support\AdminLook::label($client->status) }}</span>
