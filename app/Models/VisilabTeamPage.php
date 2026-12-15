<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisilabTeamPage extends Model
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
        return [
            'hero_title' => 'Team Visilab',
            'hero_subtitle' => 'Laboratorium Pengujian, Kalibrasi, Proteksi Radiasi, dan Pelatihan Resmi PT Visi Yosindo Medikal yang didukung oleh tenaga ahli bersertifikasi.',
            'logo' => '',
            'team_members' => [],
            'certificates' => [],
            'locations' => [
                [
                    'label' => 'VISILAB Pekanbaru (Laboratorium & Training Center)',
                    'address' => 'Jl. Inpres No. 268D, Kec. Marpoyan Damai, Kota Pekanbaru, Riau',
                    'maps_url' => '',
                ],
            ],
            'contact_email' => 'visilab@visiyosindo.com',
            'contact_whatsapp' => '+62 895-0724-0145',
            'contact_phone' => '021-3005-3504',
            'operational_hours' => 'Senin - Jumat, 08.00 - 17.00 WIB',
            'speaker_gallery' => [],
            'office_gallery' => [],
        ];
    }

    public static function getConfig(): array
    {
        $defaults = static::defaultConfig();

        try {
            $record = static::where('page_key', 'visilab-team')
                ->where('section_key', 'main')
                ->first();

            if (! $record || ! is_array($record->data)) {
                return $defaults;
            }

            $merged = array_merge($defaults, $record->data);

            // Keep photos pulled from Our Team in sync whenever Team photos are updated
            if (! empty($merged['team_members'])) {
                $teamsByName = Team::active()->get()->keyBy(fn (Team $m) => strtolower(trim($m->name)));
                $merged['team_members'] = array_map(function ($t) use ($teamsByName) {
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
                }, $merged['team_members']);
            }

            return $merged;
        } catch (\Throwable $e) {
            return $defaults;
        }
    }

    public static function saveConfig(array $config): void
    {
        static::updateOrCreate(
            ['page_key' => 'visilab-team', 'section_key' => 'main'],
            [
                'title' => $config['hero_title'] ?? 'Team Visilab',
                'subtitle' => $config['hero_subtitle'] ?? '',
                'data' => $config,
                'is_active' => true,
                'display_order' => 1,
            ]
        );
    }

    /**
     * Integrated Visilab service menus linked directly to their live routes.
     */
    public static function integratedServices(): array
    {
        $catalog = [
            [
                'slug' => 'uji-kesesuaian',
                'route' => 'visilab.uji-kesesuaian',
                'category' => 'Layanan Pengujian',
                'default_title' => 'Quality Assurance X-Ray',
                'default_desc' => 'Layanan Quality Assurance X-Ray untuk radiologi diagnostik dan intervensional sesuai standar BAPETEN.',
                'accent' => '#10b981',
            ],
            [
                'slug' => 'uji-paparan',
                'route' => 'visilab.uji-paparan',
                'category' => 'Layanan Pengujian',
                'default_title' => 'Uji Paparan Radiasi',
                'default_desc' => 'Pengukuran laju paparan radiasi ruangan dan kebocoran tabung untuk menjamin keselamatan radiasi.',
                'accent' => '#f97316',
            ],
            [
                'slug' => 'uji-kalibrasi',
                'route' => 'visilab.uji-kalibrasi',
                'category' => 'Layanan Kalibrasi',
                'default_title' => 'Uji Kalibrasi',
                'default_desc' => 'Kalibrasi peralatan kesehatan dan alat ukur radiasi secara akurat dan tertelusur.',
                'accent' => '#2563eb',
            ],
            [
                'slug' => 'evaluasi-tld',
                'route' => 'visilab.evaluasi-tld',
                'category' => 'Proteksi Radiasi',
                'default_title' => 'Evaluasi TLD',
                'default_desc' => 'Layanan pemantauan dosis radiasi perorangan menggunakan Thermoluminescent Dosimeter (TLD).',
                'accent' => '#06b6d4',
            ],
            [
                'slug' => 'ppr',
                'route' => 'visilab.ppr',
                'category' => 'Visi Academy',
                'default_title' => 'Pelatihan PPR TK. 2 Medik',
                'default_desc' => 'Pelatihan resmi Petugas Proteksi Radiasi Medik Tingkat II bersama instruktur berpengalaman.',
                'accent' => '#8b5cf6',
            ],
            [
                'slug' => 'penyegaran-ppr',
                'route' => 'visilab.penyegaran-ppr',
                'category' => 'Visi Academy',
                'default_title' => 'Penyegaran PPR TK. 2 Medik',
                'default_desc' => 'Program penyegaran kompetensi dan perpanjangan SIB bagi Petugas Proteksi Radiasi.',
                'accent' => '#6366f1',
            ],
            [
                'slug' => 'webinar-edukasi',
                'route' => 'visilab.webinar-edukasi',
                'category' => 'Visi Academy',
                'default_title' => 'Webinar Edukasi',
                'default_desc' => 'Webinar dan seminar edukatif seputar regulasi, proteksi radiasi, dan teknologi medis terkini.',
                'accent' => '#059669',
            ],
        ];

        try {
            $pagesBySlug = VisilabPage::whereIn('slug', array_column($catalog, 'slug'))
                ->get()
                ->keyBy('slug');
        } catch (\Throwable $e) {
            $pagesBySlug = collect();
        }

        $items = [];
        foreach ($catalog as $entry) {
            $page = $pagesBySlug->get($entry['slug']);
            if ($page && ! $page->is_active) {
                continue;
            }
            $items[] = [
                'slug' => $entry['slug'],
                'route' => $entry['route'],
                'category' => $entry['category'],
                'title' => trim((string) ($page->title ?? '')) ?: $entry['default_title'],
                'description' => trim((string) ($page->hero_subtitle ?? $page->subtitle ?? '')) ?: $entry['default_desc'],
                'accent' => $entry['accent'],
            ];
        }

        return $items;
    }

    public static function whatsappNumber(string $raw): string
    {
        $digits = preg_replace('/\D+/', '', $raw);
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return $digits ?: '6289507240145';
    }
}
