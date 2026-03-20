<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomInventory extends Model
{
    protected $fillable = [
        'room_type_id',
        'date',
        'total_inventory',
        'booked_count',
        'price_modifier'
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'date' => 'date',
        'price_modifier' => 'decimal:2',
    ];

    /**
     * Relationship: Every inventory record belongs back to a RoomType.
     */
    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    /**
     * Accessor: Calculate remaining rooms on the fly.
     */
    public function getAvailableRoomsAttribute(): int
    {
        return $this->total_inventory - $this->booked_count;
    }

    /**
     * Scope: Easily filter inventory for a specific date range.
     */
    public function scopeBetweenDates($query, $from, $to)
    {
        return $query->whereBetween('date', [$from, $to]);
    }
}
