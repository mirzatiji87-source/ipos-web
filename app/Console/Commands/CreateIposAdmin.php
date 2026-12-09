<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateIposAdmin extends Command
{
    protected $signature = 'ipos:create-admin';

    protected $description = 'Membuat akun administrator pertama iPos Web';

    public function handle(): int
    {
        $name = trim($this->ask('Nama administrator', 'Administrator'));

        $username = strtoupper(
            trim($this->ask('Username', 'ADMIN'))
        );

        $email = strtolower(
            trim($this->ask('Email', 'admin@ipos.local'))
        );

        if (User::where('username', $username)->exists()) {
            $this->error('Username sudah digunakan.');
            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('Email sudah digunakan.');
            return self::FAILURE;
        }

        $password = $this->secret('Password administrator');
        $confirmation = $this->secret('Ulangi password');

        if (strlen($password) < 10) {
            $this->error('Password minimal 10 karakter.');
            return self::FAILURE;
        }

        if (!hash_equals($password, $confirmation)) {
            $this->error('Konfirmasi password tidak cocok.');
            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'role' => 'ADMINISTRATOR',
        ]);

        $this->info("Administrator {$username} berhasil dibuat.");

        return self::SUCCESS;
    }
}
