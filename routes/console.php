<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('appointments:send-reminders')->dailyAt('07:00');
Schedule::command('db:backup')->dailyAt('02:00');
