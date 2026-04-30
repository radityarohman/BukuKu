<?php

namespace Database\Seeders;

use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriBukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // for ($i = 0; $i <= 5; $i++) {
        //     $faker = Faker::create();
        //     KategoriBuku::factory()->create([
        //         'nama_kategori' => $faker->cate

        //     ]);
        // }

        $faker = Faker::create();

        DB::table('kategori_bukus')->insert(
            [
                'nama_kategori' => 'Fiksi',
                'deskripsi_kategori' => $faker->text,
            ]
        );
    }
}
