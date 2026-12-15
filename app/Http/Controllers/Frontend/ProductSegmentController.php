<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ProductContent;
use App\Models\ProductSegment;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductSegmentController extends Controller
{
    public function show(string $slug): View|RedirectResponse
    {
        // Legacy MCU route redirects cleanly into Klinik Package (MCU, Mobile Station MCU)
        if ($slug === 'mcu') {
            return redirect()->route('products.segment', 'klinik', 301);
        }

        if ($slug === 'special-offers') {
            return redirect()->route('products.special-offers', [], 301);
        }

        if (!ProductSegment::isValidSlug($slug)) {
            abort(404);
        }

        $config = ProductSegment::getConfig($slug);
        $products = ProductSegment::getProducts($slug);
        $selectedInstallations = ProductSegment::getSelectedInstallations($slug);
        $allSegments = ProductSegment::packageMeta();

        return view('pages.product-segment', compact('slug', 'config', 'products', 'selectedInstallations', 'allSegments'));
    }

    public function specialOffers(): View
    {
        $config = ProductSegment::getConfig('special-offers');
        $flyers = array_values($config['flyers'] ?? []);

        if (empty($flyers)) {
            $flyers = [
                [
                    'image' => url('/assets/images/flyers/bundling-alerio-cr-prima.jpg'),
                    'title' => 'Penawaran Bundling Terbatas: Alerio Smart 4000 + CR Prima',
                    'description' => 'Paket Imaging Lengkap dengan Jaminan Harga Paling Murah Se-Indonesia. Unit 100% baru, garansi 1 tahun, free ongkir Jawa & Sumatera.',
                ],
                [
                    'image' => url('/assets/images/deals/deal-1.jpg?v=20261203'),
                    'title' => 'Backsaver Vest & Skirt Apron',
                    'description' => 'Penawaran spesial perlengkapan proteksi radiasi.',
                ],
                [
                    'image' => url('/assets/images/deals/deal-2.jpg?v=20261203'),
                    'title' => 'Dental Apron & Coat Apron',
                    'description' => 'Penawaran spesial apron proteksi radiasi untuk klinik & dental.',
                ],
                [
                    'image' => url('/assets/images/deals/deal-3.jpg?v=20261203'),
                    'title' => 'Fit Over & Front Side',
                    'description' => 'Penawaran spesial pelindung mata & proteksi radiasi.',
                ],
            ];
        }

        $promoProducts = ProductContent::with('category')
            ->where('is_promo', true)
            ->orderBy('created_at', 'desc')
            ->get();

        $selectedInstallations = ProductSegment::getSelectedInstallations('special-offers');
        $allSegments = ProductSegment::packageMeta();

        return view('pages.special-offers', compact('config', 'flyers', 'promoProducts', 'selectedInstallations', 'allSegments'));
    }
}
