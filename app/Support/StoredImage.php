<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class StoredImage
{
    /**
     * @return array<string, list<string>>
     */
    public static function rules(string $name = 'image', bool $multiple = false): array
    {
        $file = ['file', 'mimes:jpg,jpeg,png,webp', 'max:4096'];
        if ($multiple) {
            return [
                $name => ['nullable', 'array', 'max:12'],
                $name.'.*' => $file,
                'remove_'.$name => ['nullable', 'array'],
                'remove_'.$name.'.*' => ['integer'],
            ];
        }

        return [
            $name => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_'.$name => ['nullable', 'boolean'],
        ];
    }

    public static function replace(?string $current, ?UploadedFile $file, string $directory, bool $remove): ?string
    {
        if ($file) {
            self::delete($current);

            return $file->store($directory, 'public');
        }
        if ($remove) {
            self::delete($current);

            return null;
        }

        return $current;
    }

    public static function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
