<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Event;
use App\Models\Show;

class Reservation extends Model
{
    use HasFactory;

    protected $table = 'AR_reservations';
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function show()
    {
        return $this->belongsTo(Show::class);
    }
}
