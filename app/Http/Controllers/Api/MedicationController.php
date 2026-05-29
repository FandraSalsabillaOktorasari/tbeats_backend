<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medication;
use Illuminate\Http\Request;

class MedicationController extends Controller
{
    public function store(Request $request)
    {
        if ($request->user()->role !== 'pasien') {
            return response()->json(['message' => 'Hanya pasien yang dapat mengatur obat.'], 403);
        }

        $request->validate([
            'nama_obat' => 'required|string',
            'takaran' => 'required|string',
            'jam_minum' => 'required|date_format:H:i',
            'aturan_makan' => 'required|in:sebelum_makan,sesudah_makan,bebas'
        ]);

        $medication = $request->user()->medications()->create($request->all());

        return response()->json(['message' => 'Jadwal obat ditambahkan', 'medication' => $medication], 201);
    }

    public function index(Request $request)
    {
        return response()->json($request->user()->medications);
    }
}
