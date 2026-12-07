<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PostCategory extends Model
{
    protected $table = 'post_categories';

    protected $fillable = [
        'name',
        'slug',
        'meta_title',
        'meta_description',
        'intro',
    ];

    /** A category with an intro is a real landing page (indexed, in the sitemap). */
    public function hasIntro(): bool
    {
        return trim(strip_tags((string) $this->intro)) !== '';
    }

    /**
     * Series key without the age part: "roden-ot-oganya-3-7-godini" -> "roden-ot-oganya".
     * Used to link the same series for the other age groups.
     */
    public function seriesKey(): ?string
    {
        if (! preg_match('/^(.*?)-+\d+-\d+/', $this->slug, $m)) {
            return null;
        }

        return $m[1];
    }

    /** The same series for the other age groups, youngest first. */
    public function siblings(): \Illuminate\Support\Collection
    {
        $key = $this->seriesKey();
        if ($key === null) {
            return collect();
        }

        return static::query()
            ->where('id', '!=', $this->id)
            ->where('slug', 'like', $key . '-%')
            ->get()
            ->filter(fn (PostCategory $c) => $c->seriesKey() === $key)
            ->sortBy(fn (PostCategory $c) => (int) (preg_match('/(\d+)-\d+/', $c->slug, $m) ? $m[1] : 0))
            ->values();
    }

    protected static function booted(): void
    {
        // Renaming a category's slug in the admin used to leave the old URL as a 404.
        // (Its posts' old URLs are caught by the post-slug fallback in bootstrap/app.php.)
        static::updated(function (PostCategory $category) {
            if ($category->wasChanged('slug') && $category->getOriginal('slug')) {
                Redirect::record('/blog/' . $category->getOriginal('slug'), '/blog/' . $category->slug);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'category_id');
    }
}
