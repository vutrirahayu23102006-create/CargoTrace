<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    protected $table = 'notifications';

    protected $fillable = [
        'user_id',
        'shipment_id',
        'title',
        'message',
        'type',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    // Pengguna yang menerima notifikasi
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Pengiriman yang berkaitan dengan notifikasi
    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }
}
