<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdEvent extends Model
{
    public const TYPE_IMPRESSION = 'impression';
    public const TYPE_CLICK = 'click';

    public const TYPES = [
        self::TYPE_IMPRESSION,
        self::TYPE_CLICK,
    ];

    protected $fillable = [
        'advertisement_id',
        'type',
        'ip_address',
        'user_agent',
    ];

    public function advertisement(): BelongsTo
    {
        return $this->belongsTo(Advertisement::class);
    }
}
