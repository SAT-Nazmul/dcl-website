@props([
    'name' => 'file',
    'error' => null,
    'maxMb' => 5,
])

<div class="csv-upload" data-csv-upload data-max-bytes="{{ (int) $maxMb * 1024 * 1024 }}">
  <label class="csv-drop">
    <span class="csv-drop-title">Upload a CSV file</span>
    <span>Choose a .csv file, or drop it here.</span>
    <input type="file" name="{{ $name }}" accept=".csv,text/csv">
  </label>
  <p class="csv-upload-error" @unless ($error) hidden @endunless>{{ $error }}</p>
  <div class="csv-file" hidden>
    <span>
      <strong data-name></strong>
      <small data-size></small>
    </span>
    <button type="button" data-remove>Remove</button>
  </div>
</div>
@once
  <script src="/backend/js/csv-upload.js"></script>
@endonce
