@php
  $common = 'width="72" height="72" viewBox="0 0 72 72" fill="none" aria-hidden="true"';
@endphp
@if ($slug === 'accounts')
  <svg {!! $common !!}>
    <rect x="14" y="16" width="44" height="40" rx="6" stroke="currentColor" stroke-width="2"></rect>
    <path d="M14 28h44M28 28v28M14 42h44" stroke="currentColor" stroke-width="2"></path>
  </svg>
@elseif ($slug === 'licensing')
  <svg {!! $common !!}>
    <circle cx="36" cy="30" r="14" stroke="currentColor" stroke-width="2"></circle>
    <path d="M26 42l-4 14 14-6 14 6-4-14" stroke="currentColor" stroke-width="2" stroke-linejoin="round"></path>
  </svg>
@elseif ($slug === 'intellectual-property')
  <svg {!! $common !!}>
    <circle cx="36" cy="36" r="18" stroke="currentColor" stroke-width="2"></circle>
    <path d="M28 36.5l5 5 11-12" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"></path>
  </svg>
@elseif ($slug === 'company')
  <svg {!! $common !!}>
    <path d="M16 56V28l20-10 20 10v28" stroke="currentColor" stroke-width="2" stroke-linejoin="round"></path>
    <path d="M30 56V40h12v16M24 34h4M44 34h4M24 44h4M44 44h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
  </svg>
@else
  <svg {!! $common !!}>
    <rect x="18" y="14" width="36" height="44" rx="6" stroke="currentColor" stroke-width="2"></rect>
    <path d="M26 28h20M26 36h20M26 44h12" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
  </svg>
@endif
