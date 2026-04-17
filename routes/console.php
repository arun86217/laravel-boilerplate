<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance and receives
| all of the arguments and options passed to the command line.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/**
 * Add your custom Artisan commands here
 * Example:
 *
 * Artisan::command('app:create-user {email}', function (string $email) {
 *     User::create(['email' => $email, 'name' => 'User']);
 * })->describe('Create a new user');
 */
