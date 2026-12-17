@props([
    'name' => 'image',
    'multiple' => false,
    'images' => [],
    'accept' => 'image/jpeg,image/png,image/webp',
    'maxMb' => 4,
    'error' => null,
])

<div
  class="image-uploader"
  data-image-uploader
  data-multiple="{{ $multiple ? '1' : '0' }}"
  data-max-bytes="{{ (int) $maxMb * 1024 * 1024 }}"
  data-accept="{{ $accept }}"
  data-remove-name="{{ $multiple ? 'remove_'.$name.'[]' : 'remove_'.$name }}"
>
  <label class="image-drop">
    <span class="image-drop-title">{{ $multiple ? 'Upload images' : 'Upload an image' }}</span>
    <span>{{ $multiple ? 'Choose one or more images, or drop them here.' : 'Choose an image, or drop it here.' }}</span>
    <input type="file" name="{{ $multiple ? $name.'[]' : $name }}" accept="{{ $accept }}" @if ($multiple) multiple @endif>
  </label>
  <p class="image-uploader-error" @unless ($error) hidden @endunless>{{ $error }}</p>
  <ul class="image-previews">
    @foreach ($images as $image)
      @continue(empty($image['url']))
      <li data-existing="{{ $image['id'] }}">
        <img src="{{ $image['url'] }}" alt="">
        <span>{{ $image['name'] ?? 'Image' }}</span>
        <button type="button" data-remove aria-label="Remove {{ $image['name'] ?? 'image' }}">Remove</button>
      </li>
    @endforeach
  </ul>
</div>
@once
  <script src="/backend/js/image-uploader.js"></script>
@endonce
