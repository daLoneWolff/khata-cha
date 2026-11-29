<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssistantDraft extends Model
{
    public const STATUS_EXTRACTING = 'extracting';

    public const STATUS_READY = 'ready';

    public const STATUS_REVIEWED = 'reviewed';

    public const STATUS_SAVED = 'saved';

    public const STATUS_DISCARDED = 'discarded';

    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'shop_id',
        'user_id',
        'type',
        'status',
        'source_filename',
        'source_paths',
        'extracted',
        'confidence',
        'error_message',
        'linked_type',
        'linked_id',
    ];

    protected $casts = [
        'source_paths' => 'array',
        'extracted' => 'array',
        'confidence' => 'float',
    ];

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
