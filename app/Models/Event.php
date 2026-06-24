<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Event extends Model
{
    use HasFactory;

    protected $table = 'AR_events';

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'places_available',
        'location',
        'date_from',
        'date_to',
        'status',
        'image',
    ];

    protected $casts = [
        'date_from' => 'date',
        'date_to' => 'date',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
