<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Medication;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $perawat = User::create([
            'name' => 'Suster Fitri', 'email' => 'fitri@tbeats.com',
            'password' => Hash::make('password123'), 'role' => 'perawat',
        ]);

        $pasien1 = User::create([
            'name' => 'Budi Santoso', 'email' => 'budi@pasien.com',
            'password' => Hash::make('password123'), 'role' => 'pasien',
            'perawat_id' => $perawat->id,
        ]);

        Medication::create([
            'user_id' => $pasien1->id, 'nama_obat' => 'Rifampisin',
            'takaran' => '1 Kapsul (450mg)', 'jam_minum' => '06:00:00', 'aturan_makan' => 'sebelum_makan',
        ]);
    }
}

}
