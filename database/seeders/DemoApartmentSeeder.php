<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Apartment;
use Illuminate\Database\Seeder;

class DemoApartmentSeeder extends Seeder
{
    public function run()
    {
      
        if (User::count() < 1) {
            $this->command->info('Creating 5 dummy users');
            User::factory(5)->create(); 
        }

        Apartment::factory(6)->create();

        $this->command->info('Successfully created 6 approved demo apartments with linked images.');
    }
}