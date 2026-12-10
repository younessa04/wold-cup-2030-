<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'team1',
        'team2',
        'logo1',
        'logo2',
        'date',
        'stade',
        'stage',
        'groupe',
    ];
    protected $table = 'matches'; // Specify the table name explicitly

    public function ticketBookings()
    {
        return $this->hasMany(TicketBooking::class);
    }
}
