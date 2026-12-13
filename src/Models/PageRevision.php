<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageRevision extends Model
{
    public $timestamps = false;

    protected $table = 'pagebuilder_page_revisions';

    protected $fillable = [
        'page_id',
        'content',
        'user_id',
        'note',
        'created_at',
    ];

    protected $casts = [
        'content'    => 'array',
        'created_at' => 'datetime',
    ];

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(config('auth.providers.users.model', \App\Models\User::class));
    }
}
