@extends('layouts.backend')
@section('title', 'Enquiry notice')
@section('content')
  <form class="client-form" method="post" action="{{ route('admin.settings.enquiries.update') }}">
    @csrf
    @method('PUT')
    @include('backend.partials.settings-head', ['title' => 'Enquiry notice', 'intro' => 'The enquiry is always saved. Mail is sent only when this is on, and a mail failure does not remove the enquiry.'])
    <section class="client-card">
      <h2>Notification</h2>
      <div class="client-fields">
        <label class="client-field is-wide">Notification email *<input name="enquiry_notify_email" type="email" value="{{ old('enquiry_notify_email', $setting->enquiry_notify_email) }}" required><small>Can be different from the public site email.</small></label>
        <label class="client-check"><input type="checkbox" name="enquiry_notify_enabled" value="1" @checked(old('enquiry_notify_enabled', $setting->enquiry_notify_enabled))> Send an email when a new enquiry is saved</label>
      </div>
    </section>
  </form>
@endsection
