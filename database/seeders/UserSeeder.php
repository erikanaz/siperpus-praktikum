<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for($i = 0; $i < 30; $i++){
            $npm = $faker->unique()->numerify('55201#####');

            DB::table('users')->insert([
                'npm' => $npm,
                'username' => $faker->userName(),
                'first_name' => $faker->firstName(),
                'last_name' => $faker->lastName(),
                'email' => $faker->email(),
                'password'=> Hash::make('123'),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        
    }
}
