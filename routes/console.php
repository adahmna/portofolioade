<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

Artisan::command('admin:buat', function () {
    $email = $this->ask('Email admin');
    $sandi = $this->secret('Kata sandi (minimal 8 karakter)');
    if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen((string) $sandi) < 8) {
        return $this->error('Email tidak valid atau kata sandi terlalu pendek.');
    }
    User::where('email', '!=', $email)->delete();
    User::updateOrCreate(['email' => $email], ['name' => 'Admin', 'password' => bcrypt($sandi)]);
    $this->info('Admin siap. Login di /admin/login');
});
