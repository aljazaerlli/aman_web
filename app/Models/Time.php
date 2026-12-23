<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Time extends Model
{
    use HasFactory;
    protected $guarded = [];

    /** First and last bookable hour, and the step between slots. */
    public const FIRST_HOUR = 3;
    public const LAST_HOUR = 23;
    public const STEP_MINUTES = 30;

    /**
     * Every bookable slot as 24-hour "HH:MM" => readable label,
     * e.g. "14:30" => "2:30 pm". The expert forms are built from this list,
     * so the values always match the "H:i" validation.
     */
    public static function slots(): array
    {
        $slots = [];
        for ($h = self::FIRST_HOUR; $h <= self::LAST_HOUR; $h++) {
            for ($m = 0; $m < 60; $m += self::STEP_MINUTES) {
                $value = sprintf('%02d:%02d', $h, $m);
                $slots[$value] = self::label($value);
            }
        }
        return $slots;
    }

    /**
     * Turn any stored time into "HH:MM" (24-hour), or null if it can't be read.
     * Understands the new format ("14:30") and the older saved values
     * ("3am", "3.30pm", "05.30", "09:20am").
     */
    public static function normalize(?string $value): ?string
    {
        $v = strtolower(trim((string) $value));

        if (preg_match('/^(\d{1,2})(?:[:.](\d{2}))?\s*(am|pm)$/', $v, $m)) {
            $h = (int) $m[1] % 12;
            if ($m[3] === 'pm') {
                $h += 12;
            }
            $min = isset($m[2]) && $m[2] !== '' ? (int) $m[2] : 0;
        } elseif (preg_match('/^(\d{1,2})[:.](\d{2})$/', $v, $m)) {
            [$h, $min] = [(int) $m[1], (int) $m[2]];
        } else {
            return null;
        }

        return ($h < 24 && $min < 60) ? sprintf('%02d:%02d', $h, $min) : null;
    }

    /** Readable label for a stored time, e.g. "2:30 pm". Unknown values are shown as saved. */
    public static function label(?string $value): string
    {
        $n = self::normalize($value);
        if ($n === null) {
            return (string) $value;
        }
        [$h, $m] = array_map('intval', explode(':', $n));
        return sprintf('%d:%02d %s', ($h % 12) ?: 12, $m, $h < 12 ? 'am' : 'pm');
    }
}
