<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PageTemplate extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $table = 'pagebuilder_templates';

    protected $fillable = [
        'name',
        'type',
        'content',
        'thumbnail',
        'is_global',
        'user_id',
    ];

    protected $casts = [
        'content'   => 'array',
        'is_global' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(config('auth.providers.users.model', \App\Models\User::class));
    }

    public function scopeGlobal($query)
    {
        return $query->where('is_global', true);
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }
}
