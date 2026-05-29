<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasienController extends Controller
{
    public function store(Request $request)
    {
        if ($request->user()->role !== 'perawat') {
            return response()->json(['message' => 'Hanya perawat yang dapat mendaftarkan pasien.'], 403);
        }

        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        $pasien = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pasien',
            'perawat_id' => $request->user()->id,
        ]);

        return response()->json(['message' => 'Akun Pasien berhasil dibuat', 'pasien' => $pasien], 201);
    }

    public function index(Request $request)
    {
        return response()->json($request->user()->pasiens);
    }
}
