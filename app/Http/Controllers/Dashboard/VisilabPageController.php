<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\VisilabPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class VisilabPageController extends Controller
{
    private function authorizeAccess(string $permission, ?string $slug = null): void
    {
        $user = Auth::user();
        if (!$user) {
            abort(403, 'Akses ditolak.');
        }

        if ($user->isAdmin() || $user->hasAllPermissions([$permission])) {
            return;
        }

        if ($user->isAcademyAdmin() || $user->isDirector()) {
            if ($slug === null || VisilabPage::isAcademyPage($slug)) {
                return;
            }
        }

        abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
    }

    /**
     * Display a listing of Visilab pages
     */
    public function index(): View
    {
        $this->authorizeAccess('view-visilab-pages');

        VisilabPage::ensureQualityAssuranceRename();
        VisilabPage::ensureEvaluasiTldExists();
        VisilabPage::ensureVisiAcademyPagesExist();

        $user = Auth::user();
        $query = VisilabPage::orderBy('name');
        if ($user && !$user->isAdmin() && !$user->hasAllPermissions(['view-visilab-pages']) && $user->isAcademyAdmin()) {
            $query->whereIn('slug', ['ppr', 'penyegaran-ppr', 'webinar-edukasi', 'membership-visilab', 'lab-xray']);
        }

        $pages = $query->get();
        
        return view('dashboard.visilab-pages.index', compact('pages'));
    }

    /**
     * Show the form for editing a Visilab page
     */
    public function edit(string $slug): View
    {
        $this->authorizeAccess('edit-visilab-pages', $slug);

        if ($slug === 'uji-kesesuaian') {
            VisilabPage::ensureQualityAssuranceRename();
        } elseif ($slug === 'evaluasi-tld') {
            VisilabPage::ensureEvaluasiTldExists();
        } elseif (VisilabPage::isAcademyPage($slug)) {
            VisilabPage::ensureVisiAcademyPagesExist();
        }

        $page = VisilabPage::where('slug', $slug)->firstOrFail();
        $introImageLimit = VisilabPage::introImageLimit($page->slug);
        $introImages = array_slice($page->intro_images ?? [], 0, $introImageLimit);

        while (count($introImages) < $introImageLimit) {
            $nextIdx = count($introImages);
            if ($page->slug === 'uji-kesesuaian' && $nextIdx === 3) {
                $introImages[] = ['url' => '/assets/images/flyers/dental-xray-coming-soon.jpg', 'label' => 'Radiografi Dental', 'badge' => 'Dental X-Ray'];
            } else {
                $introImages[] = ['url' => '', 'label' => '', 'badge' => ''];
            }
        }
        
        return view('dashboard.visilab-pages.edit', compact('page', 'introImages', 'introImageLimit'));
    }

    /**
     * Update the specified Visilab page
     */
    public function update(Request $request, string $slug): RedirectResponse
    {
        $this->authorizeAccess('edit-visilab-pages', $slug);

        $page = VisilabPage::where('slug', $slug)->firstOrFail();

        $isAcademyPage = VisilabPage::isAcademyPage($slug);
        $titleRule = $isAcademyPage ? 'nullable|string|max:255' : 'required|string|max:255';
        $descRule = $isAcademyPage ? 'nullable|string' : 'required|string';

        $rules = [
            'hero_title' => 'required|string|max:255',
            'hero_description' => 'required|string',
            'services_title' => $titleRule,
            'services_content' => 'nullable|array',
            'services_content.*.title' => 'required|string|max:255',
            'services_content.*.description' => 'required|string',
            'services_content.*.icon' => 'nullable|string|max:100',
            'services_content.*.features' => 'nullable|array',
            'services_content.*.color' => 'nullable|string|max:50',
            'process_title' => $titleRule,
            'process_steps' => 'nullable|array',
            'process_steps.*.id' => 'required|integer',
            'process_steps.*.title' => 'required|string|max:255',
            'process_steps.*.description' => 'required|string',
            'process_steps.*.detail' => 'nullable|string',
            'process_steps.*.color' => 'nullable|string|max:50',
            'cta_title' => $titleRule,
            'cta_description' => $descRule,
            'additional_data' => 'nullable|json',
            'is_active' => 'boolean',
            // Visi Academy file uploads (PPR, Penyegaran PPR, Webinar Edukasi, Lab X-Ray)
            'flyer_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'flyer_image_pku_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'gallery_images_files.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'gallery_captions' => 'nullable|array',
            'delete_gallery_images' => 'nullable|array',
            'equipment_images_files.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'equipment_captions' => 'nullable|array',
            'delete_equipment_images' => 'nullable|array',
            'advantages_text' => 'nullable|string|max:5000',
        ];

        $introImageLimit = VisilabPage::introImageLimit($slug);

        if (!$isAcademyPage) {
            $rules = array_merge($rules, [
                'intro_title' => 'required|string|max:255',
                'intro_description' => 'required|string',
                'intro_images' => ['required', 'array', 'size:' . $introImageLimit],
                'intro_images.*.url' => 'nullable|string',
                'intro_images.*.label' => 'required|string|max:255',
                'intro_images.*.badge' => 'required|string|max:100',
            ]);

            for ($i = 0; $i < $introImageLimit; $i++) {
                $rules["intro_image_file_{$i}"] = 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120';
            }
        }

        $validated = $request->validate($rules);

        if (!$isAcademyPage) {
            // Handle image uploads if new images are provided
            $introImages = [];
            foreach (array_slice($request->input('intro_images', []), 0, $introImageLimit) as $index => $imageData) {
                $imageUrl = $imageData['url'] ?? '';

                // If a new image file is uploaded for this slot
                if ($request->hasFile("intro_image_file_{$index}")) {
                    $file = $request->file("intro_image_file_{$index}");
                    $path = $file->store('visilab/intro-images', 'public');
                    $imageUrl = Storage::url($path);

                    // Delete old image if it exists and is a local file
                    if (isset($page->intro_images[$index]['url']) &&
                        str_starts_with($page->intro_images[$index]['url'], '/storage/')) {
                        Storage::disk('public')->delete(str_replace('/storage/', '', $page->intro_images[$index]['url']));
                    }
                }

                $introImages[] = [
                    'url' => $imageUrl,
                    'label' => $imageData['label'],
                    'badge' => $imageData['badge'],
                ];
            }

            $validated['intro_images'] = $introImages;
        }
        $validated['is_active'] = $request->has('is_active');

        // Handle Visi Academy uploads (flyers and gallery)
        if ($isAcademyPage) {
            $additionalData = json_decode($validated['additional_data'] ?? '{}', true) ?: [];

            // Handle Flyer Jakarta / Membership Upload
            if ($request->hasFile('flyer_image_file')) {
                $file = $request->file('flyer_image_file');
                $path = $file->store("visilab/{$slug}/flyer", 'public');
                $flyerUrl = Storage::url($path);

                if (!empty($additionalData['flyer_image']) &&
                    str_starts_with($additionalData['flyer_image'], '/storage/')) {
                    Storage::disk('public')->delete(str_replace('/storage/', '', $additionalData['flyer_image']));
                }

                $additionalData['flyer_image'] = $flyerUrl;
            }

            if ($request->filled('registration_url')) {
                $additionalData['registration_url'] = trim((string) $request->input('registration_url'));
            }

            if ($slug === 'lab-xray' && $request->has('advantages_text')) {
                $additionalData['advantages'] = array_values(array_filter(
                    array_map('trim', preg_split('/\r\n|\r|\n/', (string) $request->input('advantages_text')) ?: []),
                    fn ($line) => $line !== ''
                ));
            }

            // Handle Lab X-Ray Equipment Images Upload & Deletions
            if ($request->hasFile('equipment_images_files')) {
                $equipmentImages = $additionalData['equipment_images'] ?? [];
                $captions = $request->input('equipment_captions', []);

                foreach ($request->file('equipment_images_files') as $index => $file) {
                    if ($file) {
                        $path = $file->store("visilab/{$slug}/equipment", 'public');
                        $equipmentImages[] = [
                            'image' => Storage::url($path),
                            'caption' => trim((string) ($captions[$index] ?? '')) ?: 'Alat Lab X-Ray',
                        ];
                    }
                }

                $additionalData['equipment_images'] = $equipmentImages;
            }

            if ($request->has('delete_equipment_images')) {
                $equipmentImages = $additionalData['equipment_images'] ?? [];
                foreach ($request->input('delete_equipment_images', []) as $deleteIndex) {
                    if (isset($equipmentImages[$deleteIndex])) {
                        $imageUrl = $equipmentImages[$deleteIndex]['image'] ?? '';
                        if (str_starts_with($imageUrl, '/storage/')) {
                            Storage::disk('public')->delete(str_replace('/storage/', '', $imageUrl));
                        }
                        unset($equipmentImages[$deleteIndex]);
                    }
                }
                $additionalData['equipment_images'] = array_values($equipmentImages);
            }

            // Handle Flyer Pekanbaru Upload
            if ($request->hasFile('flyer_image_pku_file')) {
                $file = $request->file('flyer_image_pku_file');
                $path = $file->store("visilab/{$slug}/flyer", 'public');
                $flyerPkuUrl = Storage::url($path);

                if (!empty($additionalData['flyer_image_pku']) &&
                    str_starts_with($additionalData['flyer_image_pku'], '/storage/')) {
                    Storage::disk('public')->delete(str_replace('/storage/', '', $additionalData['flyer_image_pku']));
                }

                $additionalData['flyer_image_pku'] = $flyerPkuUrl;
            }

            // Handle Gallery / Webinar Agenda Images Upload
            if ($request->hasFile('gallery_images_files')) {
                $galleryImages = $additionalData['gallery_images'] ?? [];
                $captions = $request->input('gallery_captions', []);
                $defaultCaption = $slug === 'webinar-edukasi' ? 'Agenda Webinar Edukasi' : 'Dokumentasi ' . $page->name;

                foreach ($request->file('gallery_images_files') as $index => $file) {
                    if ($file) {
                        $path = $file->store("visilab/{$slug}/gallery", 'public');
                        $imageUrl = Storage::url($path);

                        $galleryImages[] = [
                            'image' => $imageUrl,
                            'caption' => $captions[$index] ?: $defaultCaption,
                        ];
                    }
                }

                $additionalData['gallery_images'] = $galleryImages;
            }

            // Handle Gallery Image Deletions
            if ($request->has('delete_gallery_images')) {
                $galleryImages = $additionalData['gallery_images'] ?? [];
                $deleteIndices = $request->input('delete_gallery_images', []);

                foreach ($deleteIndices as $deleteIndex) {
                    if (isset($galleryImages[$deleteIndex])) {
                        $imageUrl = $galleryImages[$deleteIndex]['image'];
                        if (str_starts_with($imageUrl, '/storage/')) {
                            Storage::disk('public')->delete(str_replace('/storage/', '', $imageUrl));
                        }
                        unset($galleryImages[$deleteIndex]);
                    }
                }

                $additionalData['gallery_images'] = array_values($galleryImages);
            }

            // Handle Visi Academy PPR 2027 Schedules (JKT & PKU)
            if ($slug === 'ppr') {
                $sanitizeScheduleRows = function (mixed $rows): array {
                    if (!is_array($rows)) {
                        return [];
                    }

                    $clean = [];
                    foreach ($rows as $row) {
                        if (!is_array($row)) {
                            continue;
                        }
                        $trainingDate = trim((string) ($row['training_date'] ?? ''));
                        $examDate = trim((string) ($row['exam_date'] ?? ''));
                        $registerUrl = trim((string) ($row['register_url'] ?? ''));

                        if ($trainingDate === '' && $examDate === '' && $registerUrl === '') {
                            continue;
                        }

                        if ($registerUrl !== '') {
                            if (!preg_match('~^https?://~i', $registerUrl)) {
                                $registerUrl = 'https://' . ltrim($registerUrl, '/');
                            }
                            if (!filter_var($registerUrl, FILTER_VALIDATE_URL)) {
                                $registerUrl = '';
                            }
                        }

                        $clean[] = [
                            'training_date' => $trainingDate,
                            'exam_date' => $examDate,
                            'register_url' => $registerUrl,
                        ];
                    }

                    return $clean;
                };

                $additionalData['schedule_title'] = trim((string) ($additionalData['schedule_title'] ?? ''))
                    ?: 'Jadwal Pelatihan PPR TK. 2 Medik Tahun 2027';
                $additionalData['schedule_quota_note'] = trim((string) ($additionalData['schedule_quota_note'] ?? ''))
                    ?: 'Catatan: Apabila kuota peserta tidak terpenuhi, jadwal pelatihan akan digeser ke jadwal berikutnya.';
                $additionalData['schedules_jkt'] = $sanitizeScheduleRows($additionalData['schedules_jkt'] ?? []);
                $additionalData['schedules_pku'] = $sanitizeScheduleRows($additionalData['schedules_pku'] ?? []);
            }

            // Don't json_encode - let the model's cast handle it
            $validated['additional_data'] = $additionalData;
        }

        if ($isAcademyPage) {
            $validated['services_title'] = $validated['services_title'] ?: ($page->services_title ?: 'Informasi Lengkap');
            $validated['process_title'] = $validated['process_title'] ?: ($page->process_title ?: 'Alur Program');
            $validated['cta_title'] = $validated['cta_title'] ?: ($page->cta_title ?: 'Hubungi Kami');
            $validated['cta_description'] = $validated['cta_description'] ?: ($page->cta_description ?: 'Hubungi tim Visi Academy untuk informasi lebih lanjut.');
        }

        $page->update($validated);

        return redirect()
            ->route('dashboard.visilab-pages.edit', $page->slug)
            ->with('success', "Halaman {$page->name} berhasil diperbarui!")
            ->with('toast', [
                'type' => 'success',
                'message' => "Perubahan halaman {$page->name} berhasil disimpan!",
            ]);
    }

    /**
     * Toggle the active status of a Visilab page
     */
    public function toggleStatus(string $slug): JsonResponse
    {
        $this->authorizeAccess('edit-visilab-pages', $slug);

        $page = VisilabPage::where('slug', $slug)->firstOrFail();
        
        $page->is_active = !$page->is_active;
        $page->save();

        return response()->json([
            'success' => true,
            'is_active' => $page->is_active,
            'message' => $page->is_active ? 'Halaman diaktifkan' : 'Halaman dinonaktifkan'
        ]);
    }
}
