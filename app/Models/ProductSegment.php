<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class ProductSegment extends Model
{
    protected $table = 'page_contents';

    protected $fillable = [
        'page_key',
        'section_key',
        'title',
        'subtitle',
        'content',
        'data',
        'image_path',
        'is_active',
        'display_order',
    ];

    protected $casts = [
        'data' => 'array',
        'is_active' => 'boolean',
    ];

    public static function allMeta(): array
    {
        return [
            'rsia' => [
                'slug' => 'rsia',
                'label' => 'RSIA',
                'title' => 'Produk untuk RSIA',
                'subtitle' => 'Rekomendasi peralatan medis dan radiologi pilihan untuk Rumah Sakit Ibu & Anak (RSIA).',
                'badge' => 'Segmen RSIA',
            ],
            'klinik' => [
                'slug' => 'klinik',
                'label' => 'Klinik',
                'title' => 'Produk untuk Klinik',
                'subtitle' => 'Solusi alat radiologi dan kesehatan ringkas, akurat, dan efisien untuk operasional Klinik.',
                'badge' => 'Segmen Klinik',
            ],
            'mcu' => [
                'slug' => 'mcu',
                'label' => 'MCU',
                'title' => 'Produk untuk MCU',
                'subtitle' => 'Peralatan pencitraan diagnostik dan pemeriksaan medis andal untuk layanan Medical Check-Up (MCU).',
                'badge' => 'Segmen MCU',
            ],
            'vet' => [
                'slug' => 'vet',
                'label' => 'VET',
                'title' => 'Produk untuk VET (Klinik Hewan)',
                'subtitle' => 'Solusi X-Ray Portable, Mobile X-Ray, dan Digital Radiography (DR) khusus untuk Klinik Hewan (Veterinary).',
                'badge' => 'Segmen VET',
            ],
        ];
    }

    public static function isValidSlug(string $slug): bool
    {
        return array_key_exists($slug, static::allMeta());
    }

    public static function defaultConfig(string $slug): array
    {
        $meta = static::allMeta()[$slug] ?? static::allMeta()['rsia'];

        return [
            'slug' => $meta['slug'],
            'label' => $meta['label'],
            'badge' => $meta['badge'],
            'title' => $meta['title'],
            'subtitle' => $meta['subtitle'],
            'installation_title' => 'Dokumentasi Instalasi ' . $meta['label'],
            'installation_subtitle' => 'Dokumentasi pemasangan, uji fungsi, dan penggunaan unit di mitra ' . $meta['label'] . '.',
            'product_ids' => [],
            'installation_ids' => [],
            'installations' => [],
        ];
    }

    public static function getConfig(string $slug): array
    {
        $defaults = static::defaultConfig($slug);

        try {
            $record = static::where('page_key', 'product-segments')
                ->where('section_key', $slug)
                ->first();

            if (!$record || !is_array($record->data)) {
                return $defaults;
            }

            return array_merge($defaults, $record->data);
        } catch (\Throwable $e) {
            return $defaults;
        }
    }

    public static function saveConfig(string $slug, array $config): void
    {
        static::updateOrCreate(
            ['page_key' => 'product-segments', 'section_key' => $slug],
            [
                'title' => $config['title'] ?? $slug,
                'subtitle' => $config['subtitle'] ?? '',
                'data' => $config,
                'is_active' => true,
                'display_order' => array_search($slug, array_keys(static::allMeta()), true) ?: 0,
            ]
        );
    }

    public static function getProducts(string $slug): Collection
    {
        $config = static::getConfig($slug);
        $ids = array_values(array_unique(array_map('intval', $config['product_ids'] ?? [])));

        if (empty($ids)) {
            return new Collection();
        }

        $products = ProductContent::with('category')
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        $ordered = new Collection();
        foreach ($ids as $id) {
            if ($products->has($id)) {
                $ordered->push($products->get($id));
            }
        }

        return $ordered;
    }

    public static function getSelectedInstallations(string $slug): Collection
    {
        $config = static::getConfig($slug);
        $ids = array_values(array_unique(array_map('intval', $config['installation_ids'] ?? [])));

        if (empty($ids)) {
            return new Collection();
        }

        try {
            $items = ProductInstallation::active()
                ->whereIn('id', $ids)
                ->get()
                ->keyBy('id');

            $ordered = new Collection();
            foreach ($ids as $id) {
                if ($items->has($id)) {
                    $ordered->push($items->get($id));
                }
            }

            return $ordered;
        } catch (\Throwable $e) {
            return new Collection();
        }
    }
}
