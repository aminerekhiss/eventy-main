<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $guarded = [];
    /**
     * 
     *
     * @var string
     */
    protected $table = 'AR_orders';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
    public function items()
    {
        return $this->belongsToMany(Item::class, 'order_items', 'order_id', 'item_id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function show()
    {
        return $this->belongsTo(Show::class);
    }

   
    public function getItemNamesAttribute() {
        // Read the raw column value (avoid relation collision with items())
        $raw = $this->getAttribute('items') ?? '';
        if (trim($raw) === '') {
            return '';
        }
        $itemIds = array_filter(array_map('trim', explode(',', $raw)));
        if (empty($itemIds)) {
            return '';
        }
        return \App\Models\Item::whereIn('id', $itemIds)->pluck('name')->implode(', ');
    }
}
