<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = ['user_id','food_id','decision_id','rating','pilih_lagi','harga_sepadan','feedback'];
    public function food() { return $this->belongsTo(Food::class); }
}
