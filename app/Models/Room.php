<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;
    protected $fillable=[
        'hotel_id','room_number','room_type','size_m2','view','max_adult','max_children','price','currency','description'
    ];
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }
     public function beds()
    {
        return $this->hasMany(Bed::class);
    }
    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_room')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }
    public function amenities()
    {
        return $this->belongsToMany(Amenity::class,'room_amenity','room_id','amenity_id');
    }
    public function images()
    {
        return $this->hasMany(Image::class);
    }
}
