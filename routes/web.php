<?php

use App\Http\Controllers\Admin\GalleryCategoryController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Dashboard\AccountController;
use App\Http\Controllers\Dashboard\AnalyticsController;
use App\Http\Controllers\Dashboard\ApplicantController;
use App\Http\Controllers\Dashboard\CareerController;
use App\Http\Controllers\Dashboard\TopbarController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Admin\CertificateCategoryController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Dashboard\CompanyInfoController;
use App\Http\Controllers\Dashboard\ContactSubmissionController;
use App\Http\Controllers\Dashboard\DirectorMessageController;
use App\Http\Controllers\Dashboard\HeroSlideController;
use App\Http\Controllers\Dashboard\HomeIntroductionController;
use App\Http\Controllers\Dashboard\VisionMissionController;
use App\Http\Controllers\Dashboard\MapMarkerController;
use App\Http\Controllers\Dashboard\TestimonialController;
use App\Http\Controllers\Dashboard\VisilabPageController;
use App\Http\Controllers\Dashboard\NewsPostController;
use App\Http\Controllers\Dashboard\OfficeLocationController;
use App\Http\Controllers\Dashboard\PartnerController;
use App\Http\Controllers\Dashboard\ClientController;
use App\Http\Controllers\Dashboard\ProductCategoryController;
use App\Http\Controllers\Dashboard\ProductContentController;
use App\Http\Controllers\Dashboard\ProductInstallationController;
use App\Http\Controllers\Dashboard\PromoBannerController;
use App\Http\Controllers\Dashboard\TeamController;
use App\Http\Controllers\Dashboard\RoleController;
use App\Http\Controllers\Dashboard\PermissionController;
use App\Http\Controllers\Dashboard\UserRoleController;
use App\Http\Controllers\Dashboard\UserManagementController;
use App\Http\Controllers\Student\StudentAuthController;
use App\Http\Controllers\Student\StudentPortalController;
use App\Http\Controllers\PublicCertificateController;
use App\Http\Controllers\Admin\TrainingAttendanceController;
use App\Http\Controllers\Admin\TrainingManagementController;
use App\Http\Controllers\Frontend\CareerController as FrontendCareerController;
use App\Http\Controllers\Frontend\NewsController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\Frontend\TeamController as FrontendTeamController;
use App\Http\Controllers\Frontend\VisilabController;
use App\Http\Controllers\OgImageController;
use App\Http\Controllers\SitemapController;
use App\Models\Gallery;
use App\Models\HeroSlide;
use App\Models\HomeIntroduction;
use App\Models\NewsPost;
use App\Models\OfficeLocation;
use App\Models\PromoBanner;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| SEO Routes (with rate limiting for security)
|--------------------------------------------------------------------------
*/

Route::middleware(['throttle:60,1'])->group(function () {
    // OG Image generation - rate limited to prevent abuse
    Route::get('/og-image', [OgImageController::class, 'generate'])->name('og-image');
    Route::get('/og-image.svg', [OgImageController::class, 'generateSvg'])->name('og-image.svg');
});

// Sitemap doesn't need rate limiting as it's cached
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Digital Radiography clinical sample images route
Route::get('/assets/images/radiography-samples/{filename}', function (string $filename) {
    $filename = basename($filename);
    $paths = [
        base_path('public/assets/images/radiography-samples/' . $filename),
        public_path('assets/images/radiography-samples/' . $filename),
        storage_path('app/public/radiography-samples/' . $filename),
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            return response()->file($path, [
                'Content-Type' => 'image/png',
                'Cache-Control' => 'public, max-age=31536000',
            ]);
        }
    }

    abort(404);
});

// Promo & Visilab Flyer images route (guarantees flyers always load 200 OK)
Route::get('/assets/images/flyers/{filename}', function (string $filename) {
    $filename = basename($filename);
    $paths = [
        base_path('public/assets/images/flyers/' . $filename),
        public_path('assets/images/flyers/' . $filename),
        storage_path('app/public/flyers/' . $filename),
        base_path('public/images/flyers/' . $filename),
        public_path('images/flyers/' . $filename),
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            return response()->file($path, [
                'Content-Type' => str_ends_with(strtolower($filename), '.png') ? 'image/png' : 'image/jpeg',
                'Cache-Control' => 'public, max-age=31536000',
            ]);
        }
    }

    abort(404);
});

// SGM Products gallery images route (guarantees SGM product photos load 200 OK on cPanel)
Route::get('/assets/images/sgm-products/{filename}', function (string $filename) {
    $filename = basename($filename);
    $paths = [
        base_path('public/assets/images/sgm-products/' . $filename),
        public_path('assets/images/sgm-products/' . $filename),
        storage_path('app/public/sgm-products/' . $filename),
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            return response()->file($path, [
                'Content-Type' => str_ends_with(strtolower($filename), '.png') ? 'image/png' : (str_ends_with(strtolower($filename), '.webp') ? 'image/webp' : 'image/jpeg'),
                'Cache-Control' => 'public, max-age=31536000',
            ]);
        }
    }

    abort(404);
});

// After Sales Service gallery images route (guarantees ASS photos load 200 OK on cPanel)
Route::get('/assets/images/after-sales/{filename}', function (string $filename) {
    $filename = basename($filename);
    $paths = [
        base_path('public/assets/images/after-sales/' . $filename),
        public_path('assets/images/after-sales/' . $filename),
        storage_path('app/public/after-sales/gallery/' . $filename),
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            return response()->file($path, [
                'Content-Type' => str_ends_with(strtolower($filename), '.png') ? 'image/png' : (str_ends_with(strtolower($filename), '.webp') ? 'image/webp' : 'image/jpeg'),
                'Cache-Control' => 'public, max-age=31536000',
            ]);
        }
    }

    abort(404);
});

// SGM Office gallery images route (guarantees SGM photos load 200 OK on cPanel)
Route::get('/assets/images/sgm/{filename}', function (string $filename) {
    $filename = basename($filename);
    $paths = [
        base_path('public/assets/images/sgm/' . $filename),
        public_path('assets/images/sgm/' . $filename),
        storage_path('app/public/sgm/' . $filename),
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            return response()->file($path, [
                'Content-Type' => str_ends_with(strtolower($filename), '.png') ? 'image/png' : (str_ends_with(strtolower($filename), '.webp') ? 'image/webp' : 'image/jpeg'),
                'Cache-Control' => 'public, max-age=31536000',
            ]);
        }
    }

    abort(404);
});

// Team official images route (guarantees team photos load 200 OK on cPanel)
Route::get('/assets/images/teams/{filename}', function (string $filename) {
    $filename = basename($filename);
    $paths = [
        base_path('public/assets/images/teams/' . $filename),
        public_path('assets/images/teams/' . $filename),
        storage_path('app/public/teams/' . $filename),
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            return response()->file($path, [
                'Content-Type' => str_ends_with(strtolower($filename), '.png') ? 'image/png' : 'image/jpeg',
                'Cache-Control' => 'public, max-age=31536000',
            ]);
        }
    }

    abort(404);
});

// Member Card official images route (guarantees front/back load 200 OK on cPanel)
Route::get('/assets/images/member-card/{filename}', function (string $filename) {
    $filename = basename($filename);
    $paths = [
        base_path('public/assets/images/member-card/' . $filename),
        public_path('assets/images/member-card/' . $filename),
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            return response()->file($path, [
                'Content-Type' => str_ends_with(strtolower($filename), '.png') ? 'image/png' : 'image/jpeg',
                'Cache-Control' => 'public, max-age=31536000',
            ]);
        }
    }

    abort(404);
});

// Static assets fallback for cPanel (serves git-tracked public/assets when public_html is separate)
Route::get('/assets/{folder}/{filename}', function (string $folder, string $filename) {
    $allowed = ['logo', 'images/hero-banners', 'images/sgm-products'];
    $filename = basename($filename);
    if (!in_array($folder, $allowed, true) || $filename === '') {
        abort(404);
    }

    $paths = [
        base_path("public/assets/{$folder}/{$filename}"),
        public_path("assets/{$folder}/{$filename}"),
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $mime = match ($ext) {
                'png' => 'image/png',
                'webp' => 'image/webp',
                'svg' => 'image/svg+xml',
                default => 'image/jpeg',
            };
            return response()->file($path, [
                'Content-Type' => $mime,
                'Cache-Control' => 'public, max-age=31536000',
            ]);
        }
    }

    abort(404);
})->where('folder', 'logo|images/hero-banners|images/sgm-products');

// Fallback bridge for standalone cctv-node when public_html/cctv-node/index.php is not yet copied out of core/
Route::match(['GET', 'OPTIONS'], '/cctv-node/index.php', function () {
    require base_path('cctv-node/index.php');
    exit;
})->withoutMiddleware([
    \Illuminate\Cookie\Middleware\EncryptCookies::class,
    \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
    \Illuminate\Session\Middleware\StartSession::class,
    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
    \App\Http\Middleware\TrackPageView::class,
    \App\Http\Middleware\SetLocale::class,
]);

Route::get('/storage/flyers/{filename}', function (string $filename) {
    $filename = basename($filename);
    $paths = [
        storage_path('app/public/flyers/' . $filename),
        base_path('public/assets/images/flyers/' . $filename),
        public_path('assets/images/flyers/' . $filename),
        base_path('public/images/flyers/' . $filename),
        public_path('images/flyers/' . $filename),
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            return response()->file($path, [
                'Content-Type' => str_ends_with(strtolower($filename), '.png') ? 'image/png' : 'image/jpeg',
                'Cache-Control' => 'public, max-age=31536000',
            ]);
        }
    }

    return redirect()->to(url('/assets/images/flyers/' . $filename));
});

Route::get('/images/flyers/{filename}', function (string $filename) {
    return redirect()->to(url('/assets/images/flyers/' . basename($filename)));
});

// Year-End Special Deals images route (guarantees deal posters always load 200 OK)
Route::get('/assets/images/deals/{filename}', function (string $filename) {
    $filename = basename($filename);
    $paths = [
        base_path('public/assets/images/deals/' . $filename),
        public_path('assets/images/deals/' . $filename),
        storage_path('app/public/deals/' . $filename),
        base_path('public/images/deals/' . $filename),
        public_path('images/deals/' . $filename),
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            return response()->file($path, [
                'Content-Type' => str_ends_with(strtolower($filename), '.png') ? 'image/png' : 'image/jpeg',
                'Cache-Control' => 'public, max-age=31536000',
            ]);
        }
    }

    abort(404);
});

Route::get('/storage/deals/{filename}', function (string $filename) {
    $filename = basename($filename);
    $paths = [
        storage_path('app/public/deals/' . $filename),
        base_path('public/assets/images/deals/' . $filename),
        public_path('assets/images/deals/' . $filename),
        base_path('public/images/deals/' . $filename),
        public_path('images/deals/' . $filename),
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            return response()->file($path, [
                'Content-Type' => str_ends_with(strtolower($filename), '.png') ? 'image/png' : 'image/jpeg',
                'Cache-Control' => 'public, max-age=31536000',
            ]);
        }
    }

    return redirect()->to(url('/assets/images/deals/' . $filename));
});

Route::get('/images/deals/{filename}', function (string $filename) {
    return redirect()->to(url('/assets/images/deals/' . basename($filename)));
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    // Forgot & Reset Password
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email')->middleware('throttle:5,1');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');

    // Member Registration
    Route::get('/member/daftar', [StudentAuthController::class, 'showRegisterForm'])->name('student.register');
    Route::post('/member/daftar', [StudentAuthController::class, 'register'])->name('student.register.submit')->middleware('throttle:10,1');
    Route::redirect('/pelajar/daftar', '/member/daftar', 301);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Member Portal & Visi Academy Program Routes
|--------------------------------------------------------------------------
*/
// Public Program Catalogue (Pelatihan & Webinar) & Detail
Route::get('/pelatihan', [StudentPortalController::class, 'classes'])->name('student.classes');
Route::get('/pelatihan/{slug}', [StudentPortalController::class, 'classDetail'])->name('student.classes.show');
Route::redirect('/program', '/pelatihan');

// Public Certificate Verification
Route::get('/verify-certificate/{code}', [PublicCertificateController::class, 'verify'])->name('certificate.verify');
Route::get('/verify-certificate/{code}/file', [PublicCertificateController::class, 'file'])->name('certificate.verify.file');

// Legacy /student/* redirect to /member/*
Route::middleware(['auth'])->get('/student/{any?}', function (?string $any = null) {
    return redirect('/member/' . ltrim((string) ($any ?: 'dashboard'), '/'));
})->where('any', '.*');

// Authenticated Member Portal
Route::middleware(['auth'])->prefix('member')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/checkout/{id}', [StudentPortalController::class, 'checkout'])->name('checkout');
    Route::post('/affiliate/validate-code', [StudentPortalController::class, 'validateAffiliateCode'])->name('affiliate.validate')->middleware('throttle:20,1');
    Route::post('/enroll/{id}', [StudentPortalController::class, 'enroll'])->name('enroll');
    Route::post('/enrollments/{id}/payment-proof', [StudentPortalController::class, 'uploadPaymentProof'])->name('enrollment.payment-proof');
    Route::get('/enrollments/{id}/payment-proof', [StudentPortalController::class, 'viewPaymentProof'])->name('enrollment.payment-proof.view');
    Route::get('/classroom/{id}', [StudentPortalController::class, 'classroom'])->name('classroom');
    Route::post('/classroom/{enrollmentId}/attendance/{sessionId}', [StudentPortalController::class, 'checkInAttendance'])->name('classroom.attendance.checkin');
    Route::get('/classroom/{enrollmentId}/materials/{materialId}', [StudentPortalController::class, 'downloadMaterial'])->name('classroom.material');
    Route::post('/profile', [StudentPortalController::class, 'updateProfile'])->name('profile.update');
    Route::post('/password', [StudentPortalController::class, 'updatePassword'])->name('password.update');
    Route::post('/affiliate', [StudentPortalController::class, 'createAffiliateCode'])->name('affiliate.create');
    Route::delete('/affiliate/{id}', [StudentPortalController::class, 'deleteAffiliateCode'])->name('affiliate.delete');
    Route::post('/affiliate/withdraw', [StudentPortalController::class, 'withdrawAffiliate'])->name('affiliate.withdraw')->middleware('throttle:5,1');
    Route::get('/certificate/{id}', [StudentPortalController::class, 'viewCertificate'])->name('certificate.view');
});

/*
|--------------------------------------------------------------------------
| Public Routes (Frontend)
|--------------------------------------------------------------------------
*/
Route::get('/locale/{locale}', function (string $locale) {
    if (in_array($locale, ['id', 'en'], true)) {
        session(['locale' => $locale]);
        cookie()->queue(cookie()->make('locale', $locale, 60 * 24 * 365, '/', null, false, false));

        $gtValue = $locale === 'en' ? '/id/en' : '/id/id';
        cookie()->queue(cookie()->make('googtrans', $gtValue, 60 * 24 * 365, '/', null, false, false));
    }
    return redirect()->back(fallback: route('home'));
})->name('set-locale');

Route::get('/', function () {
    // Get active hero slides and prepare for JavaScript
    $heroSlides = \App\Models\HeroSlide::where('is_active', true)
        ->orderBy('display_order')
        ->get()
        ->map(function($slide) {
            return [
                'image' => Storage::url($slide->image_path),
                'description' => __($slide->description ?? ''),
                'title' => __($slide->title ?? ''),
                'button_text' => __($slide->button_text ?? ''),
                'button_url' => $slide->button_url ?? '#'
            ];
        });
    
    // Fallback to default slide if empty
    if ($heroSlides->isEmpty()) {
        $heroSlides = collect([
            [
                'image' => asset('assets/carousel/slider-default-1.png'),
                'description' => __('Distributor resmi peralatan radiologi dengan teknologi pencitraan presisi tinggi'),
                'title' => __('Solusi Radiologi Terpercaya'),
                'button_text' => '',
                'button_url' => '#'
            ]
        ]);
    }
    
    // Ensure the 4 latest official flyers are active in the database
    try {
        $hasBatch6 = PromoBanner::where('title', 'like', '%Batch 6%')->exists();
        if (! $hasBatch6) {
            PromoBanner::where('is_active', true)->update(['is_active' => false]);
            PromoBanner::create([
                'title' => 'Open Registration PPR Medik TK II - Batch 6',
                'label' => 'Open Registration Batch 6',
                'description' => 'Ikuti pelatihan bersama Visi Academy! Jadwal Pelatihan: 2-6 Des 2026, Ujian SIB: 7-8 Des 2026 di VISILAB Pekanbaru. Promo diskon 10%.',
                'image_path' => 'assets/images/flyers/ppr-batch-6.jpg',
                'link_url' => 'https://visiyosindo.id/PendaftaranPelatihanPetugasProteksiRadiasiMedikTKII',
                'button_text' => 'Daftar Batch 6',
                'display_order' => 1,
                'is_active' => true,
            ]);
            PromoBanner::create([
                'title' => 'Visi Academy Membership - Bayar Sekali, Nikmati 1 Tahun Penuh!',
                'label' => 'Program Keanggotaan',
                'description' => 'Hanya Rp100.000/tahun. Nikmati diskon webinar 10%, diskon pelatihan PPR 10%, diskon Training Center 20%, reward referral 10%.',
                'image_path' => 'assets/images/flyers/membership-visilab-academy.jpg',
                'link_url' => 'https://forms.gle/kNpBp9LCQF5yLDWz7',
                'button_text' => 'Daftar Membership',
                'display_order' => 2,
                'is_active' => true,
            ]);
            PromoBanner::create([
                'title' => 'Visilab Calibration Care+: Program Kontrak Kalibrasi Alat X-Ray',
                'label' => 'Program Kontrak Khusus',
                'description' => 'Layanan kalibrasi selama 3 periode layanan, berkesempatan memperoleh UPAR + gratis 1 kali kalibrasi pada periode tahun ke-4.',
                'image_path' => 'assets/images/flyers/calibration-care.jpg',
                'link_url' => 'https://wa.me/6289507240145?text=Halo%20Admin%20VISILAB%2C%20saya%20tertarik%20dengan%20program%20Visilab%20Calibration%20Care%2B',
                'button_text' => 'Konsultasi Care+',
                'display_order' => 3,
                'is_active' => true,
            ]);
        }

        $hasWebinar = PromoBanner::where('title', 'like', '%Portable X-Ray%')->orWhere('title', 'like', '%Webinar%')->exists();
        if (! $hasWebinar) {
            PromoBanner::create([
                'title' => 'Webinar Visi Academy: Pemahaman Regulasi Penggunaan Portable X-Ray',
                'label' => 'Webinar Visi Academy',
                'description' => 'Pahami regulasi penggunaan Portable X-Ray bersama BAPETEN. 25 Nov 2026, 08.30 WIB via Online Meeting. Early bird Rp35.000 (s/d 11 Nov).',
                'image_path' => 'assets/images/flyers/webinar-portable-xray.jpg',
                'link_url' => 'https://bit.ly/PemahamanRegulasiMengenaiPenggunaanPortableX-RaypadaPemeriksaanKesehatan',
                'button_text' => 'Daftar Webinar',
                'display_order' => 4,
                'is_active' => true,
            ]);
        }
        $hasBundlingAlerio = PromoBanner::where('title', 'like', '%Alerio Smart 4000%')->orWhere('image_path', 'like', '%bundling-alerio-cr-prima%')->exists();
        if (! $hasBundlingAlerio) {
            PromoBanner::create([
                'title' => 'Penawaran Bundling Terbatas: Alerio Smart 4000 + CR Prima',
                'label' => 'Penawaran Bundling Terbatas',
                'description' => 'Paket Imaging Lengkap dengan Jaminan Harga Paling Murah Se-Indonesia! Unit 100% baru, garansi 1 tahun, free ongkir Jawa & Sumatera, training operator lengkap. Promo berlaku hingga akhir 2026.',
                'image_path' => 'assets/images/flyers/bundling-alerio-cr-prima.jpg',
                'link_url' => 'https://wa.me/6281261457547?text=Halo%20PT%20Visi%20Yosindo%20Medikal%2C%20saya%20tertarik%20dengan%20Promo%20Bundling%20Alerio%20Smart%204000%20%2B%20CR%20Prima',
                'button_text' => 'Pesan Bundling',
                'display_order' => 0,
                'is_active' => true,
            ]);
        }
    } catch (\Throwable $e) {
        // Silently continue
    }

    // Get active promo banners or fallback to 3 official active flyers
    $dbPromoBanners = PromoBanner::where('is_active', true)
        ->orderBy('display_order')
        ->get();

    if ($dbPromoBanners->isNotEmpty()) {
        $promoBanners = $dbPromoBanners->map(function($banner, $idx) {
            $isBundling = str_contains(strtolower($banner->title ?? ''), 'bundling') || str_contains(strtolower($banner->title ?? ''), 'alerio smart 4000') || str_contains(strtolower($banner->title ?? ''), 'cr prima');
            $isPpr = str_contains(strtolower($banner->title ?? ''), 'ppr') || str_contains(strtolower($banner->title ?? ''), 'radiasi') || str_contains(strtolower($banner->title ?? ''), 'batch 6');
            $isMember = str_contains(strtolower($banner->title ?? ''), 'member');
            $isCalib = str_contains(strtolower($banner->title ?? ''), 'kalibrasi') || str_contains(strtolower($banner->title ?? ''), 'care');
            $isWebinar = str_contains(strtolower($banner->title ?? ''), 'webinar') || str_contains(strtolower($banner->title ?? ''), 'portable');

            if ($isBundling) {
                $stubMonth = 'BUNDLING';
                $stubDay = '2026';
                $stubYear = 'TERBATAS';
                $stubLocation = 'SE-INDONESIA';
                $badge = 'HARGA TERMURAH';
                $highlights = [
                    '✅ Unit 100% Baru & Garansi 1 Tahun',
                    '🚚 Free Ongkir Jawa dan Sumatera',
                    '🎓 Training Operator Lengkap',
                    '⚡ Alerio Smart 4000 (100 mA) + CR Prima',
                    '📅 Promo Berlaku Hingga Akhir 2026',
                ];
            } elseif ($isPpr) {
                $stubMonth = 'Pelatihan';
                $stubDay = '02-06';
                $stubYear = 'DES 2026';
                $stubLocation = 'PEKANBARU';
                $badge = 'SIB MEDIK TK II';
                $highlights = [
                    '📅 Ujian SIB: 07 - 08 Des 2026',
                    '📍 VISILAB Pekanbaru',
                    '🎓 Biaya: Rp6.000.000',
                    '🎁 Promo Diskon 10%',
                    '📲 Kuota Terbatas',
                ];
            } elseif ($isMember) {
                $stubMonth = 'Membership';
                $stubDay = '1 TAHUN';
                $stubYear = '2026';
                $stubLocation = 'VISI ACADEMY';
                $badge = 'ALL ACCESS PASS';
                $highlights = [
                    '💰 Hanya Rp100.000/tahun',
                    '🎓 Diskon Webinar SKP 10%',
                    '⚡ Diskon Pelatihan PPR 10%',
                    '🏥 Training Center Diskon 20%',
                    '🎁 Referral Reward Hingga 10%',
                ];
            } elseif ($isCalib) {
                $stubMonth = 'KONTRAK RESMI';
                $stubDay = '3 TAHUN';
                $stubYear = '2026';
                $stubLocation = 'VISILAB CARE+';
                $badge = 'STANDAR BAPETEN';
                $highlights = [
                    '🏥 Mobile, Portable & Stationary X-Ray',
                    '🎁 Gratis 1x Kalibrasi + UPAR Thn ke-4',
                    '📋 Kontrak 3 Periode Layanan',
                    '🛡️ Jaminan Standar BAPETEN',
                ];
            } elseif ($isWebinar) {
                $stubMonth = 'Webinar';
                $stubDay = '25';
                $stubYear = 'NOV 2026';
                $stubLocation = 'ONLINE';
                $badge = 'SKP / BAPETEN';
                $highlights = [
                    '🎙️ Narasumber: Perwakilan BAPETEN',
                    '⏰ 25 Nov 2026 • 08.30 WIB',
                    '🎁 E-Certificate, Materi & Rekaman',
                    '🏷️ Early Bird Rp35.000 (s/d 11 Nov)',
                    '📲 Kuota Terbatas',
                ];
            } else {
                $stubMonth = 'PROMO';
                $stubDay = '2026';
                $stubYear = '2026';
                $stubLocation = 'OFFICIAL';
                $badge = 'PROMO RESMI';
                $highlights = array_filter([$banner->description ? Str::limit($banner->description, 35) : null, '📍 Pekanbaru', '📲 Kuota Terbatas']);
            }

            $imagePath = $banner->image_path ?? '';
            $basename = basename($imagePath);
            $lowerTitle = strtolower($banner->title ?? '');

            if (str_contains($lowerTitle, 'bundling') || str_contains($lowerTitle, 'alerio smart 4000') || str_contains($lowerTitle, 'cr prima') || str_contains(strtolower($basename), 'bundling-alerio')) {
                $resolvedImage = url('/assets/images/flyers/bundling-alerio-cr-prima.jpg');
            } elseif (str_contains($lowerTitle, 'kalibrasi') || str_contains($lowerTitle, 'care') || str_contains(strtolower($basename), 'calibration')) {
                $resolvedImage = url('/assets/images/flyers/calibration-care.jpg');
            } elseif (str_contains($lowerTitle, 'member') || str_contains(strtolower($basename), 'membership')) {
                $resolvedImage = url('/assets/images/flyers/membership-visilab-academy.jpg');
            } elseif (str_contains($lowerTitle, 'ppr') || str_contains($lowerTitle, 'radiasi') || str_contains($lowerTitle, 'batch') || str_contains(strtolower($basename), 'ppr')) {
                $resolvedImage = url('/assets/images/flyers/ppr-batch-6.jpg');
            } elseif (str_contains($lowerTitle, 'webinar') || str_contains($lowerTitle, 'portable') || str_contains(strtolower($basename), 'webinar')) {
                $resolvedImage = url('/assets/images/flyers/webinar-portable-xray.jpg');
            } elseif (str_starts_with($imagePath, 'http')) {
                $resolvedImage = $imagePath;
            } elseif (str_starts_with($imagePath, 'assets/')) {
                $resolvedImage = asset($imagePath);
            } else {
                $resolvedImage = url('/assets/images/flyers/' . $basename);
            }

            return [
                'stub_month' => $stubMonth,
                'stub_day' => $stubDay,
                'stub_year' => $stubYear,
                'stub_location' => $stubLocation,
                'badge' => $badge,
                'label' => __($banner->label ?? ($isPpr ? 'Open Registration Batch 6' : ($isMember ? 'Program Keanggotaan' : ($isCalib ? 'Program Kontrak Khusus' : ($isWebinar ? 'Webinar Visi Academy' : 'Agenda Resmi'))))),
                'title' => __($banner->title ?? ''),
                'description' => __($banner->description ?? ''),
                'highlights' => $highlights,
                'buttonText' => __($banner->button_text ?? ($isPpr ? 'Daftar Batch 6' : ($isMember ? 'Daftar Membership' : ($isCalib ? 'Konsultasi Care+' : ($isWebinar ? 'Daftar Webinar' : 'Lihat Detail'))))),
                'link' => $banner->link_url ?? '#',
                'contactText' => $isBundling ? 'Info WA: 0812-6145-7547' : 'Info WA: 0895-0724-0145',
                'contactLink' => $isBundling
                    ? 'https://wa.me/6281261457547?text=Halo%20PT%20Visi%20Yosindo%20Medikal%2C%20saya%20tertarik%20dengan%20Promo%20Bundling%20Alerio%20Smart%204000%20%2B%20CR%20Prima'
                    : ($isWebinar ? 'https://wa.me/6289507240145?text=Halo%20Admin%20VISILAB%2C%20saya%20ingin%20tanya%20tentang%20Webinar%20Regulasi%20Portable%20X-Ray' : ($isCalib ? 'https://wa.me/6289507240145?text=Halo%20Admin%20VISILAB%2C%20saya%20tertarik%20dengan%20program%20Visilab%20Calibration%20Care%2B' : 'https://wa.me/6289507240145')),
                'bgClass' => $isBundling ? 'bg-linear-to-r from-red-600 to-amber-500' : ($isWebinar ? 'bg-linear-to-r from-emerald-600 to-teal-600' : ($isMember ? 'bg-linear-to-r from-purple-600 to-pink-600' : ($isCalib ? 'bg-linear-to-r from-cyan-600 to-blue-600' : 'bg-linear-to-r from-blue-600 to-cyan-600'))),
                'image' => $resolvedImage
            ];
        });
    } else {
        $promoBanners = collect([
            [
                'stub_month' => 'Bundling',
                'stub_day' => 'PROMO',
                'stub_year' => 'AKHIR 2026',
                'stub_location' => 'SE-INDONESIA',
                'badge' => 'HARGA TERMURAH SE-INDONESIA',
                'label' => __('Penawaran Bundling Terbatas'),
                'title' => __('Penawaran Bundling Terbatas: Alerio Smart 4000 + CR Prima'),
                'description' => __('Paket Imaging Lengkap dengan Jaminan Harga Paling Murah Se-Indonesia! Unit 100% baru, garansi 1 tahun, free ongkir Jawa & Sumatera, training operator lengkap. Promo berlaku hingga akhir 2026.'),
                'highlights' => [
                    '📦 Unit 100% Baru!',
                    '🛡️ Garansi 1 Tahun',
                    '🚚 Free Ongkir Jawa & Sumatera',
                    '🎓 Training Operator Lengkap',
                    '⏳ Berlaku s/d Akhir 2026',
                ],
                'buttonText' => __('Pesan Bundling'),
                'link' => 'https://wa.me/6281261457547?text=Halo%20PT%20Visi%20Yosindo%20Medikal%2C%20saya%20tertarik%20dengan%20Promo%20Bundling%20Alerio%20Smart%204000%20%2B%20CR%20Prima',
                'contactText' => 'Info WA: 0812-6145-7547',
                'contactLink' => 'https://wa.me/6281261457547?text=Halo%20PT%20Visi%20Yosindo%20Medikal%2C%20saya%20tertarik%20dengan%20Promo%20Bundling%20Alerio%20Smart%204000%20%2B%20CR%20Prima',
                'bgClass' => 'bg-linear-to-r from-red-600 to-amber-500',
                'image' => url('/assets/images/flyers/bundling-alerio-cr-prima.jpg'),
            ],
            [
                'stub_month' => 'Pelatihan',
                'stub_day' => '02-06',
                'stub_year' => 'DES 2026',
                'stub_location' => 'PEKANBARU',
                'badge' => 'SIB MEDIK TK II',
                'label' => __('Open Registration Batch 6'),
                'title' => __('Open Registration PPR Medik TK II - Batch 6'),
                'description' => __('Ikuti pelatihan bersama Visi Academy! Pembelajaran teori, praktik langsung di RS, serta simulasi ujian tertulis, praktik & wawancara.'),
                'highlights' => [
                    '📅 Ujian SIB: 07 - 08 Des 2026',
                    '📍 VISILAB Pekanbaru',
                    '🎓 Biaya: Rp6.000.000',
                    '🎁 Promo Diskon 10%',
                    '📲 Kuota Terbatas',
                ],
                'buttonText' => __('Daftar Batch 6'),
                'link' => 'https://visiyosindo.id/PendaftaranPelatihanPetugasProteksiRadiasiMedikTKII',
                'contactText' => 'Info WA: 0895-0724-0145',
                'contactLink' => 'https://wa.me/6289507240145',
                'bgClass' => 'bg-linear-to-r from-blue-600 to-cyan-600',
                'image' => url('/assets/images/flyers/ppr-batch-6.jpg'),
            ],
            [
                'stub_month' => 'Membership',
                'stub_day' => '1 TAHUN',
                'stub_year' => '2026',
                'stub_location' => 'VISI ACADEMY',
                'badge' => 'ALL ACCESS PASS',
                'label' => __('Program Keanggotaan'),
                'title' => __('Visi Academy Membership - Bayar Sekali, Nikmati 1 Tahun Penuh!'),
                'description' => __('Ingin lebih hemat saat mengikuti webinar, pelatihan, dan kegiatan Visi Academy? Cukup bayar 1 kali Rp100.000/tahun.'),
                'highlights' => [
                    '💰 Hanya Rp100.000/tahun',
                    '🎓 Diskon Webinar SKP 10%',
                    '⚡ Diskon Pelatihan PPR 10%',
                    '🏥 Training Center Diskon 20%',
                    '🎁 Referral Reward Hingga 10%',
                ],
                'buttonText' => __('Daftar Membership'),
                'link' => 'https://forms.gle/kNpBp9LCQF5yLDWz7',
                'contactText' => 'Info WA: 0895-0724-0145',
                'contactLink' => 'https://wa.me/6289507240145',
                'bgClass' => 'bg-linear-to-r from-purple-600 to-pink-600',
                'image' => url('/assets/images/flyers/membership-visilab-academy.jpg'),
            ],
            [
                'stub_month' => 'KONTRAK RESMI',
                'stub_day' => '3 TAHUN',
                'stub_year' => '2026',
                'stub_location' => 'VISILAB CARE+',
                'badge' => 'STANDAR BAPETEN',
                'label' => __('Program Kontrak Khusus'),
                'title' => __('Visilab Calibration Care+: Program Kontrak Kalibrasi Alat X-Ray'),
                'description' => __('Layanan kalibrasi selama 3 periode layanan, sekaligus berkesempatan memperoleh UPAR + gratis 1 kali kalibrasi pada periode tahun ke-4.'),
                'highlights' => [
                    '🏥 Mobile, Portable & Stationary X-Ray',
                    '🎁 Gratis 1x Kalibrasi + UPAR Thn ke-4',
                    '📋 Kontrak 3 Periode Layanan',
                    '🛡️ Jaminan Standar BAPETEN',
                ],
                'buttonText' => __('Konsultasi Care+'),
                'link' => 'https://wa.me/6289507240145?text=Halo%20Admin%20VISILAB%2C%20saya%20tertarik%20dengan%20program%20Visilab%20Calibration%20Care%2B',
                'contactText' => 'Info WA: 0895-0724-0145',
                'contactLink' => 'https://wa.me/6289507240145?text=Halo%20Admin%20VISILAB%2C%20saya%20tertarik%20dengan%20program%20Visilab%20Calibration%20Care%2B',
                'bgClass' => 'bg-linear-to-r from-cyan-600 to-blue-600',
                'image' => url('/assets/images/flyers/calibration-care.jpg'),
            ],
            [
                'stub_month' => 'Webinar',
                'stub_day' => '25',
                'stub_year' => 'NOV 2026',
                'stub_location' => 'ONLINE',
                'badge' => 'SKP / BAPETEN',
                'label' => __('Webinar Visi Academy'),
                'title' => __('Webinar Visi Academy: Pemahaman Regulasi Penggunaan Portable X-Ray'),
                'description' => __('Pahami regulasi penggunaan Portable X-Ray langsung bersama narasumber dari BAPETEN! Special early bird hanya Rp35.000 (include PPN).'),
                'highlights' => [
                    '🎙️ Narasumber: Perwakilan BAPETEN',
                    '⏰ 25 Nov 2026 • 08.30 WIB',
                    '🎁 E-Certificate, Materi & Rekaman',
                    '🏷️ Early Bird Rp35.000 (s/d 11 Nov)',
                    '📲 Kuota Terbatas',
                ],
                'buttonText' => __('Daftar Webinar'),
                'link' => 'https://bit.ly/PemahamanRegulasiMengenaiPenggunaanPortableX-RaypadaPemeriksaanKesehatan',
                'contactText' => 'Info WA: 0895-0724-0145',
                'contactLink' => 'https://wa.me/6289507240145?text=Halo%20Admin%20VISILAB%2C%20saya%20ingin%20tanya%20tentang%20Webinar%20Regulasi%20Portable%20X-Ray',
                'bgClass' => 'bg-linear-to-r from-emerald-600 to-teal-600',
                'image' => url('/assets/images/flyers/webinar-portable-xray.jpg'),
            ],
        ]);
    }

    // Special Deal Akhir Tahun Posters
    $dealPosters = [
        ['id' => 1, 'title' => __('Backsaver Vest & Skirt Apron'), 'image' => url('/assets/images/deals/deal-1.jpg?v=20261203'), 'badge' => __('Year-End Deal')],
        ['id' => 2, 'title' => __('Dental Apron & Coat Apron'), 'image' => url('/assets/images/deals/deal-2.jpg?v=20261203'), 'badge' => __('Year-End Deal')],
        ['id' => 3, 'title' => __('Fit Over & Front Side'), 'image' => url('/assets/images/deals/deal-3.jpg?v=20261203'), 'badge' => __('Year-End Deal')],
        ['id' => 4, 'title' => __('Husk Gloves & Glove Mittens'), 'image' => url('/assets/images/deals/deal-4.jpg?v=20261203'), 'badge' => __('Year-End Deal')],
        ['id' => 5, 'title' => __('Surgical Apron & Radiation Shields'), 'image' => url('/assets/images/deals/deal-5.jpg?v=20261203'), 'badge' => __('Year-End Deal')],
        ['id' => 6, 'title' => __('Vest-Skirt & Double Sided Apron'), 'image' => url('/assets/images/deals/deal-6.jpg?v=20261203'), 'badge' => __('Year-End Deal')],
    ];
    
    // Get active home introduction
    $introduction = \App\Models\HomeIntroduction::where('is_active', true)
        ->first();
    
    // Get active office locations
    $offices = \App\Models\OfficeLocation::where('is_active', true)
        ->orderBy('display_order')
        ->get();
    
    // Get 5 latest gallery images
    $galleries = \App\Models\Gallery::with('category')
        ->where('is_active', true)
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();

    // Get active product installations
    try {
        \App\Models\ProductInstallation::ensureTableExists();
        $productInstallations = \App\Models\ProductInstallation::where('is_active', true)
            ->orderBy('display_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();
    } catch (\Throwable $e) {
        $productInstallations = collect();
    }
    
    // Get 5 latest published news
    $news = \App\Models\NewsPost::where('status', 'published')
        ->where('published_at', '<=', now())
        ->orderBy('published_at', 'desc')
        ->take(5)
        ->get();
    
    // Best Seller Products (Home)
    $bestSellerProducts = [
        [
            'name' => 'Mobile X-Ray',
            'category' => 'Radiologi Diagnostik',
            'description' => 'Unit Mobile X-Ray berdaya tinggi, ergonomis, dan siap mendukung mobilitas layanan radiografi di rumah sakit maupun klinik.',
            'image' => url('/assets/images/flyers/bundling-alerio-cr-prima.jpg'),
            'url' => route('products', ['search' => 'Mobile X-Ray']),
            'match' => 'mobile x-ray',
        ],
        [
            'name' => 'Shielding Door SGM',
            'category' => 'Proteksi Radiasi SGM',
            'description' => 'Pintu anti radiasi berlapis timbal (Pb) produksi SGM dengan standar keamanan ruang radiologi dan kualitas konstruksi presisi.',
            'image' => url('/assets/images/sgm-products/prod-01.jpg'),
            'url' => route('sgm'),
            'match' => 'shielding door',
        ],
        [
            'name' => 'TLD Soca Mata & TLD Badge',
            'category' => 'Dosimetri & VISILAB',
            'description' => 'Dosimeter perorangan TLD lensa mata (Soca Mata) dan TLD Badge untuk pemantauan dosis radiasi pekerja sesuai standar BAPETEN.',
            'image' => url('/assets/images/flyers/calibration-care.jpg'),
            'url' => route('visilab.evaluasi-tld'),
            'match' => 'tld',
        ],
    ];

    try {
        foreach ($bestSellerProducts as $idx => $item) {
            $matched = \App\Models\ProductContent::where('is_active', true)
                ->where('name', 'like', '%' . $item['match'] . '%')
                ->first();
            if ($matched) {
                $bestSellerProducts[$idx]['url'] = route('product.detail', $matched->slug);
                if ($matched->thumbnail) {
                    $bestSellerProducts[$idx]['image'] = asset('storage/' . $matched->thumbnail);
                }
            }
        }
    } catch (\Throwable $e) {
        // Keep default links & images
    }

    return view('home', compact('heroSlides', 'promoBanners', 'dealPosters', 'bestSellerProducts', 'introduction', 'offices', 'galleries', 'productInstallations', 'news'));
})->name('home');

Route::get('/gallery', [\App\Http\Controllers\Frontend\GalleryController::class, 'index'])->name('gallery');
Route::get('/gallery/{slug}', [\App\Http\Controllers\Frontend\GalleryController::class, 'category'])->name('gallery.category');

Route::get('/news', [\App\Http\Controllers\Frontend\NewsController::class, 'index'])->name('news');
Route::get('/news/{slug}', [\App\Http\Controllers\Frontend\NewsController::class, 'show'])->name('news.detail');
Route::post('/news/{slug}/share', [\App\Http\Controllers\Frontend\NewsController::class, 'share'])->name('news.share');

Route::get('/events', fn () => redirect()->route('news', ['category' => \App\Models\NewsPost::EVENT_CATEGORY]))->name('events');
Route::get('/acara', fn () => redirect()->route('news', ['category' => \App\Models\NewsPost::EVENT_CATEGORY]));

Route::get('/contact', function () {
    $offices = \App\Models\OfficeLocation::where('is_active', true)
        ->orderBy('display_order')
        ->get();

    // Primary office for Contact Info & Map (matches first office on Home / Headquarter)
    $primaryOffice = $offices->first();

    return view('pages.contact', compact('offices', 'primaryOffice'));
})->name('contact');

Route::post('/contact', [\App\Http\Controllers\ContactController::class, 'submit'])->name('contact.submit');

Route::get('/our-team', [FrontendTeamController::class, 'index'])->name('our-team');
Route::get('/our-offices', fn () => view('pages.our-offices', [
    'offices' => \App\Models\OfficeLocation::where('is_active', true)->orderBy('display_order')->get(),
]))->name('our-offices');

Route::get('/our-partners', [\App\Http\Controllers\Frontend\PartnerController::class, 'index'])->name('our-partners');

Route::get('/certificates', [\App\Http\Controllers\Frontend\CertificateController::class, 'index'])->name('certificates');
Route::get('/certificates/{slug}', [\App\Http\Controllers\Frontend\CertificateController::class, 'category'])->name('certificates.category');

Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/products/special-offers', [\App\Http\Controllers\Frontend\ProductSegmentController::class, 'specialOffers'])->name('products.special-offers');
Route::get('/products/segment/{slug}', [\App\Http\Controllers\Frontend\ProductSegmentController::class, 'show'])->name('products.segment');

Route::get('/products/{slug}', [ProductController::class, 'show'])->name('product.detail');

Route::get('/career', [FrontendCareerController::class, 'index'])->name('karir');

Route::get('/karir/{slug}', [FrontendCareerController::class, 'show'])->name('karir.detail');

Route::post('/career/apply', [FrontendCareerController::class, 'apply'])->name('career.apply');

/*
|--------------------------------------------------------------------------
| Visilab Routes
|--------------------------------------------------------------------------
*/
Route::get('/visilab/team', [VisilabController::class, 'team'])->name('visilab.team');
Route::get('/visilab/uji-kesesuaian', [VisilabController::class, 'ujiKesesuaian'])->name('visilab.uji-kesesuaian');
Route::get('/visilab/uji-paparan', [VisilabController::class, 'ujiPaparan'])->name('visilab.uji-paparan');
Route::get('/visilab/uji-kalibrasi', [VisilabController::class, 'ujiKalibrasi'])->name('visilab.uji-kalibrasi');
Route::get('/visilab/evaluasi-tld', [VisilabController::class, 'evaluasiTld'])->name('visilab.evaluasi-tld');
Route::get('/visilab/membership', [VisilabController::class, 'membership'])->name('visilab.membership');
Route::get('/visilab/ppr', [VisilabController::class, 'ppr'])->name('visilab.ppr');
Route::get('/visilab/penyegaran-ppr', [VisilabController::class, 'penyegaranPpr'])->name('visilab.penyegaran-ppr');
Route::get('/visilab/webinar-edukasi', [VisilabController::class, 'webinarEdukasi'])->name('visilab.webinar-edukasi');
Route::get('/visilab/lab-xray', [VisilabController::class, 'labXray'])->name('visilab.lab-xray');

Route::get('/sgm', [\App\Http\Controllers\Dashboard\SgmPageController::class, 'show'])->name('sgm');
Route::get('/after-sales', [\App\Http\Controllers\Frontend\AfterSalesController::class, 'index'])->name('after-sales');

/*
|--------------------------------------------------------------------------
| VISILAB ACADEMY – Business Partner Membership Routes
|--------------------------------------------------------------------------
*/
Route::prefix('business-partner')->name('business-partner.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Frontend\BusinessPartnerController::class, 'index'])->name('index');
    Route::get('/register', [\App\Http\Controllers\Frontend\BusinessPartnerController::class, 'registerForm'])->name('register');
    Route::post('/register', [\App\Http\Controllers\Frontend\BusinessPartnerController::class, 'registerSubmit'])->name('register.submit')->middleware('throttle:10,1');
    Route::get('/status', [\App\Http\Controllers\Frontend\BusinessPartnerController::class, 'status'])->name('status')->middleware('throttle:30,1');
    Route::post('/payment-proof', [\App\Http\Controllers\Frontend\BusinessPartnerController::class, 'uploadPaymentProof'])->name('payment-proof')->middleware('throttle:10,1');
});

Route::middleware(['auth'])->prefix('business-partner/portal')->name('partner.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Frontend\BusinessPartnerPortalController::class, 'index'])->name('portal');
    Route::get('/resources/{id}/file', [\App\Http\Controllers\Frontend\BusinessPartnerPortalController::class, 'downloadResource'])->name('resources.file');
    Route::post('/password', [\App\Http\Controllers\Frontend\BusinessPartnerPortalController::class, 'updatePassword'])->name('password.update');
    Route::post('/projects', [\App\Http\Controllers\Frontend\BusinessPartnerPortalController::class, 'storeProject'])->name('projects.store');
    Route::post('/projects/{id}/negotiation', [\App\Http\Controllers\Frontend\BusinessPartnerPortalController::class, 'requestNegotiation'])->name('projects.negotiation');
    Route::post('/projects/{id}/withdraw', [\App\Http\Controllers\Frontend\BusinessPartnerPortalController::class, 'requestWithdraw'])->name('projects.withdraw');
});

/*
|--------------------------------------------------------------------------
| Protected Routes (Require Authentication)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // Topbar APIs (Search + Notifications)
    Route::prefix('dashboard/topbar')->name('dashboard.topbar.')->group(function () {
        Route::get('/search', [TopbarController::class, 'search'])->name('search');

        Route::prefix('notifications')->name('notifications.')->group(function () {
            Route::get('/', [TopbarController::class, 'notifications'])->name('index');
            Route::post('/mark-all-read', [TopbarController::class, 'markAllNotificationsRead'])->name('mark-all-read');
            Route::post('/{notification}/mark-read', [TopbarController::class, 'markNotificationRead'])->name('mark-read');
        });
    });

    // Self account management
    Route::prefix('dashboard/account')->name('dashboard.account.')->group(function () {
        Route::get('/profile', [AccountController::class, 'profile'])->name('profile');
        Route::put('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
        Route::put('/password', [AccountController::class, 'updatePassword'])->name('password.update');

        Route::get('/settings', [AccountController::class, 'settings'])->name('settings');
        Route::put('/settings', [AccountController::class, 'updateSettings'])->name('settings.update');
    });

    // Dashboard - requires view-dashboard permission
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard')
        ->middleware('permission:view-dashboard');

    // Product Content Management
    Route::prefix('dashboard/products')->name('dashboard.products.')->group(function () {
        // View products
        Route::get('/', [ProductContentController::class, 'index'])->name('index')->middleware('permission:view-products');

        // Create products
        Route::get('/create', [ProductContentController::class, 'create'])->name('create')->middleware('permission:create-products');
        Route::post('/', [ProductContentController::class, 'store'])->name('store')->middleware('permission:create-products');

        // Product Categories - must be before {encryptedId} route
        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [ProductCategoryController::class, 'index'])->name('index')->middleware('permission:view-product-categories');
            Route::get('/create', [ProductCategoryController::class, 'create'])->name('create')->middleware('permission:create-product-categories');
            Route::post('/', [ProductCategoryController::class, 'store'])->name('store')->middleware('permission:create-product-categories');
            Route::get('/{encryptedId}/edit', [ProductCategoryController::class, 'edit'])->name('edit')->middleware('permission:edit-product-categories');
            Route::put('/{encryptedId}', [ProductCategoryController::class, 'update'])->name('update')->middleware('permission:edit-product-categories');
            Route::delete('/{encryptedId}', [ProductCategoryController::class, 'destroy'])->name('destroy')->middleware('permission:delete-product-categories');
            Route::post('/{encryptedId}/toggle-status', [ProductCategoryController::class, 'toggleStatus'])->name('toggle-status')->middleware('permission:edit-product-categories');
        });

        // Prevent static segments (create/categories) from being treated as encrypted IDs.
        Route::get('/{encryptedId}', [ProductContentController::class, 'show'])
            ->where('encryptedId', '(?!create$|categories$)[^/]+')
            ->name('show')
            ->middleware('permission:view-products');

        // Edit products
        Route::get('/{encryptedId}/edit', [ProductContentController::class, 'edit'])
            ->where('encryptedId', '(?!create$|categories$)[^/]+')
            ->name('edit')
            ->middleware('permission:edit-products');
        Route::put('/{encryptedId}', [ProductContentController::class, 'update'])
            ->where('encryptedId', '(?!create$|categories$)[^/]+')
            ->name('update')
            ->middleware('permission:edit-products');
        Route::post('/{encryptedId}/toggle-status', [ProductContentController::class, 'toggleStatus'])
            ->where('encryptedId', '(?!create$|categories$)[^/]+')
            ->name('toggle-status')
            ->middleware('permission:edit-products');

        // Delete products
        Route::delete('/{encryptedId}', [ProductContentController::class, 'destroy'])
            ->where('encryptedId', '(?!create$|categories$)[^/]+')
            ->name('destroy')
            ->middleware('permission:delete-products');
        Route::delete('/images/{encryptedId}', [ProductContentController::class, 'deleteImage'])->name('delete-image')->middleware('permission:edit-products');
        
        // Image Enhancement (requires edit permission)
        Route::post('/images/analyze', [ProductContentController::class, 'analyzeImage'])->name('analyze-image')->middleware('permission:edit-products');
        Route::post('/images/enhance', [ProductContentController::class, 'enhanceImage'])->name('enhance-image')->middleware('permission:edit-products');
        Route::post('/images/preview-enhancement', [ProductContentController::class, 'previewEnhancement'])->name('preview-enhancement')->middleware('permission:edit-products');
    });

    // Product Installations Management
    Route::prefix('dashboard/product-installations')->name('dashboard.product-installations.')->group(function () {
        Route::get('/', [ProductInstallationController::class, 'index'])->name('index');
        Route::get('/create', [ProductInstallationController::class, 'create'])->name('create');
        Route::post('/', [ProductInstallationController::class, 'store'])->name('store');
        Route::get('/{encryptedId}/edit', [ProductInstallationController::class, 'edit'])->name('edit');
        Route::put('/{encryptedId}', [ProductInstallationController::class, 'update'])->name('update');
        Route::post('/{encryptedId}/toggle-status', [ProductInstallationController::class, 'toggleStatus'])->name('toggle-status');
        Route::delete('/{encryptedId}', [ProductInstallationController::class, 'destroy'])->name('destroy');
    });

    // Career Management
    Route::prefix('dashboard/careers')->name('dashboard.careers.')->group(function () {
        Route::get('/', [CareerController::class, 'index'])->name('index')->middleware('permission:view-careers');
        Route::get('/create', [CareerController::class, 'create'])->name('create')->middleware('permission:create-careers');
        Route::post('/', [CareerController::class, 'store'])->name('store')->middleware('permission:create-careers');
        Route::get('/{encryptedId}/edit', [CareerController::class, 'edit'])->name('edit')->middleware('permission:edit-careers');
        Route::put('/{encryptedId}', [CareerController::class, 'update'])->name('update')->middleware('permission:edit-careers');
        Route::post('/{encryptedId}/toggle-status', [CareerController::class, 'toggleStatus'])->name('toggle-status')->middleware('permission:edit-careers');
        Route::delete('/{encryptedId}', [CareerController::class, 'destroy'])->name('destroy')->middleware('permission:delete-careers');

        // Applicants per vacancy
        Route::prefix('/{encryptedVacancyId}/applicants')->name('applicants.')->group(function () {
            Route::get('/', [ApplicantController::class, 'index'])->name('index')->middleware('permission:view-applicants');
            Route::get('/{encryptedId}', [ApplicantController::class, 'show'])->name('show')->middleware('permission:view-applicants');
            Route::post('/{encryptedId}/status', [ApplicantController::class, 'updateStatus'])->name('update-status')->middleware('permission:screen-applicants');
            Route::delete('/{encryptedId}', [ApplicantController::class, 'destroy'])->name('destroy')->middleware('permission:delete-applicants');
            Route::get('/{encryptedId}/preview/{type}', [ApplicantController::class, 'previewDocument'])->name('preview')->middleware('permission:view-applicants');
            Route::get('/{encryptedId}/download/{type}', [ApplicantController::class, 'downloadDocument'])->name('download')->middleware('permission:view-applicants');
        });
    });

    // Team Management
    Route::prefix('dashboard/teams')->name('dashboard.teams.')->group(function () {
        Route::get('/', [TeamController::class, 'index'])->name('index')->middleware('permission:view-teams');
        Route::get('/create', [TeamController::class, 'create'])->name('create')->middleware('permission:create-teams');
        Route::post('/', [TeamController::class, 'store'])->name('store')->middleware('permission:create-teams');
        Route::get('/{encryptedId}/edit', [TeamController::class, 'edit'])->name('edit')->middleware('permission:edit-teams');
        Route::put('/{encryptedId}', [TeamController::class, 'update'])->name('update')->middleware('permission:edit-teams');
        Route::post('/{encryptedId}/toggle-status', [TeamController::class, 'toggleStatus'])->name('toggle-status')->middleware('permission:edit-teams');
        Route::delete('/{encryptedId}', [TeamController::class, 'destroy'])->name('destroy')->middleware('permission:delete-teams');
    });

    // Company Info Management (About Us Page Content)
    Route::prefix('dashboard/company-info')->name('dashboard.company-info.')->group(function () {
        Route::get('/edit', [CompanyInfoController::class, 'edit'])->name('edit')->middleware('permission:view-company-info');
        Route::put('/update', [CompanyInfoController::class, 'update'])->name('update')->middleware('permission:edit-company-info');
    });

    // Vision & Mission Management
    Route::prefix('dashboard/vision-mission')->name('dashboard.vision-mission.')->group(function () {
        Route::get('/', [VisionMissionController::class, 'index'])->name('index')->middleware('permission:view-vision-mission');
        Route::put('/update', [VisionMissionController::class, 'update'])->name('update')->middleware('permission:edit-vision-mission');
    });

    // Map Markers Management
    Route::prefix('dashboard/map-markers')->name('dashboard.map-markers.')->group(function () {
        Route::get('/', [MapMarkerController::class, 'index'])->name('index')->middleware('permission:view-map-markers');
        Route::get('/create', [MapMarkerController::class, 'create'])->name('create')->middleware('permission:create-map-markers');
        Route::post('/', [MapMarkerController::class, 'store'])->name('store')->middleware('permission:create-map-markers');
        Route::get('/{encryptedId}/edit', [MapMarkerController::class, 'edit'])->name('edit')->middleware('permission:edit-map-markers');
        Route::put('/{encryptedId}', [MapMarkerController::class, 'update'])->name('update')->middleware('permission:edit-map-markers');
        Route::post('/{encryptedId}/toggle-status', [MapMarkerController::class, 'toggleStatus'])->name('toggle-status')->middleware('permission:edit-map-markers');
        Route::delete('/{encryptedId}', [MapMarkerController::class, 'destroy'])->name('destroy')->middleware('permission:delete-map-markers');
    });

    // Testimonials Management
    Route::prefix('dashboard/testimonials')->name('dashboard.testimonials.')->group(function () {
        Route::get('/', [TestimonialController::class, 'index'])->name('index')->middleware('permission:view-testimonials');
        Route::get('/create', [TestimonialController::class, 'create'])->name('create')->middleware('permission:create-testimonials');
        Route::post('/', [TestimonialController::class, 'store'])->name('store')->middleware('permission:create-testimonials');
        Route::get('/{encryptedId}/edit', [TestimonialController::class, 'edit'])->name('edit')->middleware('permission:edit-testimonials');
        Route::put('/{encryptedId}', [TestimonialController::class, 'update'])->name('update')->middleware('permission:edit-testimonials');
        Route::post('/{encryptedId}/toggle-status', [TestimonialController::class, 'toggleStatus'])->name('toggle-status')->middleware('permission:edit-testimonials');
        Route::delete('/{encryptedId}', [TestimonialController::class, 'destroy'])->name('destroy')->middleware('permission:delete-testimonials');
    });

    // Visilab Pages Management (Admin/Permissioned users + Academy Admin for Visi Academy pages)
    Route::prefix('dashboard/visilab-pages')->name('dashboard.visilab-pages.')->group(function () {
        Route::get('/', [VisilabPageController::class, 'index'])->name('index');
        Route::get('/{slug}/edit', [VisilabPageController::class, 'edit'])->name('edit');
        Route::put('/{slug}', [VisilabPageController::class, 'update'])->name('update');
        Route::post('/{slug}/toggle-status', [VisilabPageController::class, 'toggleStatus'])->name('toggle-status');
    });

    // Team Visilab Management
    Route::prefix('dashboard/visilab-team')->name('dashboard.visilab-team.')->group(function () {
        Route::get('/edit', [\App\Http\Controllers\Dashboard\VisilabTeamController::class, 'edit'])->name('edit');
        Route::put('/update', [\App\Http\Controllers\Dashboard\VisilabTeamController::class, 'update'])->name('update');
    });

    // Business Partner Membership Management (Admin / Academy Admin / Director)
    Route::middleware('role:admin,academy_admin,director')->prefix('dashboard/business-partners')->name('dashboard.business-partners.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Dashboard\BusinessPartnerAdminController::class, 'index'])->name('index');
        Route::get('/resources', [\App\Http\Controllers\Dashboard\BusinessPartnerAdminController::class, 'resources'])->name('resources');
        Route::post('/resources', [\App\Http\Controllers\Dashboard\BusinessPartnerAdminController::class, 'storeResource'])->name('resources.store');
        Route::get('/resources/{id}/file', [\App\Http\Controllers\Dashboard\BusinessPartnerAdminController::class, 'downloadResource'])->name('resources.file');
        Route::delete('/resources/{id}', [\App\Http\Controllers\Dashboard\BusinessPartnerAdminController::class, 'destroyResource'])->name('resources.destroy');
        Route::get('/projects', [\App\Http\Controllers\Dashboard\BusinessPartnerAdminController::class, 'projects'])->name('projects');
        Route::put('/projects/{id}', [\App\Http\Controllers\Dashboard\BusinessPartnerAdminController::class, 'updateProject'])->name('projects.update');
        Route::get('/{id}', [\App\Http\Controllers\Dashboard\BusinessPartnerAdminController::class, 'show'])->name('show');
        Route::get('/{id}/document/{docType}', [\App\Http\Controllers\Dashboard\BusinessPartnerAdminController::class, 'viewDocument'])->name('document');
        Route::post('/{id}/verify-payment', [\App\Http\Controllers\Dashboard\BusinessPartnerAdminController::class, 'verifyPayment'])->name('verify-payment');
        Route::post('/{id}/approve', [\App\Http\Controllers\Dashboard\BusinessPartnerAdminController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [\App\Http\Controllers\Dashboard\BusinessPartnerAdminController::class, 'reject'])->name('reject');
    });

    // SGM Page Management
    Route::prefix('dashboard/sgm-page')->name('dashboard.sgm-page.')->group(function () {
        Route::get('/edit', [\App\Http\Controllers\Dashboard\SgmPageController::class, 'edit'])->name('edit')->middleware('permission:view-sgm-page');
        Route::put('/update', [\App\Http\Controllers\Dashboard\SgmPageController::class, 'update'])->name('update')->middleware('permission:edit-sgm-page');
    });

    // After Sales Service Page Management
    Route::prefix('dashboard/after-sales')->name('dashboard.after-sales.')->group(function () {
        Route::get('/edit', [\App\Http\Controllers\Dashboard\AfterSalesPageController::class, 'edit'])->name('edit');
        Route::put('/update', [\App\Http\Controllers\Dashboard\AfterSalesPageController::class, 'update'])->name('update');
    });

    // Product Segments Management (RSIA, Klinik, MCU, VET)
    Route::prefix('dashboard/product-segments')->name('dashboard.product-segments.')->group(function () {
        Route::get('/{slug?}', [\App\Http\Controllers\Dashboard\ProductSegmentController::class, 'edit'])->name('edit');
        Route::put('/{slug}', [\App\Http\Controllers\Dashboard\ProductSegmentController::class, 'update'])->name('update');
    });

    // Director Message Management
    Route::prefix('dashboard/director')->name('dashboard.director.')->group(function () {
        Route::get('/', [DirectorMessageController::class, 'index'])->name('index')->middleware('permission:view-director-messages');
        Route::get('/create', [DirectorMessageController::class, 'create'])->name('create')->middleware('permission:create-director-messages');
        Route::post('/', [DirectorMessageController::class, 'store'])->name('store')->middleware('permission:create-director-messages');
        Route::get('/{encryptedId}/edit', [DirectorMessageController::class, 'edit'])->name('edit')->middleware('permission:edit-director-messages');
        Route::put('/{encryptedId}', [DirectorMessageController::class, 'update'])->name('update')->middleware('permission:edit-director-messages');
        Route::post('/{encryptedId}/toggle-status', [DirectorMessageController::class, 'toggleStatus'])->name('toggle-status')->middleware('permission:edit-director-messages');
        Route::delete('/{encryptedId}', [DirectorMessageController::class, 'destroy'])->name('destroy')->middleware('permission:delete-director-messages');
    });

    // News & Updates Management
    Route::prefix('dashboard/news')->name('dashboard.news.')->group(function () {
        Route::get('/', [NewsPostController::class, 'index'])->name('index')->middleware('permission:view-news');
        Route::get('/create', [NewsPostController::class, 'create'])->name('create')->middleware('permission:create-news');
        Route::get('/{encryptedId}', [NewsPostController::class, 'show'])->name('show')->middleware('permission:view-news');
        Route::post('/', [NewsPostController::class, 'store'])->name('store')->middleware('permission:create-news');
        Route::post('/upload-image', [NewsPostController::class, 'uploadImage'])->name('upload-image')->middleware('permission:create-news');
        Route::get('/{encryptedId}/edit', [NewsPostController::class, 'edit'])->name('edit')->middleware('permission:edit-news');
        Route::put('/{encryptedId}', [NewsPostController::class, 'update'])->name('update')->middleware('permission:edit-news');
        Route::post('/{encryptedId}/toggle-featured', [NewsPostController::class, 'toggleFeatured'])->name('toggle-featured')->middleware('permission:edit-news');
        Route::delete('/{encryptedId}', [NewsPostController::class, 'destroy'])->name('destroy')->middleware('permission:delete-news');
    });

    // Analytics Dashboard
    Route::prefix('dashboard/analytics')->name('dashboard.analytics.')->group(function () {
        Route::get('/', [AnalyticsController::class, 'index'])->name('index')->middleware('permission:view-analytics');
        Route::get('/chart-data', [AnalyticsController::class, 'getChartData'])->name('chart-data')->middleware('permission:view-analytics');
    });

    // Partners Management
    Route::prefix('dashboard/partners')->name('dashboard.partners.')->group(function () {
        Route::get('/', [PartnerController::class, 'index'])->name('index')->middleware('permission:view-partners');
        Route::get('/create', [PartnerController::class, 'create'])->name('create')->middleware('permission:create-partners');
        Route::post('/', [PartnerController::class, 'store'])->name('store')->middleware('permission:create-partners');
        Route::get('/{encryptedId}/edit', [PartnerController::class, 'edit'])->name('edit')->middleware('permission:edit-partners');
        Route::put('/{encryptedId}', [PartnerController::class, 'update'])->name('update')->middleware('permission:edit-partners');
        Route::delete('/{encryptedId}', [PartnerController::class, 'destroy'])->name('destroy')->middleware('permission:delete-partners');
    });

    // Clients Management
    Route::prefix('dashboard/clients')->name('dashboard.clients.')->group(function () {
        Route::get('/', [ClientController::class, 'index'])->name('index')->middleware('permission:view-partners');
        Route::get('/create', [ClientController::class, 'create'])->name('create')->middleware('permission:create-partners');
        Route::post('/', [ClientController::class, 'store'])->name('store')->middleware('permission:create-partners');
        Route::get('/{encryptedId}/edit', [ClientController::class, 'edit'])->name('edit')->middleware('permission:edit-partners');
        Route::put('/{encryptedId}', [ClientController::class, 'update'])->name('update')->middleware('permission:edit-partners');
        Route::delete('/{encryptedId}', [ClientController::class, 'destroy'])->name('destroy')->middleware('permission:delete-partners');
    });

    // Hero Slides Management
    Route::prefix('dashboard/hero-slides')->name('dashboard.hero-slides.')->group(function () {
        Route::get('/', [HeroSlideController::class, 'index'])->name('index')->middleware('permission:view-hero-slides');
        Route::get('/create', [HeroSlideController::class, 'create'])->name('create')->middleware('permission:create-hero-slides');
        Route::post('/', [HeroSlideController::class, 'store'])->name('store')->middleware('permission:create-hero-slides');
        Route::get('/{encryptedId}/edit', [HeroSlideController::class, 'edit'])->name('edit')->middleware('permission:edit-hero-slides');
        Route::put('/{encryptedId}', [HeroSlideController::class, 'update'])->name('update')->middleware('permission:edit-hero-slides');
        Route::delete('/{encryptedId}', [HeroSlideController::class, 'destroy'])->name('destroy')->middleware('permission:delete-hero-slides');
    });

    // Promo Banners Management
    Route::prefix('dashboard/promo-banners')->name('dashboard.promo-banners.')->group(function () {
        Route::get('/', [PromoBannerController::class, 'index'])->name('index')->middleware('permission:view-promo-banners');
        Route::get('/create', [PromoBannerController::class, 'create'])->name('create')->middleware('permission:create-promo-banners');
        Route::post('/', [PromoBannerController::class, 'store'])->name('store')->middleware('permission:create-promo-banners');
        Route::get('/{encryptedId}/edit', [PromoBannerController::class, 'edit'])->name('edit')->middleware('permission:edit-promo-banners');
        Route::put('/{encryptedId}', [PromoBannerController::class, 'update'])->name('update')->middleware('permission:edit-promo-banners');
        Route::delete('/{encryptedId}', [PromoBannerController::class, 'destroy'])->name('destroy')->middleware('permission:delete-promo-banners');
    });

    // Home Introduction Management
    Route::prefix('dashboard/home-introductions')->name('dashboard.home-introductions.')->group(function () {
        Route::get('/', [HomeIntroductionController::class, 'index'])->name('index')->middleware('permission:view-home-introduction');
        Route::get('/create', [HomeIntroductionController::class, 'create'])->name('create')->middleware('permission:create-home-introduction');
        Route::post('/', [HomeIntroductionController::class, 'store'])->name('store')->middleware('permission:create-home-introduction');
        Route::get('/{encryptedId}/edit', [HomeIntroductionController::class, 'edit'])->name('edit')->middleware('permission:edit-home-introduction');
        Route::put('/{encryptedId}', [HomeIntroductionController::class, 'update'])->name('update')->middleware('permission:edit-home-introduction');
        Route::delete('/{encryptedId}', [HomeIntroductionController::class, 'destroy'])->name('destroy')->middleware('permission:delete-home-introduction');
    });

    // Office Locations Management
    Route::prefix('dashboard/office-locations')->name('dashboard.office-locations.')->group(function () {
        Route::get('/', [OfficeLocationController::class, 'index'])->name('index')->middleware('permission:view-office-locations');
        Route::get('/create', [OfficeLocationController::class, 'create'])->name('create')->middleware('permission:create-office-locations');
        Route::post('/', [OfficeLocationController::class, 'store'])->name('store')->middleware('permission:create-office-locations');
        Route::get('/{encryptedId}/edit', [OfficeLocationController::class, 'edit'])->name('edit')->middleware('permission:edit-office-locations');
        Route::put('/{encryptedId}', [OfficeLocationController::class, 'update'])->name('update')->middleware('permission:edit-office-locations');
        Route::delete('/{encryptedId}', [OfficeLocationController::class, 'destroy'])->name('destroy')->middleware('permission:delete-office-locations');
    });

    // Gallery Categories Management
    Route::prefix('dashboard/gallery-categories')->name('dashboard.gallery-categories.')->group(function () {
        Route::get('/', [GalleryCategoryController::class, 'index'])->name('index')->middleware('permission:view-gallery-categories');
        Route::get('/create', [GalleryCategoryController::class, 'create'])->name('create')->middleware('permission:create-gallery-categories');
        Route::post('/', [GalleryCategoryController::class, 'store'])->name('store')->middleware('permission:create-gallery-categories');
        Route::get('/{encryptedId}/edit', [GalleryCategoryController::class, 'edit'])->name('edit')->middleware('permission:edit-gallery-categories');
        Route::put('/{encryptedId}', [GalleryCategoryController::class, 'update'])->name('update')->middleware('permission:edit-gallery-categories');
        Route::post('/{encryptedId}/toggle-status', [GalleryCategoryController::class, 'toggleStatus'])->name('toggle-status')->middleware('permission:edit-gallery-categories');
        Route::delete('/{encryptedId}', [GalleryCategoryController::class, 'destroy'])->name('destroy')->middleware('permission:delete-gallery-categories');
    });

    // Gallery Management
    Route::prefix('dashboard/galleries')->name('dashboard.galleries.')->group(function () {
        Route::get('/', [GalleryController::class, 'index'])->name('index')->middleware('permission:view-galleries');
        Route::get('/create', [GalleryController::class, 'create'])->name('create')->middleware('permission:create-galleries');
        Route::post('/', [GalleryController::class, 'store'])->name('store')->middleware('permission:create-galleries');
        Route::post('/bulk-assign-category', [GalleryController::class, 'bulkAssignCategory'])->name('bulk-assign')->middleware('permission:edit-galleries');
        Route::get('/{encryptedId}/edit', [GalleryController::class, 'edit'])->name('edit')->middleware('permission:edit-galleries');
        Route::put('/{encryptedId}', [GalleryController::class, 'update'])->name('update')->middleware('permission:edit-galleries');
        Route::post('/{encryptedId}/toggle-status', [GalleryController::class, 'toggleStatus'])->name('toggle-status')->middleware('permission:edit-galleries');
        Route::delete('/{encryptedId}', [GalleryController::class, 'destroy'])->name('destroy')->middleware('permission:delete-galleries');
    });

    // Certificate Categories Management
    Route::prefix('dashboard/certificate-categories')->name('dashboard.certificate-categories.')->group(function () {
        Route::get('/', [CertificateCategoryController::class, 'index'])->name('index')->middleware('permission:view-certificate-categories');
        Route::get('/create', [CertificateCategoryController::class, 'create'])->name('create')->middleware('permission:create-certificate-categories');
        Route::post('/', [CertificateCategoryController::class, 'store'])->name('store')->middleware('permission:create-certificate-categories');
        Route::get('/{encryptedId}/edit', [CertificateCategoryController::class, 'edit'])->name('edit')->middleware('permission:edit-certificate-categories');
        Route::put('/{encryptedId}', [CertificateCategoryController::class, 'update'])->name('update')->middleware('permission:edit-certificate-categories');
        Route::delete('/{encryptedId}', [CertificateCategoryController::class, 'destroy'])->name('destroy')->middleware('permission:delete-certificate-categories');
    });

    // Certificate Management
    Route::prefix('dashboard/certificates')->name('dashboard.certificates.')->group(function () {
        Route::get('/', [CertificateController::class, 'index'])->name('index')->middleware('permission:view-certificates');
        Route::get('/create', [CertificateController::class, 'create'])->name('create')->middleware('permission:create-certificates');
        Route::post('/', [CertificateController::class, 'store'])->name('store')->middleware('permission:create-certificates');
        Route::get('/{encryptedId}/edit', [CertificateController::class, 'edit'])->name('edit')->middleware('permission:edit-certificates');
        Route::put('/{encryptedId}', [CertificateController::class, 'update'])->name('update')->middleware('permission:edit-certificates');
        Route::delete('/{encryptedId}', [CertificateController::class, 'destroy'])->name('destroy')->middleware('permission:delete-certificates');
    });

    // Contact Barcodes Management (QR WhatsApp)
    Route::prefix('dashboard/contact-barcodes')->name('dashboard.contact-barcodes.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Dashboard\ContactBarcodeController::class, 'edit'])->name('edit');
        Route::put('/', [\App\Http\Controllers\Dashboard\ContactBarcodeController::class, 'update'])->name('update');
    });

    // Contact Submissions Management
    Route::prefix('dashboard/contact-submissions')->name('dashboard.contact-submissions.')->group(function () {
        Route::get('/', [ContactSubmissionController::class, 'index'])->name('index')->middleware('permission:view-contact-submissions');
        Route::get('/{contactSubmission}', [ContactSubmissionController::class, 'show'])->name('show')->middleware('permission:view-contact-submissions');
        Route::patch('/{contactSubmission}/status', [ContactSubmissionController::class, 'updateStatus'])->name('update-status')->middleware('permission:respond-contact-submissions');
        Route::delete('/{contactSubmission}', [ContactSubmissionController::class, 'destroy'])->name('destroy')->middleware('permission:delete-contact-submissions');
        Route::post('/bulk-delete', [ContactSubmissionController::class, 'bulkDelete'])->name('bulk-delete')->middleware('permission:delete-contact-submissions');
    });

    // ============= RBAC Management =============
    // Permissions Management (View Only)
    Route::prefix('dashboard/rbac/permissions')->name('dashboard.rbac.permissions.')->group(function () {
        Route::get('/', [PermissionController::class, 'index'])->name('index')->middleware('permission:view-permissions');
    });

    // Roles Management
    Route::prefix('dashboard/rbac/roles')->name('dashboard.rbac.roles.')->group(function () {
        Route::get('/', [RoleController::class, 'index'])->name('index')->middleware('permission:view-roles');
        Route::get('/create', [RoleController::class, 'create'])->name('create')->middleware('permission:create-roles');
        Route::post('/', [RoleController::class, 'store'])->name('store')->middleware('permission:create-roles');
        Route::get('/{role}/edit', [RoleController::class, 'edit'])->name('edit')->middleware('permission:edit-roles');
        Route::put('/{role}', [RoleController::class, 'update'])->name('update')->middleware('permission:edit-roles');
        Route::delete('/{role}', [RoleController::class, 'destroy'])->name('destroy')->middleware('permission:delete-roles');
    });

    // Users Role Assignment
    Route::prefix('dashboard/rbac/users')->name('dashboard.rbac.users.')->group(function () {
        Route::get('/', [UserRoleController::class, 'index'])->name('index')->middleware('permission:view-user-roles');
        Route::get('/{user}/edit', [UserRoleController::class, 'edit'])->name('edit')->middleware('permission:edit-user-roles');
        Route::put('/{user}', [UserRoleController::class, 'update'])->name('update')->middleware('permission:edit-user-roles');
        Route::post('/{user}/assign-role', [UserRoleController::class, 'assignRole'])->name('assign-role')->middleware('permission:edit-user-roles');
        Route::post('/{user}/remove-role', [UserRoleController::class, 'removeRole'])->name('remove-role')->middleware('permission:edit-user-roles');
    });

    // Users Management (CRUD)
    Route::prefix('dashboard/rbac/user-management')->name('dashboard.rbac.user-management.')->group(function () {
        Route::get('/', [UserManagementController::class, 'index'])->name('index')->middleware('permission:view-users');
        Route::get('/create', [UserManagementController::class, 'create'])->name('create')->middleware('permission:create-users');
        Route::post('/', [UserManagementController::class, 'store'])->name('store')->middleware('permission:create-users');
        Route::get('/{user}/edit', [UserManagementController::class, 'edit'])->name('edit')->middleware('permission:edit-users');
        Route::put('/{user}', [UserManagementController::class, 'update'])->name('update')->middleware('permission:edit-users');
        Route::put('/{user}/password', [UserManagementController::class, 'updatePassword'])->name('password')->middleware('permission:edit-users');
        Route::delete('/{user}', [UserManagementController::class, 'destroy'])->name('destroy')->middleware('permission:delete-users');
    });

    // Visi Academy Management (Classes, Materials, Enrollments, Certificates, Affiliates, Settings)
    Route::prefix('dashboard/trainings')->name('dashboard.trainings.')->group(function () {
        // Enrollments & Verification
        Route::get('/', [TrainingManagementController::class, 'index'])->name('index');
        Route::get('/export', [TrainingManagementController::class, 'exportEnrollments'])->name('export');
        Route::get('/{id}/payment-proof', [TrainingManagementController::class, 'viewPaymentProof'])->name('payment-proof');
        Route::post('/{id}/approve', [TrainingManagementController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [TrainingManagementController::class, 'reject'])->name('reject');
        Route::post('/{id}/complete', [TrainingManagementController::class, 'complete'])->name('complete');
        Route::post('/{id}/revert-active', [TrainingManagementController::class, 'revertActive'])->name('revert-active');

        // Classes Management (CRUD)
        Route::get('/classes', [TrainingManagementController::class, 'classesIndex'])->name('classes');
        Route::post('/classes', [TrainingManagementController::class, 'classesStore'])->name('classes.store');
        Route::put('/classes/{id}', [TrainingManagementController::class, 'classesUpdate'])->name('classes.update');
        Route::delete('/classes/{id}', [TrainingManagementController::class, 'classesDestroy'])->name('classes.destroy');
        Route::post('/classes/{id}/toggle', [TrainingManagementController::class, 'classesToggleActive'])->name('classes.toggle');

        // Class Materials (PDF / Video / Links)
        Route::get('/classes/{classId}/materials', [TrainingManagementController::class, 'materialsIndex'])->name('materials');
        Route::post('/classes/{classId}/materials', [TrainingManagementController::class, 'materialsStore'])->name('materials.store');
        Route::delete('/classes/{classId}/materials/{materialId}', [TrainingManagementController::class, 'materialsDestroy'])->name('materials.destroy');

        // Attendance Management (Per Event + CSV Import/Export + Print)
        Route::get('/attendances', [TrainingAttendanceController::class, 'index'])->name('attendances.index');
        Route::post('/attendances/{classId}/sessions', [TrainingAttendanceController::class, 'storeSessions'])->name('attendances.sessions.store');
        Route::put('/attendances/{classId}/sessions/{sessionId}', [TrainingAttendanceController::class, 'updateSession'])->name('attendances.sessions.update');
        Route::delete('/attendances/{classId}/sessions/{sessionId}', [TrainingAttendanceController::class, 'destroySession'])->name('attendances.sessions.destroy');
        Route::put('/attendances/{classId}/participants', [TrainingAttendanceController::class, 'updateParticipant'])->name('attendances.participants.update');
        Route::delete('/attendances/{classId}/participants', [TrainingAttendanceController::class, 'destroyParticipant'])->name('attendances.participants.destroy');
        Route::post('/attendances/{classId}/toggle', [TrainingAttendanceController::class, 'toggleAttendance'])->name('attendances.toggle');
        Route::get('/attendances/{classId}/template', [TrainingAttendanceController::class, 'downloadTemplate'])->name('attendances.template');
        Route::post('/attendances/{classId}/import', [TrainingAttendanceController::class, 'importCsv'])->name('attendances.import');
        Route::get('/attendances/{classId}/export', [TrainingAttendanceController::class, 'exportCsv'])->name('attendances.export');
        Route::get('/attendances/{classId}/print', [TrainingAttendanceController::class, 'printView'])->name('attendances.print');

        // Certificates List & PDF Upload
        Route::get('/certificates', [TrainingManagementController::class, 'certificatesIndex'])->name('certificates');
        Route::post('/certificates/{id}/upload-pdf', [TrainingManagementController::class, 'uploadCertificatePdf'])->name('certificates.upload-pdf');
        Route::get('/certificates/{id}/download', [TrainingManagementController::class, 'downloadCertificate'])->name('certificates.download');

        // Affiliates & Withdrawals
        Route::get('/affiliates', [TrainingManagementController::class, 'affiliatesIndex'])->name('affiliates');
        Route::post('/affiliates/withdrawals/{id}/approve', [TrainingManagementController::class, 'approveWithdrawal'])->name('withdrawals.approve');
        Route::post('/affiliates/withdrawals/{id}/reject', [TrainingManagementController::class, 'rejectWithdrawal'])->name('withdrawals.reject');

        // Academy Settings
        Route::get('/settings', [TrainingManagementController::class, 'settingsIndex'])->name('settings');
        Route::post('/settings', [TrainingManagementController::class, 'settingsUpdate'])->name('settings.update');
    });
});
