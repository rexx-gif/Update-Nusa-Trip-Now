<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tour_id',
        'booking_date',
        'quantity',
        'total_price',
        'status',
        'payment_token',
        'payment_url',
        'proof_of_payment',
        'rejection_reason',
    ];

    // Relasi: Satu booking dimiliki oleh satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Satu booking untuk satu paket wisata
    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }

    // Hotel relation removed - hotel features no longer used

    // Relasi: Satu booking punya satu data pembayaran
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
