<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisilabPage extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'hero_title',
        'hero_description',
        'intro_title',
        'intro_description',
        'intro_images',
        'services_title',
        'services_content',
        'process_title',
        'process_steps',
        'cta_title',
        'cta_description',
        'additional_data',
        'is_active',
    ];

    protected $casts = [
        'intro_images' => 'array',
        'services_content' => 'array',
        'process_steps' => 'array',
        'additional_data' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get page by slug
     */
    public static function getBySlug(string $slug): ?self
    {
        return static::where('slug', $slug)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Get all active pages
     */
    public static function getActivePages()
    {
        return static::where('is_active', true)
            ->orderBy('slug')
            ->get();
    }

    /**
     * Available page slugs
     */
    public static function availablePages(): array
    {
        return [
            'uji-kalibrasi' => 'Uji Kalibrasi',
            'uji-paparan' => 'Uji Paparan',
            'uji-kesesuaian' => 'Quality Assurance X-Ray',
            'evaluasi-tld' => 'Evaluasi TLD',
            'membership-visilab' => 'Membership Visilab',
            'ppr' => 'PPR TK. 2 Medik (Visi Academy)',
            'penyegaran-ppr' => 'Penyegaran TK. 2 Medik (Visi Academy)',
            'webinar-edukasi' => 'Webinar Edukasi (Visi Academy)',
            'lab-xray' => 'Lab X-Ray (Visi Academy)',
        ];
    }

    /**
     * Check whether slug belongs to Visi Academy training/webinar pages (uses flyer/gallery instead of intro_images)
     */
    public static function isAcademyPage(string $slug): bool
    {
        return in_array($slug, ['ppr', 'penyegaran-ppr', 'webinar-edukasi', 'membership-visilab', 'lab-xray'], true);
    }

    /**
     * Number of intro image slots per Visilab page slug
     */
    public static function introImageLimit(string $slug): int
    {
        return match ($slug) {
            'ppr', 'penyegaran-ppr', 'webinar-edukasi', 'membership-visilab', 'lab-xray' => 0,
            'uji-kalibrasi', 'evaluasi-tld' => 2,
            'uji-kesesuaian' => 4,
            default => 4,
        };
    }

    /**
     * Ensure Uji Kesesuaian record is renamed to Quality Assurance X-Ray even before migrate runs
     */
    public static function ensureQualityAssuranceRename(): void
    {
        try {
            $page = static::where('slug', 'uji-kesesuaian')->first();
            if ($page && stripos((string) $page->name, 'Uji Kesesuaian') !== false) {
                $replace = fn (?string $val) => $val ? str_ireplace('Uji Kesesuaian', 'Quality Assurance X-Ray', $val) : $val;
                $page->update([
                    'name' => 'Quality Assurance X-Ray',
                    'hero_title' => $replace($page->hero_title) ?: 'Quality Assurance X-Ray',
                    'intro_title' => $replace($page->intro_title),
                    'services_title' => $replace($page->services_title),
                    'process_title' => $replace($page->process_title),
                    'cta_title' => $replace($page->cta_title),
                ]);
            }
        } catch (\Throwable $e) {
            // Silently continue
        }
    }

    /**
     * Default seed data for Evaluasi TLD page
     */
    public static function defaultEvaluasiTldData(): array
    {
        return [
            'slug' => 'evaluasi-tld',
            'name' => 'Evaluasi TLD',
            'hero_title' => 'Evaluasi TLD',
            'hero_description' => 'Layanan pemantauan dan evaluasi dosis radiasi perorangan menggunakan Thermoluminescent Dosimeter (TLD) sesuai standar keselamatan radiasi BAPETEN.',
            'intro_title' => 'Apa itu Evaluasi TLD?',
            'intro_description' => 'Evaluasi TLD (Thermoluminescent Dosimeter) adalah layanan pembacaan dan pemantauan dosis radiasi yang diterima oleh pekerja radiasi secara berkala. Layanan ini membantu fasilitas kesehatan memastikan paparan radiasi pekerja tetap berada di bawah Nilai Batas Dosis (NBD) sesuai regulasi BAPETEN.',
            'intro_images' => [
                ['url' => 'https://images.unsplash.com/photo-1581594549595-35f6edc7b762?q=80&w=400&h=500&fit=crop', 'label' => 'Pembacaan TLD', 'badge' => 'Akurat'],
                ['url' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?q=80&w=400&h=500&fit=crop', 'label' => 'Laporan Dosis', 'badge' => 'Terstandar'],
            ],
            'services_title' => 'Layanan Evaluasi TLD Kami',
            'services_content' => [
                [
                    'title' => 'TLD Whole Body',
                    'description' => 'Pemantauan dosis radiasi seluruh tubuh bagi pekerja radiasi di fasilitas medis maupun industri.',
                    'icon' => 'shield',
                    'features' => ['Pemantauan dosis berkala', 'Evaluasi dosis efektif Hp(10)', 'Pelaporan hasil terstandar'],
                    'color' => 'blue',
                ],
                [
                    'title' => 'TLD Ekstremitas / Ring',
                    'description' => 'Pemantauan dosis radiasi khusus pada bagian jari dan tangan untuk prosedur intervensional.',
                    'icon' => 'monitor',
                    'features' => ['Dosimeter cincin (ring)', 'Evaluasi dosis kulit Hp(0,07)', 'Nyaman digunakan saat tindakan'],
                    'color' => 'cyan',
                ],
                [
                    'title' => 'Evaluasi & Pelaporan Dosis',
                    'description' => 'Pembacaan TLD secara presisi disertai sertifikat hasil evaluasi dosis perorangan.',
                    'icon' => 'zap',
                    'features' => ['Pembacaan cepat dan akurat', 'Rekam dosis historis pekerja', 'Sesuai persyaratan BAPETEN'],
                    'color' => 'indigo',
                ],
            ],
            'process_title' => 'Alur Layanan Evaluasi TLD',
            'process_steps' => [
                [
                    'id' => 1,
                    'title' => 'Registrasi & Distribusi',
                    'description' => 'Pendaftaran pekerja radiasi dan pengiriman badge TLD',
                    'detail' => 'Tim kami mendata pekerja radiasi di instansi Anda dan mengirimkan badge TLD yang telah disiapkan sesuai periode pemantauan.',
                    'color' => 'blue',
                ],
                [
                    'id' => 2,
                    'title' => 'Pemakaian Periode Pantau',
                    'description' => 'Penggunaan TLD oleh pekerja selama periode berjalan',
                    'detail' => 'Pekerja radiasi menggunakan badge TLD selama bekerja sesuai prosedur proteksi radiasi yang berlaku.',
                    'color' => 'cyan',
                ],
                [
                    'id' => 3,
                    'title' => 'Pengiriman & Pembacaan',
                    'description' => 'Pengembalian badge TLD ke laboratorium untuk evaluasi',
                    'detail' => 'Badge TLD yang telah selesai masa pakai dikirim kembali ke VISILAB untuk dibaca dan dievaluasi dosis radiasinya.',
                    'color' => 'indigo',
                ],
                [
                    'id' => 4,
                    'title' => 'Penerbitan Laporan',
                    'description' => 'Pengiriman hasil evaluasi dosis perorangan',
                    'detail' => 'Instansi menerima laporan hasil evaluasi dosis radiasi resmi sebagai dokumentasi keselamatan radiasi.',
                    'color' => 'purple',
                ],
            ],
            'cta_title' => 'Butuh Layanan Evaluasi TLD?',
            'cta_description' => 'Pastikan keselamatan pekerja radiasi di fasilitas Anda. Hubungi tim VISILAB untuk pendaftaran dan jadwal evaluasi TLD.',
            'is_active' => true,
        ];
    }

    /**
     * Ensure Evaluasi TLD and Visi Academy sub-pages exist in database
     */
    public static function ensureEvaluasiTldExists(): self
    {
        return static::firstOrCreate(
            ['slug' => 'evaluasi-tld'],
            static::defaultEvaluasiTldData()
        );
    }

    public static function ensureVisiAcademyPagesExist(): void
    {
        static::firstOrCreate(
            ['slug' => 'penyegaran-ppr'],
            [
                'name' => 'Penyegaran TK. 2 Medik',
                'hero_title' => 'Penyegaran Petugas Proteksi Radiasi TK. 2 Medik',
                'hero_description' => 'Program penyegaran kompetensi Petugas Proteksi Radiasi (PPR) TK. 2 Medik untuk perpanjangan SIB sesuai regulasi BAPETEN.',
                'intro_title' => 'Apa itu Penyegaran PPR TK. 2 Medik?',
                'intro_description' => 'Program Penyegaran PPR TK. 2 Medik ditujukan bagi pemegang SIB PPR yang akan memperpanjang masa berlaku izin bekerja sesuai ketentuan BAPETEN, diselenggarakan di Jakarta dan Pekanbaru.',
                'intro_images' => [],
                'services_title' => 'Informasi Lengkap',
                'services_content' => [],
                'process_title' => 'Alur Penyegaran PPR',
                'process_steps' => [],
                'cta_title' => 'Tertarik Mengikuti Penyegaran PPR?',
                'cta_description' => 'Hubungi tim Visi Academy untuk informasi jadwal terbaru di Jakarta dan Pekanbaru.',
                'additional_data' => [
                    'flyer_image' => '',
                    'flyer_image_pku' => '',
                    'duration' => '2-3 Hari',
                    'schedule' => 'Coming Soon (Jakarta & Pekanbaru)',
                    'max_participants' => 30,
                    'facilities' => [
                        'Modul & Materi Penyegaran Terbaru',
                        'Coffee Break & Makan Siang',
                        'Sertifikat Resmi BAPETEN',
                        'Training Kit',
                    ],
                    'requirements' => [
                        'Fotokopi KTP',
                        'Salinan SIB PPR TK. 2 Medik',
                        'Pas Foto 3x4 (2 lembar)',
                        'Surat Tugas dari Instansi',
                    ],
                    'target_participants' => [
                        'Pemegang SIB PPR TK. 2 Medik',
                        'Radiografer',
                        'Fisikawan Medis',
                        'Dokter Radiologi',
                    ],
                    'gallery_images' => [],
                ],
                'is_active' => true,
            ]
        );

        static::firstOrCreate(
            ['slug' => 'webinar-edukasi'],
            [
                'name' => 'Webinar Edukasi',
                'hero_title' => 'Webinar Edukasi Visi Academy',
                'hero_description' => 'Rangkaian agenda webinar edukasi radiologi, regulasi BAPETEN, dan keselamatan radiasi bersama narasumber ahli.',
                'intro_title' => 'Agenda Webinar yang Sudah Berjalan',
                'intro_description' => 'Dokumentasi dan informasi rangkaian webinar edukasi yang telah diselenggarakan oleh Visi Academy bersama praktisi dan regulator di bidang radiologi.',
                'intro_images' => [],
                'services_title' => 'Agenda Webinar',
                'services_content' => [],
                'process_title' => 'Dokumentasi Webinar',
                'process_steps' => [],
                'cta_title' => 'Ingin Ikut Webinar Berikutnya?',
                'cta_description' => 'Hubungi Admin Visi Academy untuk mendapatkan informasi jadwal webinar SKP terbaru.',
                'additional_data' => [
                    'gallery_images' => [
                        [
                            'image' => '/assets/images/flyers/webinar-portable-xray.jpg',
                            'caption' => 'Webinar Visi Academy: Pemahaman Regulasi Penggunaan Portable X-Ray bersama BAPETEN',
                        ],
                    ],
                ],
                'is_active' => true,
            ]
        );
        static::firstOrCreate(
            ['slug' => 'membership-visilab'],
            [
                'name' => 'Membership Visilab',
                'hero_title' => 'Membership Visilab',
                'hero_description' => 'Bayar sekali untuk 1 tahun penuh dan nikmati berbagai keuntungan eksklusif pelatihan, webinar SKP, dan layanan VISILAB.',
                'intro_title' => 'Keuntungan Membership Visilab',
                'intro_description' => 'Program keanggotaan resmi VISILAB & Visi Academy dengan diskon pelatihan PPR, webinar SKP, training center, dan referral reward.',
                'intro_images' => [],
                'services_title' => 'Benefit Member',
                'services_content' => [],
                'process_title' => 'Cara Bergabung',
                'process_steps' => [],
                'cta_title' => 'Siap Bergabung Membership Visilab?',
                'cta_description' => 'Daftar sekarang melalui formulir resmi atau hubungi Admin VISILAB untuk informasi lebih lanjut.',
                'additional_data' => [
                    'flyer_image' => '/assets/images/flyers/membership-visilab-academy.jpg',
                    'registration_url' => 'https://forms.gle/kNpBp9LCQF5yLDWz7',
                    'facilities' => [
                        'Hanya Rp100.000/tahun',
                        'Diskon Webinar SKP 10%',
                        'Diskon Pelatihan PPR 10%',
                        'Diskon Training Center 20%',
                        'Referral Reward Hingga 10%',
                    ],
                ],
                'is_active' => true,
            ]
        );
        static::firstOrCreate(
            ['slug' => 'lab-xray'],
            [
                'name' => 'Lab X-Ray',
                'hero_title' => 'Lab X-Ray',
                'hero_description' => 'Lab X-Ray sebagai ruang pemeriksaan pencitraan medis/diagnostik berbasis sinar-X yang mengutamakan akurasi hasil, kenyamanan pasien/pengguna, serta kepatuhan terhadap standar keselamatan radiasi dan regulasi berlaku.',
                'intro_title' => 'Keunggulan Lab X-Ray',
                'intro_description' => 'Lab X-Ray sebagai ruang pemeriksaan pencitraan medis/diagnostik berbasis sinar-X yang mengutamakan akurasi hasil, kenyamanan pasien/pengguna, serta kepatuhan terhadap standar keselamatan radiasi dan regulasi berlaku.',
                'intro_images' => [],
                'services_title' => 'Alat Lab X-Ray',
                'services_content' => [],
                'process_title' => 'Dokumentasi Lab X-Ray',
                'process_steps' => [],
                'cta_title' => 'Ingin Mengunjungi atau Menggunakan Fasilitas Lab X-Ray?',
                'cta_description' => 'Hubungi tim Visi Academy & VISILAB untuk informasi jadwal pelatihan, praktik, dan layanan Lab X-Ray.',
                'additional_data' => [
                    'advantages' => [
                        'Akurasi citra diagnostik yang konsisten.',
                        'Penerapan standar proteksi radiasi dan prosedur operasional yang terukur.',
                        'Dukungan teknis, kalibrasi, serta ketersediaan suku cadang/layanan purnajual.',
                    ],
                    'equipment_images' => [],
                    'gallery_images' => [],
                ],
                'is_active' => true,
            ]
        );
    }
}

