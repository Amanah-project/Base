<?php

namespace Amanah\Common\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Article extends Model
{
    protected $table = 'articles';

    protected $fillable = [
        'title',
        'url',
        'load_text',
        'language',
        'type',
        'published_at',
        'author',
        'accepted_at',
        'accepted_by',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'accepted_at' => 'datetime',
        'accepted_by' => 'integer',
    ];

    protected $attributes = [
        'type' => 'news',
    ];

    public function scopeAccepted(Builder $query)
    {
        return $query->whereNotNull('accepted_at');
    }

    public function scopePending(Builder $query)
    {
        return $query->whereNull('accepted_at');
    }

    public function scopeWithStatus(Builder $query, string $status = 'all')
    {
        return match ($status) {
            'accepted' => $query->accepted(),
            'pending' => $query->pending(),
            default => $query,
        };
    }
}
