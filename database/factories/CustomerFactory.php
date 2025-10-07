<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    protected $model = Customer::class; // 🟢 penting

    public function definition(): array
    {
        return [
            'kode' => $this->faker->unique()->numerify('CUST###'),
            'nama' => $this->faker->name(),
            'alamat' => $this->faker->address(),
            'rt' => $this->faker->numberBetween(1, 10),
            'rw' => $this->faker->numberBetween(1, 10),
            'no_meter' => $this->faker->unique()->numerify('MTR###'),
            'status' => 'aktif',
        ];
    }
}
