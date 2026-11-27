<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'full_name' => 'John Smith',
                'email' => 'john@example.com',
                'phone' => '09171234567',
            ],
            [
                'full_name' => 'Maria Santos',
                'email' => 'maria@example.com',
                'phone' => '09281234567',
            ],
            [
                'full_name' => 'James Wilson',
                'email' => 'james@example.com',
                'phone' => '09391234567',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}