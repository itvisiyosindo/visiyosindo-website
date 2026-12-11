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
            'subtitle' => 'required|string|max:1000',
            'installation_title' => 'nullable|string|max:255',
            'installation_subtitle' => 'nullable|string|max:1000',
            'product_ids' => 'nullable|array',
            'product_ids.*' => 'integer',
            'installation_ids' => 'nullable|array',
            'installation_ids.*' => 'integer',
            'existing_installations' => 'nullable|array',
            'existing_installations.*.image' => 'required|string|max:500',
            'existing_installations.*.caption' => 'nullable|string|max:255',
            'delete_installations' => 'nullable|array',
            'installation_files.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'installation_captions' => 'nullable|array',
        ]);

        $current = ProductSegment::getConfig($slug);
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

        $defaults = ProductSegment::defaultConfig($slug);
        ProductSegment::saveConfig($slug, [
            'slug' => $slug,
            'label' => $defaults['label'],
            'badge' => $defaults['badge'],
            'title' => trim($validated['title']),
            'subtitle' => trim($validated['subtitle']),
            'installation_title' => trim((string) ($validated['installation_title'] ?? '')) ?: $defaults['installation_title'],
            'installation_subtitle' => trim((string) ($validated['installation_subtitle'] ?? '')) ?: $defaults['installation_subtitle'],
            'product_ids' => array_values(array_unique(array_map('intval', $validated['product_ids'] ?? []))),
            'installation_ids' => array_values(array_unique(array_map('intval', $validated['installation_ids'] ?? []))),
            'installations' => $installations,
        ]);

        return redirect()
            ->route('dashboard.product-segments.edit', $slug)
            ->with('success', "Segmen Produk {$defaults['label']} berhasil diperbarui!");
    }
}
