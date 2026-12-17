@if (($icon ?? '') === 'search')
  <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="6.5"></circle><path d="m16 16 4 4" stroke-linecap="round"></path></svg>
@elseif (($icon ?? '') === 'clear')
  <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m7 7 10 10M17 7 7 17" stroke-linecap="round"></path></svg>
@elseif (($icon ?? '') === 'plus')
  <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14" stroke-linecap="round"></path></svg>
@elseif (($icon ?? '') === 'upload')
  <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 16V6" stroke-linecap="round"></path><path d="m8 9 4-4 4 4" stroke-linecap="round" stroke-linejoin="round"></path><path d="M5 19h14" stroke-linecap="round"></path></svg>
@endif
