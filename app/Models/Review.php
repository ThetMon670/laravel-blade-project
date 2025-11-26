<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;
    protected $fillable=[
        'hotel_id','customer_name','customer_country','review','rating'
    ];
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }
    
}
