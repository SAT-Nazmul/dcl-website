@extends('layouts.backend')
@section('title', 'Office')
@section('content')
  <form class="client-form" method="post" action="{{ route('admin.settings.office.update') }}">
    @csrf
    @method('PUT')
    @include('backend.partials.settings-head', ['title' => 'Office', 'intro' => 'The name, person, and address printed on the card and the website.'])
    <section class="client-card">
      <h2>Firm</h2>
      <div class="client-fields">
        <label class="client-field">Firm name *<input name="firm_name" value="{{ old('firm_name', $setting->firm_name) }}" required></label>
        <label class="client-field">Short name *<input name="short_name" value="{{ old('short_name', $setting->short_name) }}" required></label>
        <label class="client-field">Person *<input name="person_name" value="{{ old('person_name', $setting->person_name) }}" required></label>
        <label class="client-field">Role *<input name="role" value="{{ old('role', $setting->role) }}" required></label>
        <label class="client-field is-wide">Qualifications *<input name="qualifications" value="{{ old('qualifications', $setting->qualifications) }}" required></label>
        <label class="client-field is-wide">Address line 1 *<input name="address_line_1" value="{{ old('address_line_1', $setting->address_line_1) }}" required></label>
        <label class="client-field is-wide">Address line 2 *<input name="address_line_2" value="{{ old('address_line_2', $setting->address_line_2) }}" required></label>
        <label class="client-field is-wide">Google Maps URL *<input name="map_url" value="{{ old('map_url', $setting->map_url) }}" required><small>An https link.</small></label>
        <label class="client-field is-wide">Office hours<input name="office_hours" value="{{ old('office_hours', $setting->office_hours) }}"><small>Shown on the site only when this has a value.</small></label>
        <label class="client-field is-wide">Footer line *<input name="footer_line" value="{{ old('footer_line', $setting->footer_line) }}" required></label>
      </div>
    </section>
  </form>
@endsection
