<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    protected $table = 'foods';

    protected $fillable = [
        'user_id', 'nama', 'harga', 'waktu_menit',
        'jenis', 'kategori', 'tingkat_pedas', 'lokasi', 'gambar',
    ];

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}