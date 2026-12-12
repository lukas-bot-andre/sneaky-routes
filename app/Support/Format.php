<?php

namespace App\Support;

use DateTimeInterface;
use Stringable;

/**
 * Small formatting helpers shared by all views.
 */
final class Format
{
    public static function time(mixed $value): string
    {
        $timestamp = self::timestamp($value);

        return $timestamp === null ? '' : date('H:i', $timestamp);
    }

    public static function date(mixed $value): string
    {
        $timestamp = self::timestamp($value);

        return $timestamp === null ? '' : date('D, j M Y', $timestamp);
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
        if ($value === null || $value === '' || $value === false) {
            return null;
        }

        if ($value instanceof DateTimeInterface) {
            return $value->getTimestamp();
        }

        if ($value instanceof Stringable || is_string($value) || is_numeric($value)) {
            $parsed = strtotime((string) $value);

            return $parsed === false ? null : $parsed;
        }

        return null;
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
}
