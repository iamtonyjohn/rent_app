<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('app:create-admin', function () {
    $name = $this->ask('Admin name');
    $phone = $this->ask('Phone number (used to log in)');
    $password = $this->secret('Password (at least 8 characters)');

    if (! $name || ! $phone || strlen((string) $password) < 8) {
        $this->error('Name, phone and a password of at least 8 characters are required.');
        return 1;
    }
    if (\App\Models\User::where('phone', $phone)->exists()) {
        $this->error('That phone number is already registered.');
        return 1;
    }

    \App\Models\User::create(['name' => $name, 'phone' => $phone, 'password' => $password, 'role' => 'admin']);
    $this->info('Admin created.');
})->purpose('Create an admin login');
