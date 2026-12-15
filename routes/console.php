<?php

use Illuminate\Support\Facades\Schedule;

// Daily database backup at 03:00 (needs the cron line from README: schedule:run every minute).
Schedule::command('db:backup --keep=14')->dailyAt('03:00');
