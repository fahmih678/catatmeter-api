<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\MeterRecord;

use Illuminate\Database\Eloquent\Factories\Factory;

class MeterRecordFactory extends Factory
{
    protected $model = MeterRecord::class; // 🟢 penting

    public function definition(): array
    {

        return [
            'customer_id' => Customer::factory(),
            'awal' => $this->faker->numberBetween(1000, 1200),
            'akhir' => $this->faker->numberBetween(1201, 1400),
            'volume' => $this->faker->numberBetween(10, 200),
            'tagihan' => $this->faker->numberBetween(10000, 50000),
            'foto' => null,
            'status' => 'Belum Lunas',
            'petugas' => $this->faker->name(),
            'tanggal_cater' => now()->toDateString(),
        ];
    }
}
