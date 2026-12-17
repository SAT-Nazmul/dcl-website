@if (session('enquiry_sent'))
  <div class="form-success" role="status">
    <h2>Message received</h2>
    <p>
      DCL has your enquiry. You can also call {{ $site['phoneDisplay'] }} or send a WhatsApp
      message on the same number.
    </p>
    <a class="button secondary" href="{{ url()->current() }}">Send another message</a>
  </div>
@else
  <form class="enquiry-form" method="post" action="{{ route('enquiries.store') }}" novalidate>
    @csrf
    <input type="hidden" name="source" value="{{ $source }}">
    @php
      $selectedService = old('service_slug', $initialService);
    @endphp
    @foreach (['name' => 'Name', 'phone' => 'Phone', 'email' => 'Email'] as $name => $label)
      <div class="field">
        <label for="{{ $name }}">{{ $label }}</label>
        <input
          id="{{ $name }}"
          name="{{ $name }}"
          type="{{ $name === 'email' ? 'email' : 'text' }}"
          value="{{ old($name) }}"
          autocomplete="{{ $name === 'phone' ? 'tel' : $name }}"
          @if ($errors->has($name)) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif
        >
        @error($name)
          <p class="field-error" id="{{ $name }}-error">{{ $message }}</p>
        @enderror
      </div>
    @endforeach
    <div class="field">
      <label for="service_slug">Service</label>
      <select id="service_slug" name="service_slug" @if ($errors->has('service_slug')) aria-invalid="true" aria-describedby="service_slug-error" @endif>
        <option value="">Not sure yet</option>
        @foreach ($services as $service)
          <option value="{{ $service['slug'] }}" @selected($selectedService === $service['slug'])>{{ $service['name'] }}</option>
        @endforeach
      </select>
      @error('service_slug')
        <p class="field-error" id="service_slug-error">{{ $message }}</p>
      @enderror
    </div>
    <div class="field">
      <label for="message">Message</label>
      <textarea
        id="message"
        name="message"
        rows="6"
        @if ($errors->has('message')) aria-invalid="true" aria-describedby="message-error" @endif
      >{{ old('message') }}</textarea>
      @error('message')
        <p class="field-error" id="message-error">{{ $message }}</p>
      @enderror
    </div>
    @if (session('form_error'))
      <p class="form-error" role="alert">{{ session('form_error') }}</p>
    @endif
    <button type="submit" class="button">Send message</button>
  </form>
@endif
