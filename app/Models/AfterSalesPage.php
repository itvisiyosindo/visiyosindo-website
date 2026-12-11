<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AfterSalesPage extends Model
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

    public static function defaultConfig(): array
    {
        $gallery = [];
        for ($i = 1; $i <= 9; $i++) {
            $num = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            $gallery[] = [
                'image' => "/assets/images/after-sales/ass-{$num}.jpg",
                'caption' => "Dokumentasi Instalasi & Service #{$i}",
            ];
        }

        return [
            'hero_title' => 'Service',
            'hero_subtitle' => 'Layanan purna jual profesional untuk menjamin keandalan, keamanan, dan keberlangsungan operasional alat kesehatan Anda.',
            'services' => [
                [
                    'title' => 'Garansi Resmi',
                    'description' => 'Alat masih dalam masa garansi dan mengalami kendala. Siapkan nomor seri (SN) untuk kami cek status garansinya.',
                ],
                [
                    'title' => 'Guide Maintenance',
                    'description' => 'Panduan perawatan alat secara mandiri, dibantu tim kami lewat WhatsApp, video call, atau buku panduan.',
                ],
                [
                    'title' => 'Visit Maintenance',
                    'description' => 'Teknisi kami datang langsung ke lokasi Anda untuk pengecekan dan perawatan alat.',
                ],
                [
                    'title' => 'Preventive Maintenance',
                    'description' => 'Perawatan berkala terjadwal untuk mencegah kerusakan dan menjaga performa alat tetap optimal.',
                ],
                [
                    'title' => 'Service Perbaikan',
                    'description' => 'Alat rusak, error, atau tidak berfungsi normal. Teknisi akan mendiagnosa dan memperbaikinya.',
                ],
                [
                    'title' => 'Suku Cadang & Aksesori',
                    'description' => 'Pemesanan suku cadang, aksesori, atau consumable untuk alat Anda. Ketersediaan sparepart terjamin hingga 10 tahun, sehingga alat Anda tetap bisa digunakan dan dirawat dalam jangka panjang.',
                ],
            ],
            'contact_email' => 'admin@visiyosindo.com',
            'contact_whatsapp' => '+62 896-3098-5976',
            'contact_phone' => '021-3005-3504',
            'addresses' => [
                [
                    'label' => 'Head Quarter AXA',
                    'detail' => 'AXA Tower, Kuningan City, Jakarta Selatan',
                ],
                [
                    'label' => 'Warehouse Pusat (PKU)',
                    'detail' => 'Jl. Inpres No. 268D, Kec. Marpoyan Damai, Kota Pekanbaru, Riau',
                ],
                [
                    'label' => 'Warehouse Yogya',
                    'detail' => 'Sleman, Daerah Istimewa Yogyakarta',
                ],
            ],
            'gallery' => $gallery,
            'warehouse_gallery' => [],
            'technicians' => [
                [
                    'name' => 'Arifa Sakya',
                    'title' => 'Head Teknisi',
                    'photo' => '',
                ],
                [
                    'name' => 'Teknisi 2',
                    'title' => 'Field Service Engineer',
                    'photo' => '',
                ],
                [
                    'name' => 'Teknisi 3',
                    'title' => 'Field Service Engineer',
                    'photo' => '',
                ],
                [
                    'name' => 'Teknisi 4',
                    'title' => 'Field Service Engineer',
                    'photo' => '',
                ],
            ],
        ];
    }

    public static function defaultTechniciansFromTeams(): array
    {
        try {
            $allActive = Team::active()->ordered()->get();
            $matched = $allActive->filter(function (Team $member) {
                $name = strtolower(trim($member->name ?? ''));
                $pos = strtolower(trim($member->position ?? ''));

                if (str_contains($name, 'syarifah') || str_contains($pos, 'customer service')) {
                    return false;
                }

                if (preg_match('/\barifa\b/', $name) || str_contains($name, 'ricky arindi') || str_contains($name, 'arindi')) {
                    return true;
                }

                foreach (['teknisi', 'technician', 'engineer', 'elektromed', 'electromed', 'after sales'] as $kw) {
                    if (str_contains($pos, $kw)) {
                        return true;
                    }
                }

                return false;
            })->values();

            // Put Head / Arifa first, ensure Ricky Arindi is included in the 4 slots
            $sorted = $matched->sortByDesc(function (Team $member) {
                $name = strtolower(trim($member->name ?? ''));
                $pos = strtolower(trim($member->position ?? ''));
                if (str_contains($pos, 'head') || preg_match('/\barifa\b/', $name)) {
                    return 3;
                }
                if (str_contains($name, 'ricky arindi') || str_contains($name, 'arindi')) {
                    return 2;
                }
                return 1;
            })->take(4)->values();

            if ($sorted->isNotEmpty()) {
                return $sorted->map(fn (Team $m) => [
                    'name' => $m->name,
                    'title' => $m->position,
                    'photo' => $m->image_url ?? '',
                ])->all();
            }
        } catch (\Throwable $e) {
            // Fallback below if DB not ready
        }

        return [
            ['name' => 'Arifa Sakya', 'title' => 'Head Teknisi', 'photo' => ''],
            ['name' => 'Teknisi 2', 'title' => 'Field Service Engineer', 'photo' => ''],
            ['name' => 'Teknisi 3', 'title' => 'Field Service Engineer', 'photo' => ''],
            ['name' => 'Teknisi 4', 'title' => 'Field Service Engineer', 'photo' => ''],
        ];
    }

    public static function getConfig(): array
    {
        $defaults = static::defaultConfig();
        $defaults['technicians'] = static::defaultTechniciansFromTeams();

        try {
            $record = static::where('page_key', 'after-sales')
                ->where('section_key', 'main')
                ->first();

            if (!$record || !is_array($record->data)) {
                return $defaults;
            }

            $merged = array_merge($defaults, $record->data);

            // Rename legacy saved "After Sales Service" wording to "Service"
            if (trim((string) ($merged['hero_title'] ?? '')) === 'After Sales Service') {
                $merged['hero_title'] = 'Service';
            }
            $merged['gallery'] = array_map(function ($g) {
                $g['caption'] = str_replace('After Sales Service', 'Service', (string) ($g['caption'] ?? ''));
                return $g;
            }, $merged['gallery'] ?? []);

            // Auto-migrate previously saved old admin WA number to Head Teknisi WA
            $savedDigits = preg_replace('/\D+/', '', (string) ($merged['contact_whatsapp'] ?? ''));
            if ($savedDigits === '081261457547' || $savedDigits === '6281261457547') {
                $merged['contact_whatsapp'] = $defaults['contact_whatsapp'];
            }

            // If saved technicians are still placeholder names without photos, auto-pull from Our Team
            $savedTechs = $merged['technicians'] ?? [];
            $hasAnyPhoto = collect($savedTechs)->contains(fn ($t) => !empty($t['photo']));
            $isPlaceholder = empty($savedTechs)
                || (!$hasAnyPhoto && collect($savedTechs)->contains(fn ($t) => ($t['name'] ?? '') === 'Teknisi 2'));

            if ($isPlaceholder) {
                $merged['technicians'] = $defaults['technicians'];
            } else {
                // Keep photos pulled from Our Team in sync whenever Team photos are updated
                $teamsByName = Team::active()->get()->keyBy(fn (Team $m) => strtolower(trim($m->name)));
                $merged['technicians'] = array_map(function ($t) use ($teamsByName) {
                    $photo = trim((string) ($t['photo'] ?? ''));
                    $fromTeams = $photo === ''
                        || str_contains($photo, '/storage/teams/')
                        || str_contains($photo, '/assets/images/teams/');

                    if ($fromTeams) {
                        $match = $teamsByName->get(strtolower(trim($t['name'] ?? '')));
                        if ($match && $match->image_url) {
                            $t['photo'] = $match->image_url;
                        }
                    }
                    return $t;
                }, $savedTechs);
            }

            return $merged;
        } catch (\Throwable $e) {
            return $defaults;
        }
    }

    public static function saveConfig(array $config): void
    {
        static::updateOrCreate(
            ['page_key' => 'after-sales', 'section_key' => 'main'],
            [
                'title' => $config['hero_title'] ?? 'Service',
                'subtitle' => $config['hero_subtitle'] ?? '',
                'data' => $config,
                'is_active' => true,
                'display_order' => 1,
            ]
        );
    }

    public static function whatsappNumber(string $raw): string
    {
        $digits = preg_replace('/\D+/', '', $raw);
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }
        return $digits ?: '6289630985976';
    }
}
