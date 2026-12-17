<?php

namespace App\Models;

use App\Helpers\EncryptedRouteHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class GalleryCategory extends Model
{
    use HasFactory, SoftDeletes;

    public const EVENT_SECTIONS = [
        'international-event' => 'International Event',
        'national-event' => 'National Event',
        'pelatihan' => 'Pelatihan',
    ];

    private static bool $eventSectionsEnsured = false;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $appends = ['encrypted_id'];

    /**
     * Get encrypted ID for URL usage.
     */
    public function getEncryptedIdAttribute(): string
    {
        return EncryptedRouteHelper::encrypt($this->id);
    }

    // Boot method to auto-generate slug
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });

        static::updating(function ($category) {
            if ($category->isDirty('name') && !$category->isDirty('slug')) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    // Relationships
    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }

    public function activeGalleries()
    {
        return $this->hasMany(Gallery::class)->where('is_active', true)->orderBy('order');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('name');
    }

    /**
     * Ensure the 3 built-in Dokumentasi Event sections exist in gallery_categories.
     */
    public static function ensureEventSectionsExist(): void
    {
        if (self::$eventSectionsEnsured) {
            return;
        }
        self::$eventSectionsEnsured = true;

        try {
            $order = 1;
            foreach (self::EVENT_SECTIONS as $slug => $name) {
                $existing = static::withTrashed()
                    ->where('slug', $slug)
                    ->orWhereRaw('LOWER(name) = ?', [strtolower($name)])
                    ->first();

                if ($existing) {
                    if ($existing->trashed()) {
                        $existing->restore();
                    }
                    if (!$existing->is_active) {
                        $existing->update(['is_active' => true]);
                    }
                } else {
                    static::create([
                        'name' => $name,
                        'slug' => $slug,
                        'description' => 'Dokumentasi kegiatan ' . $name . ' PT Visi Yosindo Medikal.',
                        'order' => $order,
                        'is_active' => true,
                    ]);
                }
                $order++;
            }
        } catch (\Throwable $e) {
            // Keep page rendering safely if DB lacks write permission during read request
        }
    }
}
