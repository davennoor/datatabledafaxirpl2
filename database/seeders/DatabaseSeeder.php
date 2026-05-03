<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'dafa',
            'email' => 'dafa@example',
            'password'=>bcrypt('123'),
            'role'=>'admin',
        ]);

        User::create([
            'name' => 'abc',
            'email' => 'abc@example',
            'password'=>bcrypt('123'),
            'role'=>'customer',
        ]);

        Kategori::create([
            'name'=> 'makanan'
        ]);

        Kategori::create([
            'name'=> 'minuman'
        ]);

        Produk::create([
            'name'=>'Roti',
            'harga'=>20000,
            'foto'=>'images/makanan.jpg',
            'kategori_id'=>1,
        ]);

        Produk::create([
            'name'=>'Es Coklat',
            'harga'=>15000,
            'foto'=>'images/minuman.jpg',
            'kategori_id'=>2,
        ]);

        Produk::create([
            'name'=>'Pie',
            'harga'=>30000,
            'foto'=>'images/pie.jpg',
            'kategori_id'=>1,
        ]);

        Produk::create([
            'name'=>'Strawbery',
            'harga'=>30000,
            'foto'=>'images/strawbery.jpeg',
            'kategori_id'=>2,
        ]);
    }
}
