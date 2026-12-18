<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactBarcode extends Model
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

    private static ?array $cachedSlots = null;

    public static function slotDefinitions(): array
    {
        return [
            'home_cro' => [
                'key' => 'home_cro',
                'group' => 'Kami Siap Membantu Anda (Home & Contact)',
                'badge' => 'ADMIN CRO',
                'title' => 'Admin CRO',
                'description' => 'Scan barcode atau klik WA untuk terhubung dengan Admin CRO PT Visi Yosindo Medikal.',
                'button_text' => 'Klik WA',
                'whatsapp' => '6281261457547',
                'image' => '',
                'is_active' => true,
            ],
            'office_hq' => [
                'key' => 'office_hq',
                'group' => 'Wilayah Operasional — Headquarter (Jakarta Selatan)',
                'badge' => 'ADMIN CRO',
                'title' => 'Admin CRO',
                'description' => 'Headquarter Jakarta Selatan',
                'button_text' => 'Klik WA',
                'whatsapp' => '6281261457547',
                'image' => '',
                'is_active' => true,
            ],
            'office_pekanbaru' => [
                'key' => 'office_pekanbaru',
                'group' => 'Wilayah Operasional — Head Office Pekanbaru',
                'badge' => 'HEAD OFFICE',
                'title' => 'Head Office Pekanbaru',
                'description' => 'Kantor Operasional Pekanbaru',
                'button_text' => 'Klik WA',
                'whatsapp' => '6281261457547',
                'image' => '',
                'is_active' => true,
            ],
            'office_sgm' => [
                'key' => 'office_sgm',
                'group' => 'Wilayah Operasional — SGM Manufacture Office',
                'badge' => 'ADMIN SGM',
                'title' => 'Admin SGM',
                'description' => 'PT. Sumpah Gajah Mada',
                'button_text' => 'Klik WA',
                'whatsapp' => '',
                'image' => '',
                'is_active' => true,
            ],
            'office_warehouse' => [
                'key' => 'office_warehouse',
                'group' => 'Wilayah Operasional — Warehouse',
                'badge' => 'WAREHOUSE',
                'title' => 'Admin Warehouse',
                'description' => 'Gudang & Logistik Pekanbaru',
                'button_text' => 'Klik WA',
                'whatsapp' => '',
                'image' => '',
                'is_active' => true,
            ],
            'after_sales_teknisi' => [
                'key' => 'after_sales_teknisi',
                'group' => 'Service / After Sales — Hubungi Tim ASS',
                'badge' => 'HEAD TEKNISI',
                'title' => 'Admin Head Teknisi',
                'description' => 'Layanan teknis, instalasi & sparepart',
                'button_text' => 'Klik WA',
                'whatsapp' => '6289630985976',
                'image' => '',
                'is_active' => true,
            ],
            'visilab_admin' => [
                'key' => 'visilab_admin',
                'group' => 'Visilab — Hubungi VISILAB',
                'badge' => 'ADMIN VISILAB',
                'title' => 'Admin VISILAB',
                'description' => 'Pengujian, kalibrasi, TLD & pelatihan',
                'button_text' => 'Klik WA',
                'whatsapp' => '6289507240145',
                'image' => '',
                'is_active' => true,
            ],
        ];
    }

    public static function allSlots(): array
    {
        if (self::$cachedSlots !== null) {
            return self::$cachedSlots;
        }

        $defaults = static::slotDefinitions();

        try {
            $record = static::where('page_key', 'contact-barcodes')
                ->where('section_key', 'slots')
                ->first();

            $saved = ($record && is_array($record->data)) ? $record->data : [];
        } catch (\Throwable $e) {
            $saved = [];
        }

        $merged = [];
        foreach ($defaults as $key => $def) {
            $item = isset($saved[$key]) && is_array($saved[$key]) ? array_merge($def, $saved[$key]) : $def;
            $item['key'] = $key;
            $item['group'] = $def['group'];
            $item['is_active'] = (bool) ($item['is_active'] ?? true);
            $merged[$key] = $item;
        }

        return self::$cachedSlots = $merged;
    }

    public static function getSlot(string $key): ?array
    {
        $slots = static::allSlots();
        return $slots[$key] ?? null;
    }

    public static function matchOfficeSlotKey(?OfficeLocation $office): ?string
    {
        if (!$office) {
            return null;
        }

        $haystack = strtolower(trim(($office->name ?? '') . ' ' . ($office->address ?? '') . ' ' . ($office->city ?? '') . ' ' . ($office->province ?? '')));

        if (str_contains($haystack, 'warehouse') || str_contains($haystack, 'gudang')) {
            return 'office_warehouse';
        }
        if (str_contains($haystack, 'sgm') || str_contains($haystack, 'gajah mada') || str_contains($haystack, 'sleman') || str_contains($haystack, 'yogyakarta') || str_contains($haystack, 'manufacture')) {
            return 'office_sgm';
        }
        if (str_contains($haystack, 'headquarter') || str_contains($haystack, 'jakarta') || str_contains($haystack, 'axa')) {
            return 'office_hq';
        }
        if (str_contains($haystack, 'pekanbaru') || str_contains($haystack, 'head office') || str_contains($haystack, 'inpres')) {
            return 'office_pekanbaru';
        }

        return null;
    }

    public static function normalizeWhatsappUrl(?string $value): ?string
    {
        $raw = trim((string) $value);
        if ($raw === '') {
            return null;
        }
        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $raw;
        }

        $digits = preg_replace('/[^0-9]/', '', $raw);
        if ($digits === '') {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        return 'https://wa.me/' . $digits;
    }

    public static function saveSlots(array $slots): void
    {
        static::updateOrCreate(
            ['page_key' => 'contact-barcodes', 'section_key' => 'slots'],
            [
                'title' => 'Barcode Kontak',
                'subtitle' => 'Pengaturan QR / Barcode Kontak',
                'data' => $slots,
                'is_active' => true,
                'display_order' => 0,
            ]
        );

        self::$cachedSlots = null;
    }
}
