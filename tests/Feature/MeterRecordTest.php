<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Customer;
use App\Models\MeterRecord;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MeterRecordTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function a_meter_record_belongs_to_a_customer()
    {
        // 1️⃣ Buat customer
        $customer = Customer::factory()->create();

        // 2️⃣ Buat meter record terkait customer tersebut
        $record = MeterRecord::factory()->create([
            'customer_id' => $customer->id,
        ]);

        // 3️⃣ Ambil relasinya
        $relatedCustomer = $record->customer;

        // 4️⃣ Pastikan relasinya benar
        $this->assertInstanceOf(Customer::class, $relatedCustomer);
        $this->assertEquals($customer->id, $relatedCustomer->id);
    }

    /** @test */
    public function can_load_customer_when_querying_meter_records()
    {
        $customer = Customer::factory()->create([
            'nama' => 'Pelanggan Satu'
        ]);

        $record = MeterRecord::factory()->create([
            'customer_id' => $customer->id,
        ]);

        // 1️⃣ Query dengan eager load relasi
        $records = MeterRecord::with('customer')->get();

        // 2️⃣ Pastikan ada data dan relasinya termuat
        $this->assertTrue($records->first()->relationLoaded('customer'));
        $this->assertEquals('Pelanggan Satu', $records->first()->customer->nama);
    }
}
