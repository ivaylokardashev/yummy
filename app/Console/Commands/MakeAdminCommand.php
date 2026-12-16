<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;

class MakeAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'yummy:make-admin {email : The email address of an existing user}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Promote an existing user to administrator';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = (string) $this->argument('email');
        $user = User::firstWhere('email', $email);

        if ($user === null) {
            $this->error("No user found with the email {$email}.");

            return self::FAILURE;
        }

        if ($user->isAdmin()) {
            $this->info("{$email} is already an admin.");

            return self::SUCCESS;
        }

        $user->forceFill(['role' => UserRole::Admin])->save();

        $this->info("{$email} is now an admin.");

        return self::SUCCESS;
    }
}
