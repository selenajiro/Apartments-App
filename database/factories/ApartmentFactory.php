<?php

namespace Database\Factories;

use App\Models\Apartment;
use App\Models\User; 
use Illuminate\Database\Eloquent\Factories\Factory;

class ApartmentFactory extends Factory
{
    protected $model = Apartment::class;

    public function definition()
    {

        $syrianGovernorates = [
            'Damascus', 'Rif Dimashq', 'Aleppo', 'Homs', 'Hama',
            'Latakia', 'Tartus', 'Daraa', 'As-Suwayda', 'Deir ez-Zor',
            'Al-Hasakah', 'Raqqa', 'Idlib', 'Quneitra'
        ];

        $syrianDistricts = [
            'Mezzeh', 'Malki', 'Abu Rummaneh', 'Salhiyah',
            'Hamra', 'Jableh', 'Al-Qardahah', 'Baniyas',
            'Al Waar', 'Kafar Sousa', 'Furkan', 'Al Jameeliya',
        ];

        $demoImagePaths = [
            'apartment_images/apartment_1.jpg',
            'apartment_images/apartment_2.jpg',
            'apartment_images/apartment_3.jpg',
            'apartment_images/apartment_4.jpg',
            'apartment_images/apartment_5.jpg',
            'apartment_images/apartment_6.jpg',
        ];

        $userId = User::inRandomOrder()->first()->id;

        return [
            'user_id' => $userId,
            'govermenate' => $this->faker->randomElement($syrianGovernorates), 
            'price_per_night' => $this->faker->numberBetween(50, 500),
            'address' => $this->faker->randomElement($syrianDistricts) . ' Street No. ' . $this->faker->numberBetween(1, 99),
            'area' => $this->faker->numberBetween(80, 250),
            'floor_number' => $this->faker->numberBetween(1, 10),
            'number_of_rooms' => $this->faker->numberBetween(1, 5),
            'main_image_path' => $this->faker->randomElement($demoImagePaths), 
            'status' => 'approved', 
        ];
    }
}
