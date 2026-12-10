<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class TicketBooking extends Model
{
    use HasFactory;

    protected $table = 'ticket_booking';

    protected $fillable = [
        'user_id',
        'match_id',
        'name',
        'prenom',
        'email',
        'category',
        'statut',
        'number_of_tickets',
        'prix',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function match()
    {
        return $this->belongsTo(Game::class);
    }
}
