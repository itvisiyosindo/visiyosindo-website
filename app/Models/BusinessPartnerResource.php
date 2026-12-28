<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class BusinessPartnerResource extends Model
{
    protected $table = 'business_partner_resources';

    public const TYPE_CATALOG = 'catalog';
    public const TYPE_BROCHURE = 'brochure';
    public const TYPE_PROMO_CONTENT = 'promo_content';
    public const TYPE_PRODUCT_KNOWLEDGE = 'product_knowledge';
    public const TYPE_TRAINING_WEBINAR = 'training_webinar';

    public const TYPES = [
        self::TYPE_CATALOG => 'Katalog & Harga Produk',
        self::TYPE_BROCHURE => 'Brosur Produk',
        self::TYPE_PROMO_CONTENT => 'Konten Promosi',
        self::TYPE_PRODUCT_KNOWLEDGE => 'Materi Product Knowledge',
        self::TYPE_TRAINING_WEBINAR => 'Training & Webinar',
    ];

    protected $fillable = [
        'type',
        'title',
        'category_label',
        'description',
        'partner_price',
        'retail_price',
        'file_path',
        'external_url',
        'event_date',
        'for_category',
        'is_active',
        'display_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'display_order' => 'integer',
    ];

    public static function ensureTableExists(): void
    {
        if (Schema::hasTable('business_partner_resources')) {
            return;
        }

        Schema::create('business_partner_resources', function (Blueprint $table) {
            $table->id();
            $table->string('type', 40)->index();
            $table->string('title');
            $table->string('category_label', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('partner_price', 100)->nullable();
            $table->string('retail_price', 100)->nullable();
            $table->string('file_path')->nullable();
            $table->string('external_url', 500)->nullable();
            $table->string('event_date', 100)->nullable();
            $table->string('for_category', 30)->default('all');
            $table->boolean('is_active')->default(true);
            $table->integer('display_order')->default(0);
            $table->timestamps();
        });
    }

    public function getFileUrlAttribute(): ?string
    {
        if (! $this->file_path) {
            return null;
        }
        if (str_starts_with($this->file_path, 'http://') || str_starts_with($this->file_path, 'https://') || str_starts_with($this->file_path, '/')) {
            return $this->file_path;
        }

        // Serve partner files via authenticated portal route so confidential pricelists stay private and work on cPanel without storage symlink
        return route('partner.resources.file', $this->id);
    }

    public function getAdminFileUrlAttribute(): ?string
    {
        if (! $this->file_path) {
            return null;
        }
        if (str_starts_with($this->file_path, 'http://') || str_starts_with($this->file_path, 'https://') || str_starts_with($this->file_path, '/')) {
            return $this->file_path;
        }

        return route('dashboard.business-partners.resources.file', $this->id);
    }

    public function resolveLocalFilePath(): ?string
    {
        if (! $this->file_path) {
            return null;
        }
        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($this->file_path)) {
                return Storage::disk($disk)->path($this->file_path);
            }
        }

        return null;
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
