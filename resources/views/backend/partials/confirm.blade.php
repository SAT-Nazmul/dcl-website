@if (! empty($confirm))
  <div class="confirm-backdrop">
    <div class="confirm-dialog" role="dialog" aria-modal="true">
      <h2>{{ $confirm['title'] }}</h2>
      <p>{{ $confirm['body'] }}</p>
      <div class="confirm-actions">
        <a class="admin-btn ghost" href="{{ $confirm['cancel'] }}">Cancel</a>
        <form method="post" action="{{ $confirm['action'] }}">
          @csrf
          @method('DELETE')
          <button class="admin-btn solid" type="submit">Delete</button>
        </form>
      </div>
    </div>
  </div>
@endif
