<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MeterRecord;

class MeterRecordController extends Controller
{
    public function index()
    {
        $records = MeterRecord::with('customer')->latest()->get();

        return response()->json($records);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'awal' => 'required|numeric',
            'akhir' => 'required|numeric|gte:awal',
            'foto' => 'nullable|string',
            'tanggal_cater' => 'required|date',
        ]);

        $validated['volume'] = $validated['akhir'] - $validated['awal'];
        $validated['tagihan'] = $validated['volume'] * 1000; // contoh hitungan

        $record = MeterRecord::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data catatan meter berhasil disimpan',
            'data' => $record->load('customer')
        ], 201);
    }

    public function upload(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('foto')->store('meter-fotos', 'public');

        return response()->json([
            'path' => asset('storage/' . $path),
        ]);
    }
}
