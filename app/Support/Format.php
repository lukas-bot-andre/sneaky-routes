<?php

namespace App\Support;

use DateTimeImmutable;
use DateTimeInterface;
use Exception;
use Stringable;

/**
 * Small formatting helpers shared by all views.
 */
final class Format
{
    /**
     * Renders the time in the timezone carried by the value itself (MOTIS
     * returns ISO 8601 timestamps with offsets) instead of converting it
     * into the server timezone.
     */
    public static function time(mixed $value): string
    {
        $date = self::toDateTime($value);

        return $date === null ? '' : $date->format('H:i');
    }

    public static function date(mixed $value): string
    {
        $date = self::toDateTime($value);

        return $date === null ? '' : $date->format('D, j M Y');
    }

    /**
     * Formats a duration in seconds as "1 h 32 min" (or "45 min").
     */
    public static function duration(?int $seconds): string
    {
        if ($seconds === null || $seconds < 0) {
            return '';
        }

        $minutes = (int) round($seconds / 60);
        $hours = intdiv($minutes, 60);
        $minutes %= 60;

        if ($hours === 0) {
            return $minutes.' '.trans('app.common.min');
        }

        if ($minutes === 0) {
            return $hours.' '.trans('app.common.h');
        }

        return $hours.' '.trans('app.common.h').' '.$minutes.' '.trans('app.common.min');
    }

    /**
     * Delay in minutes between scheduled and actual time; 0 = on time,
     * negative = early. Null when either time is missing.
     */
    public static function delay(mixed $scheduled, mixed $actual): ?int
    {
        $scheduledTimestamp = self::timestamp($scheduled);
        $actualTimestamp = self::timestamp($actual);

        if ($scheduledTimestamp === null || $actualTimestamp === null) {
            return null;
        }

        return (int) round(($actualTimestamp - $scheduledTimestamp) / 60);
    }

    public static function timestamp(mixed $value): ?int
    {
        return self::toDateTime($value)?->getTimestamp();
    }

    /**
     * Distance in meters formatted as "1.2 km" / "350 m".
     */
    public static function distance(?float $meters): string
    {
        if ($meters === null || $meters < 0) {
            return '';
        }

        if ($meters < 1000) {
            return round($meters).' '.trans('app.common.m');
        }

        return trans('app.common.km', ['distance' => number_format($meters / 1000, 1)]);
    }

    private static function toDateTime(mixed $value): ?DateTimeInterface
    {
        if ($value instanceof DateTimeInterface) {
            return $value;
        }

        if ($value instanceof Stringable || is_string($value)) {
            $string = trim((string) $value);

            if ($string === '') {
                return null;
            }

            try {
                return new DateTimeImmutable($string);
            } catch (Exception) {
                return null;
            }
        }

        if (is_numeric($value)) {
            try {
                return new DateTimeImmutable('@'.$value);
            } catch (Exception) {
                return null;
            }
        }

        return null;
    }
}
