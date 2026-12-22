<?php

namespace Tests\Feature;

use Illuminate\Console\Scheduling\Schedule;
use Tests\TestCase;

class ResetStockScheduleTest extends TestCase
{
    public function test_reset_stock_command_is_scheduled_daily_at_midnight_jakarta_time(): void
    {
        $schedule = $this->app->make(Schedule::class);

        $event = collect($schedule->events())->first(function ($event) {
            return str_contains((string) $event->command, 'menu:reset-stock');
        });

        $this->assertNotNull($event, 'Command menu:reset-stock should be registered in the scheduler.');
        $this->assertSame('0 0 * * *', $event->expression);
        $this->assertSame('Asia/Jakarta', $event->timezone);
    }
}
