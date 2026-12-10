<?php

// app/Models/Category.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'price', 'information'];

    // Define the relationship with the Stadium model if needed
    public function stadium()
    {
        return $this->belongsTo(Stadium::class);
    }
}
