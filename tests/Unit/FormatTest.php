<?php

namespace Tests\Unit;

use App\Support\Format;
use DateTimeImmutable;
use Tests\TestCase;

class FormatTest extends TestCase
{
    public function test_time_formats_date_time_objects(): void
    {
        $this->assertSame('14:30', Format::time(new DateTimeImmutable('2026-12-14T14:30:00+00:00')));
    }

    public function test_time_accepts_iso_strings_and_handles_missing_values(): void
    {
        $this->assertSame('23:37', Format::time('2026-12-12T23:37:00+00:00'));
        $this->assertSame('', Format::time(null));
        $this->assertSame('', Format::time(''));
    }

    public function test_time_uses_the_timezone_of_the_value(): void
    {
        $this->assertSame('14:30', Format::time('2026-12-13T14:30:00+05:00'));
        $this->assertSame('14:30', Format::time(new DateTimeImmutable('2026-12-13T14:30:00-08:00')));
    }

    public function test_duration(): void
    {
        $this->assertSame('45 min', Format::duration(2700));
        $this->assertSame('1 h', Format::duration(3600));
        $this->assertSame('1 h 32 min', Format::duration(5520));
        $this->assertSame('', Format::duration(null));
    }

    public function test_delay(): void
    {
        $scheduled = new DateTimeImmutable('2026-12-14T10:00:00+00:00');

        $this->assertSame(5, Format::delay($scheduled, new DateTimeImmutable('2026-12-14T10:05:00+00:00')));
        $this->assertSame(0, Format::delay($scheduled, $scheduled));
        $this->assertNull(Format::delay($scheduled, null));
    }

    public function test_distance(): void
    {
        $this->assertSame('350 m', Format::distance(350.4));
        $this->assertSame('1.2 km', Format::distance(1234.0));
    }
}
