<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medication extends Model
{
    protected $fillable = [
        'user_id', 'nama_obat', 'takaran', 'jam_minum', 'aturan_makan'
    ];

    public function pasien()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
