<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;
    protected $guarded = [];

    /**
     * 
     *
     * @var string
     */
    protected $table = 'AR_carts';

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
