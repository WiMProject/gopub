<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', Role::ADMIN)->firstOrFail();
        $publisherRole = Role::where('name', Role::PUBLISHER)->firstOrFail();
        $userRole = Role::where('name', Role::USER)->firstOrFail();

        // Accounts documented in the README.
        $this->seedUser('admin@gopub.com', 'Admin User', $adminRole->id, 'System administrator', 'GoPub Organization');
        $this->seedUser('publisher@gopub.com', 'Publisher User', $publisherRole->id, 'Demo publisher account', 'GoPub Organization');
        $this->seedUser('user@gopub.com', 'Regular User', $userRole->id, 'Demo regular user account', 'GoPub Organization');

        // Extra demo accounts used by the publication seeder.
        for ($i = 1; $i <= 100; $i++) {
            $this->seedUser(
                "publisher{$i}@example.com",
                "Publisher {$i}",
                $publisherRole->id,
                "Publisher bio {$i}",
                "Institution {$i}"
            );

            $this->seedUser(
                "user{$i}@example.com",
                "User {$i}",
                $userRole->id,
                "User bio {$i}",
                'Institution '.($i + 100)
            );
        }
    }

    /**
     * Create the user when missing, or update the existing demo account
     * without re-hashing its password on every seed run.
     */
    private function seedUser(
        string $email,
        string $name,
        int $roleId,
        ?string $bio,
        ?string $institution
    ): void {
        $user = User::firstOrNew(['email' => $email]);

        $user->fill([
            'name' => $name,
            'role_id' => $roleId,
            'bio' => $bio,
            'institution' => $institution,
        ]);

        if (! $user->exists) {
            $user->password = 'password';
        }

        $user->save();
    }
}
