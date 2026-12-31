@props([
    'name',
    'value' => '',
    'placeholder' => '',
])

<div {{ $attributes->merge(['class' => 'rich-editor']) }} data-rich-editor data-placeholder="{{ $placeholder }}">
  <textarea name="{{ $name }}" hidden>{{ $value }}</textarea>
  <div class="rich-editor-surface"></div>
</div>
@pushOnce('styles')
  <link rel="stylesheet" href="/backend/vendor/quill/quill.snow.css">
@endPushOnce
@pushOnce('scripts')
  <script src="/backend/vendor/quill/quill.js"></script>
  <script src="/backend/js/rich-editor.js"></script>
@endPushOnce
