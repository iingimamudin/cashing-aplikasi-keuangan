<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\KasMasuk;
use App\Models\KasKeluar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
        ]);

        // create some additional users to associate with kas entries
        User::factory(5)->create();

        $faker = \Faker\Factory::create('id_ID');

        // create dummy kas_masuk entries
        for ($i = 0; $i < 50; $i++) {
            KasMasuk::create([
                'tanggal' => $faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
                'keterangan' => $faker->sentence(6),
                'jumlah' => $faker->numberBetween(10000, 1000000),
                'user_id' => User::inRandomOrder()->first()->id,
            ]);
        }

        // create dummy kas_keluar entries
        for ($i = 0; $i < 40; $i++) {
            KasKeluar::create([
                'tanggal' => $faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
                'keterangan' => $faker->sentence(6),
                'jumlah' => $faker->numberBetween(10000, 1000000),
                'user_id' => User::inRandomOrder()->first()->id,
            ]);
        }
    }
}
