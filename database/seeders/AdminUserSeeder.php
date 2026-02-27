<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      
        if (User::where('is_admin', true)->exists()) {
            $this->command->info('Admin user already exists. Skipping...');
            return;
        }

        User::create([
            'mobile_number' => '963999888777', 
            'password'      => Hash::make('AdminPass123!'),
            
           
            'is_admin'      => true,          
            'status'        => 'approved',   
            
          
            'first_name'    => 'System',
            'last_name'     => 'Admin',
            'birth_date'    => '1990-01-01',
            
            'personal_photo'=> null, 
            'id_photo'      => null,
        ]);

        $this->command->info('Default Admin user created successfully: 963999888777');
    }
}