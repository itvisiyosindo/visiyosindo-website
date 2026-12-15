<?php

use App\Models\VisilabPage;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        if ($page = VisilabPage::where('slug', 'uji-kesesuaian')->first()) {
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
    }

    public function down(): void
    {
        if ($page = VisilabPage::where('slug', 'uji-kesesuaian')->first()) {
            $replace = fn (?string $val) => $val ? str_ireplace('Quality Assurance X-Ray', 'Uji Kesesuaian', $val) : $val;

            $page->update([
                'name' => 'Uji Kesesuaian',
                'hero_title' => $replace($page->hero_title) ?: 'Uji Kesesuaian',
                'intro_title' => $replace($page->intro_title),
                'services_title' => $replace($page->services_title),
                'process_title' => $replace($page->process_title),
                'cta_title' => $replace($page->cta_title),
            ]);
        }
    }
};
