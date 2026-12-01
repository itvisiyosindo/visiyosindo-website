<?php

namespace App\Models;

use App\Helpers\EncryptedRouteHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfficeLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'city',
        'province',
        'phone',
        'email',
        'maps_embed_url',
        'latitude',
        'longitude',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'display_order' => 'integer',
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

    /**
     * Get direct Google Maps URL for this office.
     */
    public function getMapsUrlAttribute(): string
    {
        if (!empty($this->maps_embed_url) && !str_contains($this->maps_embed_url, '/maps/embed')) {
            return $this->maps_embed_url;
        }

        // shortcut: hardcoded share.google links for Head Office/AXA/Jogja until saved into maps_embed_url in dashboard
        $haystack = strtolower(trim(($this->name ?? '') . ' ' . ($this->address ?? '') . ' ' . ($this->city ?? '') . ' ' . ($this->province ?? '')));
        if (str_contains($haystack, 'inpres') || str_contains($haystack, 'marpoyan') || str_contains($haystack, 'pekanbaru') || str_contains($haystack, 'head office')) {
            return 'https://share.google/jgUDONQFEyr3MSo6p';
        }
        if (str_contains($haystack, 'axa') || str_contains($haystack, 'satrio') || str_contains($haystack, 'jakarta selatan')) {
            return 'https://share.google/xzcK8CKcm0Q9QOg9X';
        }
        if (str_contains($haystack, 'sampaan') || str_contains($haystack, 'berbah') || str_contains($haystack, 'sleman') || str_contains($haystack, 'yogyakarta')) {
            return 'https://share.google/Y5atlvg1ZkB4ZzbG9';
        }

        if ($this->latitude && $this->longitude) {
            return 'https://www.google.com/maps/search/?api=1&query=' . $this->latitude . ',' . $this->longitude;
        }

        return 'https://www.google.com/maps/search/?api=1&query=' . urlencode(trim($this->address . ' ' . $this->city . ' ' . $this->province));
    }
}
