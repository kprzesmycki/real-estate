<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateOwner extends Command
{
    protected $signature = 'app:create-owner';

    protected $description = 'Tworzy jedyne konto użytkownika aplikacji';

    public function handle(): int
    {
        if (User::query()->exists()) {
            $this->components->error('Konto właściciela już istnieje.');

            return self::FAILURE;
        }

        $name = text(label: 'Imię', required: true);
        $email = text(label: 'E-mail', validate: ['email' => 'required|email']);
        $password = password(label: 'Hasło (min. 12 znaków)', validate: ['password' => 'required|min:12']);

        User::query()->forceCreate([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $this->components->info("Konto {$email} zostało utworzone.");

        return self::SUCCESS;
    }
}
