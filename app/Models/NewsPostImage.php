<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewsPostImage extends Model
{
    public const TYPE_IMAGE = 'image';
    public const TYPE_VIDEO = 'video';

    /** Max size per video, in MB. Change it here and the validation + form hints follow. */
    public const MAX_VIDEO_MB = 100;
    protected $fillable = ['news_post_id', 'image_path', 'type', 'caption', 'order'];

    protected $attributes = ['type' => self::TYPE_IMAGE];

    public function post(): BelongsTo
    {
        return $this->belongsTo(NewsPost::class, 'news_post_id');
    }

    public function isVideo(): bool
    {
        return $this->type === self::TYPE_VIDEO;
    }
}
