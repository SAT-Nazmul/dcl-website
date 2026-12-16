@php
  $common = 'viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';
@endphp
<span class="nav-ico">
  @if ($name === 'dashboard')
    <svg {!! $common !!}><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"></rect><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"></rect><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"></rect><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"></rect></svg>
  @elseif ($name === 'clients')
    <svg {!! $common !!}><circle cx="12" cy="8" r="3"></circle><path d="M5.5 19.5c1.2-3 3.4-4.5 6.5-4.5s5.3 1.5 6.5 4.5"></path></svg>
  @elseif ($name === 'enquiries')
    <svg {!! $common !!}><rect x="3.5" y="5" width="17" height="14" rx="2"></rect><path d="m4 7 8 6 8-6"></path></svg>
  @elseif ($name === 'email')
    <svg {!! $common !!}><rect x="3" y="5" width="13.5" height="10.5" rx="2"></rect><path d="m3.5 7 6.2 4.2L16 7"></path><circle cx="17.2" cy="16.2" r="3.1"></circle><path d="M17.2 14.8v1.6l1 .7"></path></svg>
  @elseif ($name === 'services')
    <svg {!! $common !!}><rect x="4" y="6" width="16" height="13" rx="2"></rect><path d="M8 6V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v1"></path></svg>
  @elseif ($name === 'blog')
    <svg {!! $common !!}><path d="M7 3.5h7l5 5V20a1.5 1.5 0 0 1-1.5 1.5h-10.5A1.5 1.5 0 0 1 5.5 20V5A1.5 1.5 0 0 1 7 3.5Z"></path><path d="M14 3.5V9h5.5"></path><path d="M8.5 13h7"></path><path d="M8.5 16.5h5"></path></svg>
  @elseif ($name === 'staff')
    <svg {!! $common !!}><circle cx="12" cy="12" r="8.5"></circle><circle cx="12" cy="10" r="2.2"></circle><path d="M7.8 17.2c.8-1.8 2.3-2.7 4.2-2.7s3.4.9 4.2 2.7"></path></svg>
  @elseif ($name === 'settings')
    <svg {!! $common !!}><circle cx="12" cy="12" r="3"></circle><path d="M12 3.5v2.2M12 18.3v2.2M3.5 12h2.2M18.3 12h2.2M6.1 6.1l1.5 1.5M16.4 16.4l1.5 1.5M17.9 6.1l-1.5 1.5M7.6 16.4 6.1 17.9"></path></svg>
  @elseif ($name === 'signout')
    <svg {!! $common !!}><path d="M9 7V5.5A1.5 1.5 0 0 0 7.5 4h-3A1.5 1.5 0 0 0 3 5.5v13A1.5 1.5 0 0 0 4.5 20h3A1.5 1.5 0 0 0 9 18.5V17"></path><path d="M10 12h10"></path><path d="m16 8 4 4-4 4"></path></svg>
  @endif
</span>
