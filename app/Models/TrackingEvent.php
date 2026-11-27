<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrackingEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipment_id',
        'location_id',
        'created_by',
        'status',
        'event_time',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'event_time' => 'datetime',
        ];
    }

    // Pengiriman yang memiliki riwayat tracking ini
    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    // Lokasi terjadinya tracking
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    // Pengguna yang mencatat tracking
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
