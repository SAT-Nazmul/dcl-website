@if ($site['showFloatingWhatsapp'] || $site['showFloatingCall'])
  <div class="float-actions">
    @if ($site['showFloatingWhatsapp'])
      <a class="float-button float-wa" href="{{ $site['whatsappHref'] }}" target="_blank" rel="noreferrer" aria-label="WhatsApp">
        <svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true">
          <path fill="currentColor" d="M12.04 3C7.31 3 3.5 6.7 3.5 11.28c0 1.46.4 2.88 1.16 4.12L3.4 21l5.78-1.22a8.7 8.7 0 0 0 2.86.48c4.73 0 8.54-3.7 8.54-8.28C20.58 6.7 16.77 3 12.04 3Zm4.86 11.72c-.2.56-1.16 1.06-1.62 1.12-.42.06-.96.08-1.55-.1-.36-.1-.82-.26-1.41-.5-2.48-1.07-4.1-3.56-4.22-3.73-.12-.16-1-1.32-1-2.52s.62-1.78.84-2.02c.22-.24.48-.3.64-.3h.46c.14 0 .34-.06.54.4.2.48.68 1.66.74 1.78.06.12.1.26.02.42-.08.16-.12.26-.24.4-.12.14-.26.32-.36.42-.12.12-.24.24-.1.46.14.22.62 1.02 1.34 1.66.92.82 1.7 1.08 1.94 1.2.24.12.38.1.52-.06.14-.16.6-.7.76-.94.16-.24.32-.2.54-.12.22.08 1.4.66 1.64.78.24.12.4.18.46.28.06.1.06.58-.14 1.14Z"></path>
        </svg>
      </a>
    @endif
    @if ($site['showFloatingCall'])
      <a class="float-button float-call" href="{{ $site['phoneHref'] }}" aria-label="Call {{ $site['phoneDisplay'] }}">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M7 3.5h2.2l1.2 3-1.6 1.1a12 12 0 0 0 5.6 5.6l1.1-1.6 3 1.2V17a2 2 0 0 1-2.2 2A15.5 15.5 0 0 1 5 6.7 2 2 0 0 1 7 3.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"></path>
        </svg>
      </a>
    @endif
  </div>
@endif
