<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder; 
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $faker = Faker::create();

        foreach (range(1, 100) as $index) {
            DB::table('contacts')->insert([
                'name'       => $faker->name(),
                'mobile'     => $faker->phoneNumber(),
                'email'      => $faker->unique()->safeEmail(),
                'adddress'   => $faker->address(), // matches your migration spelling
                'city'       => $faker->city(),
                'country'    => $faker->country(),
                'regards'    => 'test',
                'message'    => $faker->sentence(8),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
