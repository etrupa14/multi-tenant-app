<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Invoice;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Hash::make(env('TEST_DATA_PASSWORD', 'test123'));

        // Create 10 organizations with users and invoices
        for ($i = 1; $i <= 10; $i++) {
            $organization = Organization::create([
                'name' => "Organization {$i}",
            ]);

            // Create admin user for this organization
            User::create([
                'organization_id' => $organization->id,
                'name' => "Admin {$i}",
                'email' => "admin_{$i}@cpras.com",
                'password' => $password,
                'role' => UserRole::ADMIN,
            ]);

            // Create accountant user for this organization
            User::create([
                'organization_id' => $organization->id,
                'name' => "Accountant {$i}",
                'email' => "org_{$i}@cpras.com",
                'password' => $password,
                'role' => UserRole::ACCOUNTANT,
            ]);

            // Create 5 invoices for each organization
            Invoice::factory()->count(5)->create([
                'organization_id' => $organization->id,
            ]);
        }
    }
}
