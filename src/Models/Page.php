<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Page extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $table = 'pagebuilder_pages';

    protected $fillable = [
        'title',
        'slug',
        'content',
        'rendered_content',
        'status',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'featured_image',
        'user_id',
        'published_at',
    ];

    protected $casts = [
        'content'      => 'array',
        'published_at' => 'datetime',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
        'deleted_at'   => 'datetime',
    ];

    protected $attributes = [
        'status'  => 'draft',
        'content' => '{"version":"1.0.0","meta":{},"settings":{},"elements":[]}',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function revisions(): HasMany
    {
        return $this->hasMany(PageRevision::class)->latest('created_at');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(config('auth.providers.users.model', \App\Models\User::class));
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeSearch($query, ?string $term)
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('slug', 'like', "%{$term}%")
              ->orWhere('seo_title', 'like', "%{$term}%");
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors & Mutators
    |--------------------------------------------------------------------------
    */

    public function setSlugAttribute(?string $value): void
    {
        $this->attributes['slug'] = $value
            ? Str::slug($value)
            : Str::slug($this->attributes['title'] ?? 'page');
    }

    public function getIsPublishedAttribute(): bool
    {
        return $this->status === 'published'
            && $this->published_at !== null
            && $this->published_at->lte(now());
    }

    public function getIsDraftAttribute(): bool
    {
        return $this->status === 'draft';
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function publish(): void
    {
        $this->update([
            'status'       => 'published',
            'published_at' => $this->published_at ?? now(),
        ]);
    }

    public function unpublish(): void
    {
        $this->update([
            'status'       => 'draft',
            'published_at' => null,
        ]);
    }

    public function getEmptyContentStructure(): array
    {
        return [
            'version'  => '1.0.0',
            'meta'     => [
                'created_at'    => now()->toIso8601String(),
                'updated_at'    => now()->toIso8601String(),
                'editor_version'=> '1.0.0',
            ],
            'settings' => [
                'background' => null,
                'custom_css' => null,
                'custom_js'  => null,
            ],
            'elements' => [],
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Page $page) {
            if (empty($page->content)) {
                $page->content = $page->getEmptyContentStructure();
            }

            if (empty($page->slug) && ! empty($page->title)) {
                $page->slug = Str::slug($page->title);
            }
        });
    }
}
