<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class EnquirySeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        foreach (range(1, 50) as $index) {
            DB::table('enquiries')->insert([
                'name'       => $faker->name(),
                'mobile'     => $faker->phoneNumber(),
                'email'      => $faker->unique()->safeEmail(),
                'adddress'   => $faker->address(), // matches your migration spelling
                'city'       => $faker->city(),
                'country'    => $faker->country(),
                'prod_id'    => $faker->numberBetween(1, 10), // assuming 10 products
                'message'    => $faker->sentence(8),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}