<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Event;

class Category extends Model
{
    use HasFactory;
    protected $fillable = ['priority','name'];
    /**
     * 
     *
     * @var string
     */
    protected $table = 'AR_categories';

    public function events()
    {
        return $this->hasMany(Event::class, 'category_id');
    }
}
