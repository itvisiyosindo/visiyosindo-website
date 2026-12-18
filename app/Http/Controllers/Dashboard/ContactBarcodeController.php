<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ContactBarcode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ContactBarcodeController extends Controller
{
    public function edit(): View
    {
        $slots = ContactBarcode::allSlots();
        return view('dashboard.contact-barcodes.edit', compact('slots'));
    }

    public function update(Request $request): RedirectResponse
    {
        $definitions = ContactBarcode::slotDefinitions();
        $current = ContactBarcode::allSlots();

        $rules = [];
        foreach (array_keys($definitions) as $key) {
            $rules["slots.{$key}.badge"] = 'nullable|string|max:80';
            $rules["slots.{$key}.title"] = 'nullable|string|max:120';
            $rules["slots.{$key}.description"] = 'nullable|string|max:500';
            $rules["slots.{$key}.button_text"] = 'nullable|string|max:60';
            $rules["slots.{$key}.whatsapp"] = 'nullable|string|max:255';
            $rules["slots.{$key}.is_active"] = 'nullable|boolean';
            $rules["slots.{$key}.remove_image"] = 'nullable|boolean';
            $rules["barcode_files.{$key}"] = 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120';
        }

        $request->validate($rules);

        $updated = [];
        foreach ($definitions as $key => $def) {
            $input = (array) $request->input("slots.{$key}", []);
            $existingImage = (string) ($current[$key]['image'] ?? '');
            $imageUrl = $existingImage;

            if (!empty($input['remove_image']) && $existingImage !== '') {
                if (str_starts_with($existingImage, '/storage/')) {
                    Storage::disk('public')->delete(str_replace('/storage/', '', $existingImage));
                }
                $imageUrl = '';
            }

            if ($request->hasFile("barcode_files.{$key}")) {
                if ($existingImage !== '' && str_starts_with($existingImage, '/storage/')) {
                    Storage::disk('public')->delete(str_replace('/storage/', '', $existingImage));
                }
                $path = $request->file("barcode_files.{$key}")->store("contact-barcodes/{$key}", 'public');
                $imageUrl = Storage::url($path);
            }

            $updated[$key] = [
                'badge' => trim((string) ($input['badge'] ?? $def['badge'])),
                'title' => trim((string) ($input['title'] ?? $def['title'])),
                'description' => trim((string) ($input['description'] ?? '')),
                'button_text' => trim((string) ($input['button_text'] ?? 'Klik WA')) ?: 'Klik WA',
                'whatsapp' => trim((string) ($input['whatsapp'] ?? '')),
                'image' => $imageUrl,
                'is_active' => !empty($input['is_active']),
            ];
        }

        ContactBarcode::saveSlots($updated);

        return redirect()
            ->route('dashboard.contact-barcodes.edit')
            ->with('success', 'Pengaturan Barcode Kontak berhasil disimpan!');
    }
}
