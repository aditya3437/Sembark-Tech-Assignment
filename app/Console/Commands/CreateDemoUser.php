<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\User;
use Illuminate\Console\Command;

class CreateDemoUser extends Command
{
    protected $signature = 'demo:user {email} {role=admin} {name=Demo User}';

    protected $description = 'Create or update a demo client user with password "password".';

    public function handle(): int
    {
        $role = $this->argument('role');

        if (! in_array($role, [User::ROLE_ADMIN, User::ROLE_MEMBER], true)) {
            $this->error('Role must be admin or member.');

            return self::FAILURE;
        }

        $company = Company::firstOrCreate(['name' => 'Demo Client']);

        User::updateOrCreate(
            ['email' => $this->argument('email')],
            [
                'company_id' => $company->id,
                'name' => $this->argument('name'),
                'password' => 'password',
                'role' => $role,
            ]
        );

        $this->info("Created {$role}: {$this->argument('email')} / password");

        return self::SUCCESS;
    }
}
