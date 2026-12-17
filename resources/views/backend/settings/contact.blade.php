@extends('layouts.backend')
@section('title', 'Contact')
@section('content')
  <form class="client-form" method="post" action="{{ route('admin.settings.contact.update') }}">
    @csrf
    @method('PUT')
    @include('backend.partials.settings-head', ['title' => 'Contact', 'intro' => 'The phone and WhatsApp number are separate. This email is the public address, not the enquiry notice.'])
    <section class="client-form-grid">
      <div class="client-card">
        <h2>Phone and WhatsApp</h2>
        <div class="client-fields">
          <label class="client-field is-wide">Phone *<input name="phone_display" value="{{ old('phone_display', $setting->phone_display) }}" placeholder="01730-710435" required></label>
          <label class="client-field is-wide">Phone link *<input name="phone_href" value="{{ old('phone_href', $setting->phone_href) }}" placeholder="tel:+8801730710435" required><small>Updated from the phone when you have not edited it.</small></label>
          <label class="client-field is-wide">WhatsApp number *<input name="whatsapp_number" value="{{ old('whatsapp_number', $setting->whatsapp_number) }}" inputmode="numeric" required><small>Digits with the country code, for example 8801730710435.</small></label>
        </div>
      </div>
      <div class="client-card">
        <h2>Email and buttons</h2>
        <div class="client-fields">
          <label class="client-field is-wide">Site email *<input name="site_email" type="email" value="{{ old('site_email', $setting->site_email) }}" required></label>
          <label class="client-check"><input type="checkbox" name="show_floating_whatsapp" value="1" @checked(old('show_floating_whatsapp', $setting->show_floating_whatsapp))> Show the floating WhatsApp button</label>
          <label class="client-check"><input type="checkbox" name="show_floating_call" value="1" @checked(old('show_floating_call', $setting->show_floating_call))> Show the floating call button</label>
        </div>
      </div>
    </section>
  </form>
@endsection
