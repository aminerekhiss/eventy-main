<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Show extends Model
{
    use HasFactory;

    protected $table = 'AR_shows';

    protected $fillable = [
        'name',
        'description',
        'price',
        'capacity',
        'show_date',
        'status',
        'image',
    ];

    protected $casts = [
        'show_date' => 'date',
    ];
}
