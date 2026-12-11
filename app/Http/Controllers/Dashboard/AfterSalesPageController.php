<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AfterSalesPage;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AfterSalesPageController extends Controller
{
    public function edit(): View
    {
        $config = AfterSalesPage::getConfig();

        try {
            $teamMembers = Team::active()->ordered()->get()->map(fn (Team $m) => [
                'id' => $m->id,
                'name' => $m->name,
                'position' => $m->position,
                'photo' => $m->image_url ?? '',
            ])->values()->all();
        } catch (\Throwable $e) {
            $teamMembers = [];
        }

        return view('dashboard.after-sales.edit', compact('config', 'teamMembers'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hero_title' => 'required|string|max:255',
            'hero_subtitle' => 'required|string|max:1000',
            'contact_email' => 'required|email|max:255',
            'contact_whatsapp' => 'required|string|max:50',
            'contact_phone' => 'nullable|string|max:50',
            'services' => 'required|array|min:1',
            'services.*.title' => 'required|string|max:255',
            'services.*.description' => 'required|string|max:2000',
            'services.*.image' => 'nullable|string|max:500',
            'services.*.remove_image' => 'nullable|boolean',
            'service_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'addresses' => 'nullable|array',
            'addresses.*.label' => 'required|string|max:255',
            'addresses.*.detail' => 'nullable|string|max:500',
            'existing_gallery' => 'nullable|array',
            'existing_gallery.*.image' => 'required|string|max:500',
            'existing_gallery.*.caption' => 'nullable|string|max:255',
            'delete_gallery_images' => 'nullable|array',
            'gallery_files.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'gallery_captions' => 'nullable|array',
            'existing_warehouse_gallery' => 'nullable|array',
            'existing_warehouse_gallery.*.image' => 'required|string|max:500',
            'existing_warehouse_gallery.*.caption' => 'nullable|string|max:255',
            'delete_warehouse_gallery_images' => 'nullable|array',
            'warehouse_gallery_files.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'warehouse_gallery_captions' => 'nullable|array',
            'technicians' => 'nullable|array',
            'technicians.*.name' => 'required|string|max:255',
            'technicians.*.title' => 'required|string|max:255',
            'technicians.*.photo' => 'nullable|string|max:500',
            'technicians.*.remove_photo' => 'nullable|boolean',
            'technician_photos.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $currentConfig = AfterSalesPage::getConfig();

        // Delete removed /storage/ files using original indices from current config
        $deleteIndices = array_map('intval', $request->input('delete_gallery_images', []));
        $currentGallery = $currentConfig['gallery'] ?? [];
        foreach ($deleteIndices as $delIdx) {
            $oldUrl = $currentGallery[$delIdx]['image'] ?? '';
            if (str_starts_with($oldUrl, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $oldUrl));
            }
        }

        // Keep remaining existing gallery items (with edited captions)
        $existingInput = $request->input('existing_gallery', []);
        $gallery = [];

        foreach ($existingInput as $index => $item) {
            if (in_array((int) $index, $deleteIndices, true)) {
                continue;
            }
            if (!empty($item['image'])) {
                $gallery[] = [
                    'image' => $item['image'],
                    'caption' => $item['caption'] ?? '',
                ];
            }
        }

        // Append newly uploaded gallery photos
        if ($request->hasFile('gallery_files')) {
            $newCaptions = $request->input('gallery_captions', []);
            foreach ($request->file('gallery_files') as $idx => $file) {
                if ($file) {
                    $path = $file->store('after-sales/gallery', 'public');
                    $gallery[] = [
                        'image' => Storage::url($path),
                        'caption' => trim((string) ($newCaptions[$idx] ?? '')) ?: 'Dokumentasi Service',
                    ];
                }
            }
        }

        // Warehouse gallery: delete removed /storage/ files
        $deleteWarehouseIndices = array_map('intval', $request->input('delete_warehouse_gallery_images', []));
        $currentWarehouseGallery = $currentConfig['warehouse_gallery'] ?? [];
        foreach ($deleteWarehouseIndices as $delIdx) {
            $oldUrl = $currentWarehouseGallery[$delIdx]['image'] ?? '';
            if (str_starts_with($oldUrl, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $oldUrl));
            }
        }

        // Keep remaining existing warehouse gallery items
        $existingWarehouseInput = $request->input('existing_warehouse_gallery', []);
        $warehouseGallery = [];
        foreach ($existingWarehouseInput as $index => $item) {
            if (in_array((int) $index, $deleteWarehouseIndices, true)) {
                continue;
            }
            if (!empty($item['image'])) {
                $warehouseGallery[] = [
                    'image' => $item['image'],
                    'caption' => $item['caption'] ?? '',
                ];
            }
        }

        // Append newly uploaded warehouse gallery photos
        if ($request->hasFile('warehouse_gallery_files')) {
            $newWarehouseCaptions = $request->input('warehouse_gallery_captions', []);
            foreach ($request->file('warehouse_gallery_files') as $idx => $file) {
                if ($file) {
                    $path = $file->store('after-sales/warehouse', 'public');
                    $warehouseGallery[] = [
                        'image' => Storage::url($path),
                        'caption' => trim((string) ($newWarehouseCaptions[$idx] ?? '')) ?: 'Dokumentasi Warehouse',
                    ];
                }
            }
        }

        $services = [];
        foreach ($validated['services'] as $idx => $s) {
            $imageUrl = trim((string) ($s['image'] ?? ''));

            if (!empty($s['remove_image'])) {
                if (str_starts_with($imageUrl, '/storage/')) {
                    Storage::disk('public')->delete(str_replace('/storage/', '', $imageUrl));
                }
                $imageUrl = '';
            }

            if ($request->hasFile("service_images.{$idx}")) {
                $file = $request->file("service_images.{$idx}");
                $path = $file->store('after-sales/services', 'public');
                if (str_starts_with($imageUrl, '/storage/')) {
                    Storage::disk('public')->delete(str_replace('/storage/', '', $imageUrl));
                }
                $imageUrl = Storage::url($path);
            }

            $services[] = [
                'title' => trim($s['title']),
                'description' => trim($s['description']),
                'image' => $imageUrl,
            ];
        }

        $addresses = array_values(array_filter(array_map(fn ($a) => [
            'label' => trim($a['label'] ?? ''),
            'detail' => trim($a['detail'] ?? ''),
        ], $validated['addresses'] ?? []), fn ($a) => $a['label'] !== ''));

        $technicians = [];
        foreach (($validated['technicians'] ?? []) as $idx => $tech) {
            $photoUrl = trim((string) ($tech['photo'] ?? ''));

            if (!empty($tech['remove_photo'])) {
                if (str_starts_with($photoUrl, '/storage/')) {
                    Storage::disk('public')->delete(str_replace('/storage/', '', $photoUrl));
                }
                $photoUrl = '';
            }

            if ($request->hasFile("technician_photos.{$idx}")) {
                $file = $request->file("technician_photos.{$idx}");
                $path = $file->store('after-sales/technicians', 'public');
                if (str_starts_with($photoUrl, '/storage/')) {
                    Storage::disk('public')->delete(str_replace('/storage/', '', $photoUrl));
                }
                $photoUrl = Storage::url($path);
            }

            $technicians[] = [
                'name' => trim($tech['name']),
                'title' => trim($tech['title']),
                'photo' => $photoUrl,
            ];
        }

        AfterSalesPage::saveConfig([
            'hero_title' => trim($validated['hero_title']),
            'hero_subtitle' => trim($validated['hero_subtitle']),
            'contact_email' => trim($validated['contact_email']),
            'contact_whatsapp' => trim($validated['contact_whatsapp']),
            'contact_phone' => trim((string) ($validated['contact_phone'] ?? '')),
            'services' => $services,
            'addresses' => $addresses,
            'gallery' => $gallery,
            'warehouse_gallery' => $warehouseGallery,
            'technicians' => $technicians,
        ]);

        return redirect()
            ->route('dashboard.after-sales.edit')
            ->with('success', 'Halaman Service berhasil diperbarui!');
    }
}
