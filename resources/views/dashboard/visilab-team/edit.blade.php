<x-layouts.dashboard
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Team Visilab']
    ]"
    title="Kelola Team Visilab"
>
    <x-slot:pageHeader>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white">Team Visilab</h1>
                <p class="text-slate-600 dark:text-slate-400 mt-1">Kelola Logo Visilab, Struktur Team, Sertifikat, Lokasi, Kontak, Galeri Pemateri, dan Galeri Office</p>
            </div>
            <a href="{{ route('visilab.team') }}" target="_blank"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 text-sm font-medium transition-colors">
                Lihat Halaman Publik →
            </a>
        </div>
    </x-slot:pageHeader>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('dashboard.visilab-team.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            {{-- 1. Hero & Logo Visilab --}}
            <x-dashboard.card x-data="vltLogoManager()">
                <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-5">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Logo Visilab &amp; Hero Section</h2>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Logo Visilab (PNG/JPG/WEBP/SVG, max 5MB)</label>
                        <input type="hidden" name="logo" :value="logo || ''">
                        <input type="hidden" name="remove_logo" :value="removeLogo ? 1 : 0">
                        <div class="flex flex-col sm:flex-row items-start gap-4">
                            <template x-if="(preview || logo) && !removeLogo">
                                <div class="p-3 bg-white rounded-xl border border-slate-200 dark:border-slate-600 shrink-0">
                                    <img :src="preview || logo" alt="Logo Visilab" class="h-16 w-auto max-w-48 object-contain">
                                    <button type="button" @click="clearLogo()" class="mt-2 block text-xs text-red-600 hover:underline">Hapus logo</button>
                                </div>
                            </template>
                            <div class="flex-1 w-full">
                                <input type="file" name="logo_file" accept="image/jpeg,image/png,image/jpg,image/webp,image/svg+xml"
                                    @change="onLogoChange($event)"
                                    class="w-full text-xs text-slate-600 dark:text-slate-300 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700">
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Judul Halaman <span class="text-red-500">*</span></label>
                        <input type="text" name="hero_title" required value="{{ old('hero_title', $config['hero_title'] ?? 'Team Visilab') }}"
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Subjudul / Deskripsi Singkat <span class="text-red-500">*</span></label>
                        <textarea name="hero_subtitle" required rows="3"
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">{{ old('hero_subtitle', $config['hero_subtitle'] ?? '') }}</textarea>
                    </div>
                </div>
            </x-dashboard.card>

            {{-- 2. Struktur Team --}}
            <x-dashboard.card x-data="vltTeamManager()">
                <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-5">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Struktur Team Visilab</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Pilih langsung dari <strong>Our Team</strong> (foto otomatis sinkron) atau tambah/upload manual</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <template x-for="(member, index) in members" :key="index">
                        <div class="p-4 border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-50 dark:bg-slate-800/50 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-semibold text-slate-800 dark:text-slate-200" x-text="'Anggota #' + (index + 1)"></span>
                                <button type="button" @click="remove(index)" class="text-xs text-red-600 hover:underline">Hapus</button>
                            </div>

                            <template x-if="teamOptions.length > 0">
                                <div>
                                    <label class="block text-xs font-medium text-blue-600 dark:text-blue-400 mb-1">Ambil dari Our Team</label>
                                    <select @change="pickFromTeam($event.target.value, index); $event.target.value = ''"
                                        class="w-full px-3 py-1.5 text-xs border border-blue-200 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 dark:text-white">
                                        <option value="">-- Pilih anggota Our Team --</option>
                                        <template x-for="opt in teamOptions" :key="opt.id">
                                            <option :value="opt.id" x-text="opt.name + ' — ' + opt.position"></option>
                                        </template>
                                    </select>
                                </div>
                            </template>

                            <input type="hidden" :name="'team_members[' + index + '][photo]'" :value="member.photo || ''">
                            <input type="hidden" :name="'team_members[' + index + '][remove_photo]'" :value="member.remove_photo ? 1 : 0">

                            <div class="flex gap-3 items-start">
                                <template x-if="(member.preview || member.photo) && !member.remove_photo">
                                    <div class="shrink-0">
                                        <img :src="member.preview || member.photo" :alt="member.name" class="w-20 h-20 object-cover object-top rounded-lg border border-slate-200 dark:border-slate-600">
                                        <button type="button" @click="clearPhoto(index)" class="mt-1 block text-xs text-red-600 hover:underline">Hapus foto</button>
                                    </div>
                                </template>
                                <div class="flex-1 space-y-2.5">
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Nama <span class="text-red-500">*</span></label>
                                        <input type="text" :name="'team_members[' + index + '][name]'" x-model="member.name" required placeholder="Nama lengkap"
                                            class="w-full px-3 py-1.5 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Jabatan / Posisi <span class="text-red-500">*</span></label>
                                        <input type="text" :name="'team_members[' + index + '][title]'" x-model="member.title" required placeholder="Contoh: Kepala Laboratorium / Fisikawan Medik"
                                            class="w-full px-3 py-1.5 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Divisi / Bagian (opsional)</label>
                                        <input type="text" :name="'team_members[' + index + '][division]'" x-model="member.division" placeholder="Contoh: Manajemen / Pengujian / Visi Academy"
                                            class="w-full px-3 py-1.5 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Upload Foto Baru (opsional, max 5MB)</label>
                                        <input type="file" :name="'team_member_photos[' + index + ']'" accept="image/jpeg,image/png,image/jpg,image/webp"
                                            @change="onPhotoChange($event, index)"
                                            class="w-full text-xs text-slate-600 dark:text-slate-300 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <button type="button" @click="add()"
                    class="w-full py-2.5 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-lg text-sm text-slate-600 dark:text-slate-400 hover:border-blue-500 hover:text-blue-600 transition-colors">
                    + Tambah Anggota Struktur Team
                </button>
            </x-dashboard.card>

            {{-- 3. Jenis Pelayanan (Terintegrasi Otomatis) --}}
            <x-dashboard.card>
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-200 dark:border-slate-700 pb-4 mb-4">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Jenis Pelayanan (Terintegrasi Otomatis)</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Otomatis terhubung langsung ke menu layanan Visilab yang aktif</p>
                    </div>
                    <a href="{{ route('dashboard.visilab-pages.index') }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline">
                        Kelola Halaman Layanan Visilab →
                    </a>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach($services as $srv)
                        <a href="{{ route($srv['route']) }}" target="_blank"
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 hover:border-blue-400">
                            <span class="w-2 h-2 rounded-full" style="background: {{ $srv['accent'] }};"></span>
                            {{ $srv['title'] }}
                        </a>
                    @endforeach
                </div>
            </x-dashboard.card>

            {{-- 4. Sertifikat --}}
            <x-dashboard.card x-data="vltCertificatesManager()">
                <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-5">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Sertifikat Visilab</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Kelola foto/scan sertifikat dan akreditasi resmi Visilab (max 5MB per file)</p>
                </div>

                <template x-if="existing.length > 0">
                    <div class="mb-6">
                        <p class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">Sertifikat saat ini (<span x-text="existing.length"></span>):</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            <template x-for="(item, index) in existing" :key="item._uid">
                                <div class="bg-slate-50 dark:bg-slate-800 rounded-xl p-3 border border-slate-200 dark:border-slate-700 space-y-2">
                                    <img :src="item.image" :alt="item.title" class="w-full h-36 object-contain bg-white rounded-lg p-1">
                                    <input type="hidden" :name="'existing_certificates[' + item._origIdx + '][image]'" :value="item.image">
                                    <input type="text" :name="'existing_certificates[' + item._origIdx + '][title]'" x-model="item.title"
                                        placeholder="Judul sertifikat"
                                        class="w-full px-2.5 py-1.5 text-xs border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                                    <input type="text" :name="'existing_certificates[' + item._origIdx + '][issuer]'" x-model="item.issuer"
                                        placeholder="Penerbit (contoh: BAPETEN / KAN)"
                                        class="w-full px-2.5 py-1.5 text-xs border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                                    <button type="button" @click="removeExisting(index)"
                                        class="w-full py-1.5 text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 rounded-lg">
                                        Hapus Sertifikat
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                <template x-for="(delIdx, i) in deletedOrigIndices" :key="'cdel-' + i">
                    <input type="hidden" name="delete_certificates[]" :value="delIdx">
                </template>

                <div class="space-y-3">
                    <p class="text-sm font-medium text-slate-700 dark:text-slate-300">Tambah Sertifikat Baru:</p>
                    <template x-for="(slot, idx) in newUploads" :key="idx">
                        <div class="flex flex-col md:flex-row gap-3 p-3 bg-slate-50 dark:bg-slate-800/50 rounded-lg border border-slate-200 dark:border-slate-700 items-start">
                            <div class="w-full md:w-1/3">
                                <input type="file" :name="'certificate_files[' + idx + ']'" accept="image/jpeg,image/png,image/jpg,image/webp"
                                    @change="onFileChange($event, idx)"
                                    class="w-full text-xs text-slate-600 dark:text-slate-300 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700">
                                <img x-show="slot.preview" :src="slot.preview" class="mt-2 w-24 h-20 object-contain bg-white rounded-lg p-1">
                            </div>
                            <div class="w-full flex-1 space-y-2">
                                <input type="text" :name="'certificate_titles[' + idx + ']'" x-model="slot.title"
                                    placeholder="Judul sertifikat (contoh: Penunjukan Lembaga Uji Kesesuaian)"
                                    class="w-full px-3 py-1.5 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                                <input type="text" :name="'certificate_issuers[' + idx + ']'" x-model="slot.issuer"
                                    placeholder="Penerbit / Nomor (opsional)"
                                    class="w-full px-3 py-1.5 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                            </div>
                            <div class="shrink-0">
                                <button type="button" @click="removeSlot(idx)" class="text-xs font-medium text-red-600 hover:underline py-2 px-2">Hapus</button>
                            </div>
                        </div>
                    </template>

                    <button type="button" @click="addSlot()"
                        class="w-full py-2.5 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-lg text-sm text-slate-600 dark:text-slate-400 hover:border-blue-500 hover:text-blue-600">
                        + Tambah Slot Sertifikat
                    </button>
                </div>
            </x-dashboard.card>

            {{-- 5. Lokasi & Kontak --}}
            <x-dashboard.card x-data="vltLocationsManager()">
                <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-5">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Lokasi &amp; Kontak Visilab</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="contact_email" required value="{{ old('contact_email', $config['contact_email'] ?? 'visilab@visiyosindo.com') }}"
                            class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">WhatsApp Visilab <span class="text-red-500">*</span></label>
                        <input type="text" name="contact_whatsapp" required value="{{ old('contact_whatsapp', $config['contact_whatsapp'] ?? '+62 895-0724-0145') }}"
                            class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Telepon Kantor</label>
                        <input type="text" name="contact_phone" value="{{ old('contact_phone', $config['contact_phone'] ?? '021-3005-3504') }}"
                            class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Jam Operasional</label>
                        <input type="text" name="operational_hours" value="{{ old('operational_hours', $config['operational_hours'] ?? 'Senin - Jumat, 08.00 - 17.00 WIB') }}"
                            class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Daftar Lokasi VISILAB</label>
                    <template x-for="(loc, index) in locations" :key="index">
                        <div class="p-3 border border-slate-200 dark:border-slate-700 rounded-lg bg-slate-50 dark:bg-slate-800/50 space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold text-slate-600 dark:text-slate-300" x-text="'Lokasi #' + (index + 1)"></span>
                                <button type="button" @click="remove(index)" class="text-xs font-medium text-red-600 hover:underline">Hapus</button>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <input type="text" :name="'locations[' + index + '][label]'" x-model="loc.label" required placeholder="Nama Lokasi (contoh: VISILAB Pekanbaru)"
                                    class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                                <input type="text" :name="'locations[' + index + '][maps_url]'" x-model="loc.maps_url" placeholder="Link Google Maps (opsional)"
                                    class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                            </div>
                            <input type="text" :name="'locations[' + index + '][address]'" x-model="loc.address" placeholder="Alamat lengkap"
                                class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                        </div>
                    </template>
                    <button type="button" @click="add()"
                        class="w-full py-2 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-lg text-sm text-slate-600 dark:text-slate-400 hover:border-blue-500 hover:text-blue-600">
                        + Tambah Lokasi
                    </button>
                </div>
            </x-dashboard.card>

            {{-- 6. Galeri Pemateri --}}
            <x-dashboard.card x-data="vltSpeakerGalleryManager()">
                <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-5">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Galeri Pemateri</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Kelola foto pemateri / narasumber Visilab &amp; Visi Academy (max 5MB per file)</p>
                </div>

                <template x-if="existing.length > 0">
                    <div class="mb-6">
                        <p class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">Foto Pemateri saat ini (<span x-text="existing.length"></span>):</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            <template x-for="(item, index) in existing" :key="item._uid">
                                <div class="bg-slate-50 dark:bg-slate-800 rounded-xl p-3 border border-slate-200 dark:border-slate-700 space-y-2">
                                    <img :src="item.image" :alt="item.caption" class="w-full h-36 object-cover rounded-lg">
                                    <input type="hidden" :name="'existing_speaker_gallery[' + item._origIdx + '][image]'" :value="item.image">
                                    <input type="text" :name="'existing_speaker_gallery[' + item._origIdx + '][caption]'" x-model="item.caption"
                                        placeholder="Nama / keterangan pemateri"
                                        class="w-full px-2.5 py-1.5 text-xs border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                                    <button type="button" @click="removeExisting(index)"
                                        class="w-full py-1.5 text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 rounded-lg">
                                        Hapus Foto
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                <template x-for="(delIdx, i) in deletedOrigIndices" :key="'sdel-' + i">
                    <input type="hidden" name="delete_speaker_gallery[]" :value="delIdx">
                </template>

                <div class="space-y-3">
                    <p class="text-sm font-medium text-slate-700 dark:text-slate-300">Tambah Foto Pemateri Baru:</p>
                    <template x-for="(slot, idx) in newUploads" :key="idx">
                        <div class="flex flex-col md:flex-row gap-3 p-3 bg-slate-50 dark:bg-slate-800/50 rounded-lg border border-slate-200 dark:border-slate-700 items-start">
                            <div class="w-full md:w-2/5">
                                <input type="file" :name="'speaker_gallery_files[' + idx + ']'" accept="image/jpeg,image/png,image/jpg,image/webp"
                                    @change="onFileChange($event, idx)"
                                    class="w-full text-xs text-slate-600 dark:text-slate-300 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700">
                                <img x-show="slot.preview" :src="slot.preview" class="mt-2 w-24 h-20 object-cover rounded-lg">
                            </div>
                            <div class="w-full flex-1">
                                <input type="text" :name="'speaker_gallery_captions[' + idx + ']'" x-model="slot.caption"
                                    placeholder="Keterangan / nama pemateri"
                                    class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                            </div>
                            <div class="shrink-0">
                                <button type="button" @click="removeSlot(idx)" class="text-xs font-medium text-red-600 hover:underline py-2 px-2">Hapus</button>
                            </div>
                        </div>
                    </template>
                    <button type="button" @click="addSlot()"
                        class="w-full py-2.5 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-lg text-sm text-slate-600 dark:text-slate-400 hover:border-blue-500 hover:text-blue-600">
                        + Tambah Slot Foto Pemateri
                    </button>
                </div>
            </x-dashboard.card>

            {{-- 7. Galeri Office --}}
            <x-dashboard.card x-data="vltOfficeGalleryManager()">
                <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-5">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Galeri Office</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Kelola foto kantor, ruang pelatihan, dan fasilitas laboratorium Visilab (max 5MB per file)</p>
                </div>

                <template x-if="existing.length > 0">
                    <div class="mb-6">
                        <p class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">Foto Office saat ini (<span x-text="existing.length"></span>):</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            <template x-for="(item, index) in existing" :key="item._uid">
                                <div class="bg-slate-50 dark:bg-slate-800 rounded-xl p-3 border border-slate-200 dark:border-slate-700 space-y-2">
                                    <img :src="item.image" :alt="item.caption" class="w-full h-36 object-cover rounded-lg">
                                    <input type="hidden" :name="'existing_office_gallery[' + item._origIdx + '][image]'" :value="item.image">
                                    <input type="text" :name="'existing_office_gallery[' + item._origIdx + '][caption]'" x-model="item.caption"
                                        placeholder="Caption foto office"
                                        class="w-full px-2.5 py-1.5 text-xs border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                                    <button type="button" @click="removeExisting(index)"
                                        class="w-full py-1.5 text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 rounded-lg">
                                        Hapus Foto
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                <template x-for="(delIdx, i) in deletedOrigIndices" :key="'odel-' + i">
                    <input type="hidden" name="delete_office_gallery[]" :value="delIdx">
                </template>

                <div class="space-y-3">
                    <p class="text-sm font-medium text-slate-700 dark:text-slate-300">Tambah Foto Office Baru:</p>
                    <template x-for="(slot, idx) in newUploads" :key="idx">
                        <div class="flex flex-col md:flex-row gap-3 p-3 bg-slate-50 dark:bg-slate-800/50 rounded-lg border border-slate-200 dark:border-slate-700 items-start">
                            <div class="w-full md:w-2/5">
                                <input type="file" :name="'office_gallery_files[' + idx + ']'" accept="image/jpeg,image/png,image/jpg,image/webp"
                                    @change="onFileChange($event, idx)"
                                    class="w-full text-xs text-slate-600 dark:text-slate-300 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700">
                                <img x-show="slot.preview" :src="slot.preview" class="mt-2 w-24 h-20 object-cover rounded-lg">
                            </div>
                            <div class="w-full flex-1">
                                <input type="text" :name="'office_gallery_captions[' + idx + ']'" x-model="slot.caption"
                                    placeholder="Caption foto (contoh: Ruang Laboratorium VISILAB)"
                                    class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                            </div>
                            <div class="shrink-0">
                                <button type="button" @click="removeSlot(idx)" class="text-xs font-medium text-red-600 hover:underline py-2 px-2">Hapus</button>
                            </div>
                        </div>
                    </template>
                    <button type="button" @click="addSlot()"
                        class="w-full py-2.5 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-lg text-sm text-slate-600 dark:text-slate-400 hover:border-blue-500 hover:text-blue-600">
                        + Tambah Slot Foto Office
                    </button>
                </div>
            </x-dashboard.card>

            {{-- Save Button --}}
            <div class="flex justify-end gap-3">
                <button type="submit"
                    class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow transition-colors cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>

@push('scripts')
@php
    $vltInitData = [
        'logo' => $config['logo'] ?? '',
        'members' => array_values($config['team_members'] ?? []),
        'teamOptions' => array_values($teamMembers ?? []),
        'certificates' => array_values($config['certificates'] ?? []),
        'locations' => array_values($config['locations'] ?? []),
        'speaker_gallery' => array_values($config['speaker_gallery'] ?? []),
        'office_gallery' => array_values($config['office_gallery'] ?? []),
    ];
@endphp
<script>
window.__VLT_INIT__ = {!! json_encode($vltInitData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) !!};

function vltCompressImage(file, maxDimension = 1600, quality = 0.82) {
    return new Promise((resolve) => {
        if (!file || file.size <= 350 * 1024 || !file.type.startsWith('image/') || file.type === 'image/svg+xml') {
            return resolve(file);
        }
        const reader = new FileReader();
        reader.onerror = () => resolve(file);
        reader.onload = (e) => {
            const img = new Image();
            img.onerror = () => resolve(file);
            img.onload = () => {
                let { width, height } = img;
                if (width > maxDimension || height > maxDimension) {
                    const ratio = Math.min(maxDimension / width, maxDimension / height);
                    width = Math.round(width * ratio);
                    height = Math.round(height * ratio);
                }
                const canvas = document.createElement('canvas');
                canvas.width = width;
                canvas.height = height;
                canvas.getContext('2d').drawImage(img, 0, 0, width, height);
                canvas.toBlob((blob) => {
                    if (!blob || blob.size >= file.size) return resolve(file);
                    const base = file.name.replace(/\.[^/.]+$/, '');
                    resolve(new File([blob], base + '.jpg', { type: 'image/jpeg', lastModified: Date.now() }));
                }, 'image/jpeg', quality);
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    });
}

async function vltShrinkInput(input) {
    const original = input?.files?.[0];
    if (!original) return null;
    const compressed = await vltCompressImage(original);
    if (compressed !== original && typeof DataTransfer !== 'undefined') {
        const dt = new DataTransfer();
        dt.items.add(compressed);
        input.files = dt.files;
    }
    return compressed;
}

function vltLogoManager() {
    return {
        logo: window.__VLT_INIT__.logo || '',
        preview: null,
        removeLogo: false,
        async onLogoChange(event) {
            const file = event?.target?.files?.[0];
            if (!file) return;
            this.removeLogo = false;
            const reader = new FileReader();
            reader.onload = (e) => { this.preview = e.target.result; };
            reader.readAsDataURL(file);
        },
        clearLogo() {
            this.preview = null;
            this.removeLogo = true;
        }
    };
}

function vltTeamManager() {
    const initial = window.__VLT_INIT__.members || [];
    const teamOptions = window.__VLT_INIT__.teamOptions || [];
    return {
        teamOptions: teamOptions,
        members: initial.map(m => ({
            name: m.name || '',
            title: m.title || '',
            division: m.division || '',
            photo: m.photo || '',
            preview: null,
            remove_photo: false
        })),
        add() {
            this.members.push({ name: '', title: '', division: '', photo: '', preview: null, remove_photo: false });
        },
        remove(idx) { this.members.splice(idx, 1); },
        pickFromTeam(memberId, idx) {
            const found = this.teamOptions.find(m => String(m.id) === String(memberId));
            if (!found) return;
            this.members[idx].name = found.name || '';
            this.members[idx].title = found.position || '';
            this.members[idx].photo = found.photo || '';
            this.members[idx].preview = null;
            this.members[idx].remove_photo = false;
        },
        async onPhotoChange(event, idx) {
            const file = await vltShrinkInput(event.target);
            if (!file) return;
            this.members[idx].remove_photo = false;
            const reader = new FileReader();
            reader.onload = (e) => { this.members[idx].preview = e.target.result; };
            reader.readAsDataURL(file);
        },
        clearPhoto(idx) {
            this.members[idx].preview = null;
            this.members[idx].remove_photo = true;
        }
    };
}

function vltCertificatesManager() {
    const initial = window.__VLT_INIT__.certificates || [];
    return {
        existing: initial.map((item, idx) => ({ ...item, _origIdx: idx, _uid: 'cert-' + idx })),
        deletedOrigIndices: [],
        newUploads: [{ preview: null, title: '', issuer: '' }],
        removeExisting(idx) {
            if (confirm('Hapus sertifikat ini?')) {
                const removed = this.existing.splice(idx, 1)[0];
                this.deletedOrigIndices.push(removed._origIdx);
            }
        },
        addSlot() { this.newUploads.push({ preview: null, title: '', issuer: '' }); },
        removeSlot(idx) { this.newUploads.splice(idx, 1); },
        async onFileChange(event, idx) {
            const file = await vltShrinkInput(event.target);
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => { this.newUploads[idx].preview = e.target.result; };
            reader.readAsDataURL(file);
        }
    };
}

function vltLocationsManager() {
    const initial = window.__VLT_INIT__.locations || [];
    return {
        locations: initial.map(l => ({ label: l.label || '', address: l.address || '', maps_url: l.maps_url || '' })),
        add() { this.locations.push({ label: '', address: '', maps_url: '' }); },
        remove(idx) { this.locations.splice(idx, 1); }
    };
}

function vltMakeGalleryManager(initKey, uidPrefix, confirmMsg) {
    const initial = window.__VLT_INIT__[initKey] || [];
    return {
        existing: initial.map((item, idx) => ({ ...item, _origIdx: idx, _uid: uidPrefix + '-' + idx })),
        deletedOrigIndices: [],
        newUploads: [{ preview: null, caption: '' }],
        removeExisting(idx) {
            if (confirm(confirmMsg)) {
                const removed = this.existing.splice(idx, 1)[0];
                this.deletedOrigIndices.push(removed._origIdx);
            }
        },
        addSlot() { this.newUploads.push({ preview: null, caption: '' }); },
        removeSlot(idx) { this.newUploads.splice(idx, 1); },
        async onFileChange(event, idx) {
            const file = await vltShrinkInput(event.target);
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => { this.newUploads[idx].preview = e.target.result; };
            reader.readAsDataURL(file);
        }
    };
}

function vltSpeakerGalleryManager() {
    return vltMakeGalleryManager('speaker_gallery', 'spk', 'Hapus foto ini dari Galeri Pemateri?');
}

function vltOfficeGalleryManager() {
    return vltMakeGalleryManager('office_gallery', 'off', 'Hapus foto ini dari Galeri Office?');
}
</script>
@endpush
</x-layouts.dashboard>
