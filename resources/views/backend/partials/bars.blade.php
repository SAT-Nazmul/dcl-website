@php
  $peak = max(1, (int) collect($rows)->max('total'));
@endphp
<section class="dash-panel">
  <header>
    <h2>{{ $title }}</h2>
    <p>{{ $text }}</p>
  </header>
  @if (collect($rows)->isEmpty())
    <p class="dash-empty">{{ $empty }}</p>
  @else
    <ul class="dash-bars tone-{{ $tone }}">
      @foreach (collect($rows)->take(6) as $row)
        <li>
          <div>
            <span>{{ $row->label }}</span>
            <strong>{{ $row->total }}</strong>
          </div>
          <i style="width: {{ max(8, (int) round(((int) $row->total / $peak) * 100)) }}%"></i>
        </li>
      @endforeach
    </ul>
  @endif
</section>
