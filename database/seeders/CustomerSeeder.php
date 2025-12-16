<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Customer::create([
            'name' => 'Ahmad Ali',
            'phone' => '0999999999',
        ]);

        Customer::create([
            'name' => 'Sara Mohammad',
            'phone' => '0988888888',
        ]);
    }

}
