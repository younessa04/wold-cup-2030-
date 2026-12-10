<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotelBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id',
        'name',
        'email',
        'check_in_date',
        'check_out_date',
        'adults',
        'children',
        'payment_method',
    ];

    // Define the relationship with the Hotel model
    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }

    // Example method to calculate the total number of guests
    public function getTotalGuestsAttribute()
    {
        return $this->adults + $this->children;
    }

    // Example method to check if the booking dates overlap with another booking
    public function overlapsWithBooking($checkInDate, $checkOutDate)
    {
        return ($this->check_in_date < $checkOutDate && $this->check_out_date > $checkInDate);
    }

    // Example method to send a confirmation email
    public function sendConfirmationEmail()
    {
        // Implementation to send an email confirmation
    }
}
