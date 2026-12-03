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
            'uji-kesesuaian' => 'Uji Kesesuaian',
            'evaluasi-tld' => 'Evaluasi TLD',
            'ppr' => 'Pelatihan Petugas Radiasi (PPR)',
        ];
    }

    /**
     * Number of intro image slots per Visilab page slug
     */
    public static function introImageLimit(string $slug): int
    {
        return match ($slug) {
            'ppr' => 0,
            'uji-kalibrasi', 'evaluasi-tld' => 2,
            'uji-kesesuaian' => 3,
            default => 4,
        };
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
     * Ensure Evaluasi TLD record exists in database
     */
    public static function ensureEvaluasiTldExists(): self
    {
        return static::firstOrCreate(
            ['slug' => 'evaluasi-tld'],
            static::defaultEvaluasiTldData()
        );
    }
}

