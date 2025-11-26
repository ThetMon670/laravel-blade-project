<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;
    protected $fillable=[
        'name','location','check_in_time','check_out_time','description','rating'
    ];
    public function room()
    {
        return $this->hasMany(Room::class);
    }
     public function review()
    {
        return $this->hasMany(HotelReview::class, 'hotel_id');
    }
    public function facility()
    {
        return $this->belongsToMany(Facility::class,'hotel_facility','hotel_id','id');
    }
    
}
