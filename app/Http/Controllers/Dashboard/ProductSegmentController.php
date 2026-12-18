<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ProductContent;
use App\Models\ProductInstallation;
use App\Models\ProductSegment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductSegmentController extends Controller
{
    public function edit(string $slug = 'rsia'): View
    {
        if (!ProductSegment::isValidSlug($slug)) {
            $slug = 'rsia';
        }

        $config = ProductSegment::getConfig($slug);
        $allSegments = ProductSegment::allMeta();
        $allProducts = ProductContent::with('category')
            ->orderBy('name')
            ->get(['id', 'name', 'brand', 'sku', 'thumbnail', 'product_category_content_id']);

        try {
            $allInstallations = ProductInstallation::active()->ordered()->get();
        } catch (\Throwable $e) {
            $allInstallations = collect();
        }

        return view('dashboard.product-segments.edit', compact('slug', 'config', 'allSegments', 'allProducts', 'allInstallations'));
    }

    public function update(Request $request, string $slug): RedirectResponse
    {
        if (!ProductSegment::isValidSlug($slug)) {
            abort(404);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'subtitle' => 'required|string|max:1000',
            'service_title' => 'nullable|string|max:255',
            'service_points_text' => 'nullable|string|max:5000',
            'installation_title' => 'nullable|string|max:255',
            'installation_subtitle' => 'nullable|string|max:1000',
            'bus_station_title' => 'nullable|string|max:255',
            'bus_station_subtitle' => 'nullable|string|max:1000',
            'existing_bus_station_photos' => 'nullable|array',
            'existing_bus_station_photos.*.image' => 'required|string|max:500',
            'existing_bus_station_photos.*.caption' => 'nullable|string|max:255',
            'delete_bus_station_photos' => 'nullable|array',
            'bus_station_files.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'bus_station_captions' => 'nullable|array',
            'product_ids' => 'nullable|array',
            'product_ids.*' => 'integer',
            'installation_ids' => 'nullable|array',
            'installation_ids.*' => 'integer',
            'existing_flyers' => 'nullable|array',
            'existing_flyers.*.image' => 'required|string|max:500',
            'existing_flyers.*.title' => 'nullable|string|max:255',
            'existing_flyers.*.description' => 'nullable|string|max:1000',
            'delete_flyers' => 'nullable|array',
            'flyer_files.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'flyer_titles' => 'nullable|array',
            'flyer_descriptions' => 'nullable|array',
            'existing_installations' => 'nullable|array',
            'existing_installations.*.image' => 'required|string|max:500',
            'existing_installations.*.caption' => 'nullable|string|max:255',
            'delete_installations' => 'nullable|array',
            'installation_files.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'installation_captions' => 'nullable|array',
        ]);

        $current = ProductSegment::getConfig($slug);

        // Process Flyers (1080x1350 / 4:5)
        $deleteFlyerIndices = array_map('intval', $request->input('delete_flyers', []));
        $currentFlyers = $current['flyers'] ?? [];

        foreach ($deleteFlyerIndices as $delIdx) {
            $oldUrl = $currentFlyers[$delIdx]['image'] ?? '';
            if (str_starts_with($oldUrl, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $oldUrl));
            }
        }

        $flyers = [];
        foreach ($request->input('existing_flyers', []) as $index => $item) {
            if (in_array((int) $index, $deleteFlyerIndices, true)) {
                continue;
            }
            if (!empty($item['image'])) {
                $flyers[] = [
                    'image' => $item['image'],
                    'title' => trim((string) ($item['title'] ?? '')),
                    'description' => trim((string) ($item['description'] ?? '')),
                ];
            }
        }

        if ($request->hasFile('flyer_files')) {
            $flyerTitles = $request->input('flyer_titles', []);
            $flyerDescs = $request->input('flyer_descriptions', []);
            foreach ($request->file('flyer_files') as $idx => $file) {
                if ($file) {
                    $path = $file->store("product-segments/{$slug}/flyers", 'public');
                    $flyers[] = [
                        'image' => Storage::url($path),
                        'title' => trim((string) ($flyerTitles[$idx] ?? '')) ?: ('Flyer ' . strtoupper($slug)),
                        'description' => trim((string) ($flyerDescs[$idx] ?? '')),
                    ];
                }
            }
        }

        // Process Service points (text-only, one per line)
        $servicePoints = array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($validated['service_points_text'] ?? '')) ?: []),
            fn ($line) => $line !== ''
        ));

        $deleteIndices = array_map('intval', $request->input('delete_installations', []));
        $currentInst = $current['installations'] ?? [];

        foreach ($deleteIndices as $delIdx) {
            $oldUrl = $currentInst[$delIdx]['image'] ?? '';
            if (str_starts_with($oldUrl, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $oldUrl));
            }
        }

        $installations = [];
        foreach ($request->input('existing_installations', []) as $index => $item) {
            if (in_array((int) $index, $deleteIndices, true)) {
                continue;
            }
            if (!empty($item['image'])) {
                $installations[] = [
                    'image' => $item['image'],
                    'caption' => trim((string) ($item['caption'] ?? '')),
                ];
            }
        }

        if ($request->hasFile('installation_files')) {
            $captions = $request->input('installation_captions', []);
            $label = strtoupper($slug);
            foreach ($request->file('installation_files') as $idx => $file) {
                if ($file) {
                    $path = $file->store("product-segments/{$slug}/installations", 'public');
                    $installations[] = [
                        'image' => Storage::url($path),
                        'caption' => trim((string) ($captions[$idx] ?? '')) ?: "Dokumentasi Instalasi {$label}",
                    ];
                }
            }
        }

        // Process Bus Station photos (Klinik Package)
        $deleteBusIndices = array_map('intval', $request->input('delete_bus_station_photos', []));
        $currentBusPhotos = $current['bus_station_photos'] ?? [];

        foreach ($deleteBusIndices as $delIdx) {
            $oldUrl = $currentBusPhotos[$delIdx]['image'] ?? '';
            if (str_starts_with($oldUrl, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $oldUrl));
            }
        }

        $busStationPhotos = [];
        foreach ($request->input('existing_bus_station_photos', []) as $index => $item) {
            if (in_array((int) $index, $deleteBusIndices, true)) {
                continue;
            }
            if (!empty($item['image'])) {
                $busStationPhotos[] = [
                    'image' => $item['image'],
                    'caption' => trim((string) ($item['caption'] ?? '')),
                ];
            }
        }

        if ($request->hasFile('bus_station_files')) {
            $busCaptions = $request->input('bus_station_captions', []);
            foreach ($request->file('bus_station_files') as $idx => $file) {
                if ($file) {
                    $path = $file->store("product-segments/{$slug}/bus-station", 'public');
                    $busStationPhotos[] = [
                        'image' => Storage::url($path),
                        'caption' => trim((string) ($busCaptions[$idx] ?? '')) ?: 'Dokumentasi Instalasi Bus Station',
                    ];
                }
            }
        }

        $defaults = ProductSegment::defaultConfig($slug);
        ProductSegment::saveConfig($slug, [
            'slug' => $slug,
            'label' => $defaults['label'],
            'badge' => $defaults['badge'],
            'title' => trim($validated['title']),
            'tagline' => trim((string) ($validated['tagline'] ?? '')),
            'subtitle' => trim($validated['subtitle']),
            'flyers' => $flyers,
            'service_title' => trim((string) ($validated['service_title'] ?? '')) ?: $defaults['service_title'],
            'service_points' => $servicePoints,
            'installation_title' => trim((string) ($validated['installation_title'] ?? '')) ?: $defaults['installation_title'],
            'installation_subtitle' => trim((string) ($validated['installation_subtitle'] ?? '')) ?: $defaults['installation_subtitle'],
            'bus_station_title' => trim((string) ($validated['bus_station_title'] ?? '')) ?: $defaults['bus_station_title'],
            'bus_station_subtitle' => trim((string) ($validated['bus_station_subtitle'] ?? '')) ?: $defaults['bus_station_subtitle'],
            'bus_station_photos' => $slug === 'klinik' ? $busStationPhotos : ($current['bus_station_photos'] ?? []),
            'product_ids' => array_values(array_unique(array_map('intval', $validated['product_ids'] ?? []))),
            'installation_ids' => array_values(array_unique(array_map('intval', $validated['installation_ids'] ?? []))),
            'installations' => $installations,
        ]);

        return redirect()
            ->route('dashboard.product-segments.edit', $slug)
            ->with('success', "{$defaults['label']} berhasil diperbarui!");
    }
}
