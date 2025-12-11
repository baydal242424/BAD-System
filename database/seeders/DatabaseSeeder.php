<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use App\Models\Plan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => bcrypt('password')]
        );

        // Seed Plans
        Plan::firstOrCreate(
            ['plan_name' => 'Basic Plan'],
            [
                'description' => 'limited features, ideal for entry-level users',
                'price' => 9.99,
                'billing_cycle' => 'monthly',
            ]
        );
        Plan::firstOrCreate(
            ['plan_name' => 'Standard Plan'],
            [
                'description' => 'balanced features for regular users',
                'price' => 19.99,
                'billing_cycle' => 'monthly',
            ]
        );
        Plan::firstOrCreate(
            ['plan_name' => 'Premium Plan'],
            [
                'description' => 'full access with priority support',
                'price' => 49.99,
                'billing_cycle' => 'monthly',
            ]
        );
        Plan::firstOrCreate(
            ['plan_name' => 'Enterprise Plan'],
            [
                'description' => 'tailored for large organizations',
                'price' => 99.99,
                'billing_cycle' => 'monthly',
            ]
        );
        Plan::firstOrCreate(
            ['plan_name' => 'Trial Plan'],
            [
                'description' => 'free access for a limited time',
                'price' => 0.00,
                'billing_cycle' => 'monthly',
            ]
        );

        // Seed Customers
        Customer::firstOrCreate(
            ['email' => 'john@example.com'],
            [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'contact_no' => '1234567890',
                'address' => '123 Main St',
            ]
        );
        Customer::firstOrCreate(
            ['email' => 'jane@example.com'],
            [
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'contact_no' => '0987654321',
                'address' => '456 Oak Ave',
            ]
        );
        Customer::firstOrCreate(
            ['email' => 'bob@example.com'],
            [
                'first_name' => 'Bob',
                'last_name' => 'Johnson',
                'contact_no' => '5555555555',
                'address' => '789 Pine Rd',
            ]
        );
    }
}
