<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemUnit extends Model
{
    protected $fillable = [
        'item_id', 'unit_label', 'condition',
        'location', 'office', 'remarks',
        'borrowed_at', 'returned_at', 'archived',
    ];

    protected $casts = [
        'borrowed_at' => 'date',
        'returned_at' => 'date',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}