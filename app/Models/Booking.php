<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    protected $fillable=[
        'customer_id',
        'admin_id',
        'check_in_date',
        'check_out_date',
        'status'
    ];
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
    public function customer()
    {
        return $this->hasMany(Admin::class);
    }
    public function rooms()
    {
        return $this->belongsToMany(Room::class, 'booking_room')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }
}
