<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Petugas Satu',
            'email' => 'petugas@mail.com',
            'password' => Hash::make('password'),
        ]);

        // Dummy pelanggan
        for ($i = 1; $i <= 5; $i++) {
            Customer::create([
                'kode' => 'CUST00' . $i,
                'nama' => 'Pelanggan ' . $i,
                'alamat' => 'Jalan Mawar No. ' . $i,
                'rt' => '0' . $i,
                'rw' => '01',
                'no_meter' => 'MTR00' . $i,
            ]);
        }
    }
}
