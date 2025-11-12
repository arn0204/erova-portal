<?php

use Illuminate\Support\Facades\Schedule;
use Omni\Log\Commands\HealthCheck;
use Omni\Log\Commands\Watchers;

// Error monitoring (omni)
Schedule::command(HealthCheck::class)->mondays()->at('01:05');
Schedule::command(Watchers::class)->everyThirtyMinutes();
