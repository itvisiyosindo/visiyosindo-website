<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\VisilabTeamPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class VisilabTeamController extends Controller
{
    public function edit(): View
    {
        $config = VisilabTeamPage::getConfig();
        $services = VisilabTeamPage::integratedServices();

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

        return view('dashboard.visilab-team.edit', compact('config', 'teamMembers', 'services'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hero_title' => 'required|string|max:255',
            'hero_subtitle' => 'required|string|max:1000',
            'logo' => 'nullable|string|max:500',
            'remove_logo' => 'nullable|boolean',
            'logo_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',

            'team_members' => 'nullable|array',
            'team_members.*.name' => 'required|string|max:255',
            'team_members.*.title' => 'required|string|max:255',
            'team_members.*.division' => 'nullable|string|max:120',
            'team_members.*.photo' => 'nullable|string|max:500',
            'team_members.*.remove_photo' => 'nullable|boolean',
            'team_member_photos.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',

            'existing_certificates' => 'nullable|array',
            'existing_certificates.*.image' => 'required|string|max:500',
            'existing_certificates.*.title' => 'nullable|string|max:255',
            'existing_certificates.*.issuer' => 'nullable|string|max:255',
            'delete_certificates' => 'nullable|array',
            'certificate_files.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'certificate_titles' => 'nullable|array',
            'certificate_issuers' => 'nullable|array',

            'locations' => 'nullable|array',
            'locations.*.label' => 'required|string|max:255',
            'locations.*.address' => 'nullable|string|max:500',
            'locations.*.maps_url' => 'nullable|string|max:500',

            'contact_email' => 'required|email|max:255',
            'contact_whatsapp' => 'required|string|max:50',
            'contact_phone' => 'nullable|string|max:50',
            'operational_hours' => 'nullable|string|max:255',

            'existing_speaker_gallery' => 'nullable|array',
            'existing_speaker_gallery.*.image' => 'required|string|max:500',
            'existing_speaker_gallery.*.caption' => 'nullable|string|max:255',
            'delete_speaker_gallery' => 'nullable|array',
            'speaker_gallery_files.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'speaker_gallery_captions' => 'nullable|array',

            'existing_office_gallery' => 'nullable|array',
            'existing_office_gallery.*.image' => 'required|string|max:500',
            'existing_office_gallery.*.caption' => 'nullable|string|max:255',
            'delete_office_gallery' => 'nullable|array',
            'office_gallery_files.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'office_gallery_captions' => 'nullable|array',
        ]);

        $currentConfig = VisilabTeamPage::getConfig();

        // 1. Logo Visilab
        $logoUrl = trim((string) ($validated['logo'] ?? ''));
        if (! empty($validated['remove_logo'])) {
            $this->deleteStorageUrl($logoUrl);
            $logoUrl = '';
        }
        if ($request->hasFile('logo_file')) {
            $path = $request->file('logo_file')->store('visilab-team/logo', 'public');
            $this->deleteStorageUrl($logoUrl);
            $logoUrl = Storage::url($path);
        }

        // 2. Struktur Team
        $teamMembers = [];
        foreach (($validated['team_members'] ?? []) as $idx => $member) {
            $photoUrl = trim((string) ($member['photo'] ?? ''));

            if (! empty($member['remove_photo'])) {
                $this->deleteStorageUrl($photoUrl);
                $photoUrl = '';
            }

            if ($request->hasFile("team_member_photos.{$idx}")) {
                $path = $request->file("team_member_photos.{$idx}")->store('visilab-team/members', 'public');
                $this->deleteStorageUrl($photoUrl);
                $photoUrl = Storage::url($path);
            }

            $teamMembers[] = [
                'name' => trim($member['name']),
                'title' => trim($member['title']),
                'division' => trim((string) ($member['division'] ?? '')),
                'photo' => $photoUrl,
            ];
        }

        // 3. Sertifikat
        $delCertIdx = array_map('intval', $request->input('delete_certificates', []));
        $currentCerts = $currentConfig['certificates'] ?? [];
        foreach ($delCertIdx as $dIdx) {
            $this->deleteStorageUrl($currentCerts[$dIdx]['image'] ?? '');
        }
        $certificates = [];
        foreach ($request->input('existing_certificates', []) as $idx => $item) {
            if (in_array((int) $idx, $delCertIdx, true)) {
                continue;
            }
            if (! empty($item['image'])) {
                $certificates[] = [
                    'image' => $item['image'],
                    'title' => trim((string) ($item['title'] ?? '')),
                    'issuer' => trim((string) ($item['issuer'] ?? '')),
                ];
            }
        }
        if ($request->hasFile('certificate_files')) {
            $newTitles = $request->input('certificate_titles', []);
            $newIssuers = $request->input('certificate_issuers', []);
            foreach ($request->file('certificate_files') as $idx => $file) {
                if ($file) {
                    $path = $file->store('visilab-team/certificates', 'public');
                    $certificates[] = [
                        'image' => Storage::url($path),
                        'title' => trim((string) ($newTitles[$idx] ?? '')) ?: 'Sertifikat Visilab',
                        'issuer' => trim((string) ($newIssuers[$idx] ?? '')),
                    ];
                }
            }
        }

        // 4. Lokasi
        $locations = array_values(array_filter(array_map(fn ($loc) => [
            'label' => trim((string) ($loc['label'] ?? '')),
            'address' => trim((string) ($loc['address'] ?? '')),
            'maps_url' => trim((string) ($loc['maps_url'] ?? '')),
        ], $validated['locations'] ?? []), fn ($loc) => $loc['label'] !== ''));

        // 5. Galeri Pemateri
        $speakerGallery = $this->processGallery(
            $request,
            $currentConfig['speaker_gallery'] ?? [],
            'existing_speaker_gallery',
            'delete_speaker_gallery',
            'speaker_gallery_files',
            'speaker_gallery_captions',
            'visilab-team/speakers',
            'Pemateri Visilab'
        );

        // 6. Galeri Office
        $officeGallery = $this->processGallery(
            $request,
            $currentConfig['office_gallery'] ?? [],
            'existing_office_gallery',
            'delete_office_gallery',
            'office_gallery_files',
            'office_gallery_captions',
            'visilab-team/office',
            'Office Visilab'
        );

        VisilabTeamPage::saveConfig([
            'hero_title' => trim($validated['hero_title']),
            'hero_subtitle' => trim($validated['hero_subtitle']),
            'logo' => $logoUrl,
            'team_members' => $teamMembers,
            'certificates' => $certificates,
            'locations' => $locations,
            'contact_email' => trim($validated['contact_email']),
            'contact_whatsapp' => trim($validated['contact_whatsapp']),
            'contact_phone' => trim((string) ($validated['contact_phone'] ?? '')),
            'operational_hours' => trim((string) ($validated['operational_hours'] ?? '')),
            'speaker_gallery' => $speakerGallery,
            'office_gallery' => $officeGallery,
        ]);

        return redirect()
            ->route('dashboard.visilab-team.edit')
            ->with('success', 'Halaman Team Visilab berhasil diperbarui!');
    }

    private function processGallery(
        Request $request,
        array $currentItems,
        string $existingKey,
        string $deleteKey,
        string $filesKey,
        string $captionsKey,
        string $storageDir,
        string $defaultCaption
    ): array {
        $deleteIndices = array_map('intval', $request->input($deleteKey, []));
        foreach ($deleteIndices as $delIdx) {
            $this->deleteStorageUrl($currentItems[$delIdx]['image'] ?? '');
        }

        $result = [];
        foreach ($request->input($existingKey, []) as $idx => $item) {
            if (in_array((int) $idx, $deleteIndices, true)) {
                continue;
            }
            if (! empty($item['image'])) {
                $result[] = [
                    'image' => $item['image'],
                    'caption' => trim((string) ($item['caption'] ?? '')),
                ];
            }
        }

        if ($request->hasFile($filesKey)) {
            $newCaptions = $request->input($captionsKey, []);
            foreach ($request->file($filesKey) as $idx => $file) {
                if ($file) {
                    $path = $file->store($storageDir, 'public');
                    $result[] = [
                        'image' => Storage::url($path),
                        'caption' => trim((string) ($newCaptions[$idx] ?? '')) ?: $defaultCaption,
                    ];
                }
            }
        }

        return $result;
    }

    private function deleteStorageUrl(string $url): void
    {
        if (str_starts_with($url, '/storage/visilab-team/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $url));
        }
    }
}
