<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Decision extends Model
{
    protected $fillable = ['user_id','food_id','budget','pedas','waktu','mood','match_score','harga','via_random','hasil'];
    protected $casts = ['hasil' => 'array', 'via_random' => 'boolean'];
    

    public function food() { return $this->belongsTo(Food::class); }
    public function rating() { return $this->hasOne(Rating::class); }
}
