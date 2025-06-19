<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GuardianFactory extends Factory
{
    public function definition()
    {
        // Common Zimbabwean first names
        $firstNames = [
            'Tendai', 'Farai', 'Tatenda', 'Tinashe', 'Kudzai',
            'Rumbidzai', 'Nyasha', 'Munyaradzi', 'Tawanda', 'Blessing',
            'Memory', 'Panashe', 'Rutendo', 'Tariro', 'Chengetai',
            'Shamiso', 'Tendekai', 'Tafadzwa', 'Anesu', 'Ruvimbo'
        ];

        // Common Zimbabwean last names
        $lastNames = [
            'Moyo', 'Ndlovu', 'Mugabe', 'Chiwenga', 'Mutasa',
            'Chakava', 'Marufu', 'Chidzonga', 'Mpofu', 'Sibanda',
            'Nyoni', 'Ncube', 'Khumalo', 'Dube', 'Maphosa',
            'Tshuma', 'Nkomo', 'Matanga', 'Gumbo', 'Shumba'
        ];

        // Generate Zimbabwean national ID (format: XX-XXXXXX XXX)
        $nationalId = $this->faker->numerify('##-###### ###');

        // Generate Zimbabwean phone number
        $phonePrefixes = ['077', '078', '071', '073'];
        $phone = $phonePrefixes[array_rand($phonePrefixes)] . $this->faker->numerify('#######');

        return [
            'first_name' => $this->faker->randomElement($firstNames),
            'last_name' => $this->faker->randomElement($lastNames),
            'national_id' => $nationalId,
            'phone' => $phone,
//            'relationship' => $this->faker->randomElement(['Father', 'Mother', 'Uncle', 'Aunt', 'Grandfather', 'Grandmother']),
            'address' => $this->faker->streetAddress . ', ' .
                $this->faker->randomElement(['Harare', 'Bulawayo', 'Mutare', 'Gweru', 'Masvingo', 'Chitungwiza']),
        ];
    }

//    // Configure relationship with children
//    public function withChildren($count = 2)
//    {
//        return $this->afterCreating(function (Guardian $guardian) use ($count) {
//            Child::factory()
//                ->count($count)
//                ->create(['guardian_id' => $guardian->id]);
//        };
//    }
}
