<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use PhpParser\Node\Expr\Cast\Bool_;

class Payment extends Model
{
    use HasFactory;
    protected $fillable=[
        'booking_id',
        'name',
        'amount',
        'status',
    ];
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
