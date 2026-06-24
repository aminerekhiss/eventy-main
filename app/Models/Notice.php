<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    use HasFactory;
    protected $fillable = ['title','notice_date','status'];
    /**
     *
     * @var string
     */
    protected $table = 'AR_notices';
}
