<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ProductSegment;
use Illuminate\View\View;

class ProductSegmentController extends Controller
{
    public function show(string $slug): View
    {
        if (!ProductSegment::isValidSlug($slug)) {
            abort(404);
        }

        $config = ProductSegment::getConfig($slug);
        $products = ProductSegment::getProducts($slug);
        $selectedInstallations = ProductSegment::getSelectedInstallations($slug);
        $allSegments = ProductSegment::allMeta();

        return view('pages.product-segment', compact('slug', 'config', 'products', 'selectedInstallations', 'allSegments'));
    }
}
