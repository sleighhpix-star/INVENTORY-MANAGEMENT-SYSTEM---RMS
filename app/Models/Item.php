<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $table = 'items';

    protected $fillable = [
        'article',
        'description',
        'category',         // ← DINAGDAG — ito ang dahilan ng null!
        'author',
        'serial_number',
        'model_number',
        'bar_code_number',
        'old_number',
        'new_number',
        'unit',
        'value',
        'card',
        'physical',
        'office',
        'location',
        'condition',
        'remarks',
        'photo',
        'archived',
        'borrowed_at',
        'returned_at',
    ];

    protected $casts = [
        'borrowed_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    public function borrowHistories()
    {
        return $this->hasMany(BorrowHistory::class)->orderByDesc('borrowed_at');
    }

    public function units()
    {
        return $this->hasMany(ItemUnit::class);
    }
}