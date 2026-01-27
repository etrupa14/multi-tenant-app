<?php

namespace Database\Seeders;

use App\Enums\InvoiceStatus;
use App\Enums\UserRole;
use App\Models\Invoice;
use App\Models\Organization;
use App\Models\User;
use App\Models\Vendor;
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

            // Create 3-5 vendors for each organization
            $vendors = [];
            $vendorNames = [
                'Acme Corporation',
                'Global Services Ltd',
                'TechVendor Inc',
                'Premium Supplies Co',
                'Elite Solutions',
            ];

            foreach (array_slice($vendorNames, 0, rand(3, 5)) as $vendorName) {
                $vendors[] = Vendor::create([
                    'organization_id' => $organization->id,
                    'name' => $vendorName,
                    'contact_email' => strtolower(str_replace(' ', '', $vendorName)) . '@example.com',
                    'contact_phone' => fake()->phoneNumber(),
                ]);
            }

            // Create 5 invoices for each organization
            foreach (range(1, 5) as $j) {
                Invoice::create([
                    'organization_id' => $organization->id,
                    'vendor_id' => $vendors[array_rand($vendors)]->id,
                    'amount' => fake()->randomFloat(2, 100, 50000),
                    'status' => fake()->randomElement(InvoiceStatus::cases()),
                ]);
            }
        }
    }
}
