<?php

namespace App\Support;

class AdminLook
{
    /** @var list<array{background: string, color: string}> */
    private const TONES = [
        ['background' => '#fde7ef', 'color' => '#e11d48'],
        ['background' => '#d9f6f4', 'color' => '#0f766e'],
        ['background' => '#fef3c7', 'color' => '#b45309'],
        ['background' => '#dcfce7', 'color' => '#15803d'],
        ['background' => '#e0e7ff', 'color' => '#4338ca'],
        ['background' => '#f3e8ff', 'color' => '#7c3aed'],
    ];

    public static function initials(string $name): string
    {
        $words = preg_split('/\s+/', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if ($words === []) {
            return '?';
        }
        if (count($words) === 1) {
            return strtoupper(substr($words[0], 0, 2));
        }

        return strtoupper($words[0][0].$words[1][0]);
    }

    public static function toneStyle(string $name): string
    {
        $hash = 0;
        $length = strlen($name);
        for ($i = 0; $i < $length; $i++) {
            $hash = ($hash + ord($name[$i])) % count(self::TONES);
        }
        $tone = self::TONES[$hash];

        return 'background: '.$tone['background'].'; color: '.$tone['color'].';';
    }

    public static function label(string $value): string
    {
        $value = str_replace('_', ' ', $value);

        return $value === '' ? '' : strtoupper($value[0]).substr($value, 1);
    }

    public static function daysClass(int $days): string
    {
        if ($days < 0) {
            return 'overdue';
        }
        if ($days <= 7) {
            return 'soon';
        }
        if ($days <= 15) {
            return 'near';
        }

        return 'later';
    }

    public static function daysLabel(int $days): string
    {
        if ($days < 0) {
            return 'Overdue';
        }
        if ($days === 1) {
            return '1 day';
        }

        return $days.' days';
    }
}
