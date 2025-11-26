<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotelReview extends Model
{
    use HasFactory;
    protected $fillable = [
        'customer_id',
        'hotel_id',
        'title',
        'content',
        'rating',
    ];
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    // Relationship with hotel
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function getCustomerNameAttribute()
    {
        return $this->customer->name;
    }

    public function getFormattedRatingAttribute()
    {
        return $this->rating . '/5';
    }
}
