<?php

namespace Tests\Feature\Models\Traits;

use App\Models\Traits\LocalDates;
use App\Models\User;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** @see LocalDates */
class LocalDatesTest extends TestCase
{
    #[DataProvider('getDates')]
    public function test_date_conversion(string|CarbonInterface $date, string|CarbonInterface $expected): void
    {
        $utc_string = $date instanceof CarbonInterface
            ? $date->copy()->setTimezone('UTC')->toDateTimeString()
            : $date;
        $expected_string = $expected instanceof CarbonInterface
            ? $expected->toDateTimeString()
            : $expected;

        // Using the IP model for minimal requirements
        $model = User::factory()->make();
        $model->created_at = $date;

        $this->assertEquals(
            $expected_string,
            $model->created_at->toDateTimeString()
        );
        $this->assertEquals('Europe/London', $model->created_at->getTimezone());

        $model->save();
        $model->refresh();

        $this->assertDatabaseHas($model, [
            'id'         => $model->id,
            'created_at' => $utc_string,
        ]);

        $this->assertEquals(
            $expected_string,
            $model->created_at->toDateTimeString(),
            'The date/time does not match after reloading data from database.',
        );
        $this->assertEquals(
            'Europe/London',
            $model->created_at->getTimezone(),
            'The timezone does not match after reloading data from database.',
        );
    }

    public static function getDates(): array
    {
        return [
            'Winter Date from string'       => ['2025-01-01 12:00:00', '2025-01-01 12:00:00'],
            'Summer Date from string'       => ['2025-06-01 12:00:00', '2025-06-01 13:00:00'],
            'Winter Dates from Carbon'      => [
                CarbonImmutable::create(2025, 1, 1, 12, 0, 0, 'UTC'),
                CarbonImmutable::create(2025, 1, 1, 12, 0, 0, 'Europe/London'),
            ],
            'Summer Dates from Carbon'      => [
                CarbonImmutable::create(2025, 6, 1, 12, 0, 0, 'UTC'),
                CarbonImmutable::create(2025, 6, 1, 13, 0, 0, 'Europe/London'),
            ],
            'Both Summer Dates from Carbon' => [
                CarbonImmutable::create(2025, 6, 1, 13, 0, 0, 'Europe/London'),
                CarbonImmutable::create(2025, 6, 1, 13, 0, 0, 'Europe/London'),
            ],
        ];
    }
}
