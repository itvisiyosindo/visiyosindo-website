<?php

namespace App\Models;

use App\Helpers\EncryptedRouteHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'position',
        'image',
        'linkedin',
        'email',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    protected $appends = ['encrypted_id'];

    /**
     * Get encrypted ID for URL usage.
     */
    public function getEncryptedIdAttribute(): string
    {
        return EncryptedRouteHelper::encrypt($this->id);
    }

    /**
     * Get resolved image URL (supports both storage uploads and public assets).
     */
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        if (str_starts_with($this->image, 'assets/')) {
            $fullPath = base_path('public/' . $this->image);
            $version = file_exists($fullPath) ? ('?v=' . filemtime($fullPath)) : '';
            return asset($this->image) . $version;
        }

        return asset('storage/' . $this->image);
    }

    /**
     * One-time sync for Mega's updated photo and Dimas Chandra Winata when migrations haven't been run manually.
     */
    public static function ensureLatestTeamUpdates(): void
    {
        try {
            if (static::where('name', 'Dimas Chandra Winata')->exists()) {
                return;
            }

            static::where('name', 'like', '%mega%')->update([
                'image' => 'assets/images/teams/mega.jpg',
            ]);

            $nextOrder = ((int) static::max('order')) + 1;
            static::create([
                'name' => 'Dimas Chandra Winata',
                'position' => 'IT Support and Development',
                'image' => 'assets/images/teams/dimas-chandra-winata.jpg',
                'order' => $nextOrder,
                'is_active' => true,
            ]);
        } catch (\Throwable $e) {
            // Silently continue if DB is not ready
        }
    }

    /**
     * Scope to get only active team members.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to order by custom order field.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }
}
