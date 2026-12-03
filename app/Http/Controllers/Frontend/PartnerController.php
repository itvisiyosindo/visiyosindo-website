<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\CompanyInfo;
use App\Models\MapMarker;
use App\Models\Partner;
use Illuminate\View\View;

class PartnerController extends Controller
{
    /**
     * Display our partners page
     */
    public function index(): View
    {
        $partners = Partner::active()
            ->where('name', 'not like', '%jpi%')
            ->orderBy('display_order', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        $clients = Client::active()
            ->where('name', 'not like', '%jpi%')
            ->orderBy('display_order', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        // Split partners into 4 rows for marquee
        $partnersChunked = $partners->chunk(ceil($partners->count() / 4));

        $companyInfo = CompanyInfo::getInfo();

        $mapMarkers = MapMarker::active()
            ->orderBy('display_order')
            ->orderBy('city')
            ->get()
            ->map(function ($marker) {
                return [
                    'name' => $marker->name,
                    'city' => $marker->city,
                    'type' => $marker->type,
                    'lat' => (float) $marker->latitude,
                    'lng' => (float) $marker->longitude,
                    'description' => $marker->description,
                ];
            });

        $markerCounts = [
            'hospital' => $mapMarkers->where('type', 'hospital')->count(),
            'clinic' => $mapMarkers->where('type', 'clinic')->count(),
            'lab' => $mapMarkers->where('type', 'lab')->count(),
        ];

        return view('pages.our-partners', compact('partners', 'partnersChunked', 'clients', 'companyInfo', 'mapMarkers', 'markerCounts'));
    }
}
