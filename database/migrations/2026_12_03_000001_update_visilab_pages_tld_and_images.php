<?php

use App\Models\VisilabPage;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('visilab_pages')) {
            return;
        }

        // Ensure Evaluasi TLD section exists with 2 intro image slots
        VisilabPage::ensureEvaluasiTldExists();

        // Trim Uji Kesesuaian intro_images to 3 (remove Gambar 4)
        if ($ukes = VisilabPage::where('slug', 'uji-kesesuaian')->first()) {
            $images = array_values(array_slice($ukes->intro_images ?? [], 0, 3));
            if (count($images) !== count($ukes->intro_images ?? [])) {
                $ukes->update(['intro_images' => $images]);
            }
        }

        // Trim Uji Kalibrasi intro_images to 2 (remove Gambar 3 & 4)
        if ($kalibrasi = VisilabPage::where('slug', 'uji-kalibrasi')->first()) {
            $images = array_values(array_slice($kalibrasi->intro_images ?? [], 0, 2));
            if (count($images) !== count($kalibrasi->intro_images ?? [])) {
                $kalibrasi->update(['intro_images' => $images]);
            }
        }
    }

    public function down(): void
    {
        // Non-destructive rollback: keep existing edited content intact
    }
};
