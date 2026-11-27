<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DelayRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'low_max_hours',
        'medium_max_hours',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'low_max_hours' => 'decimal:2',
            'medium_max_hours' => 'decimal:2',
        ];
    }

    // Admin yang terakhir mengubah aturan keterlambatan
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
