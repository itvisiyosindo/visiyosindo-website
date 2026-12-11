<x-layouts.dashboard
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Service']
    ]"
    title="Kelola Service"
>
    <x-slot:pageHeader>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white">Service (ASS)</h1>
                <p class="text-slate-600 dark:text-slate-400 mt-1">Kelola jenis layanan, info kontak, alamat, dan galeri dokumentasi ASS</p>
            </div>
            <a href="{{ route('after-sales') }}" target="_blank"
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

    <form action="{{ route('dashboard.after-sales.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            {{-- Hero Section --}}
            <x-dashboard.card>
                <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-5">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Hero Section</h2>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Judul Halaman <span class="text-red-500">*</span></label>
                        <input type="text" name="hero_title" required value="{{ old('hero_title', $config['hero_title'] ?? 'Service') }}"
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Subjudul / Deskripsi Singkat <span class="text-red-500">*</span></label>
                        <textarea name="hero_subtitle" required rows="3"
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">{{ old('hero_subtitle', $config['hero_subtitle'] ?? '') }}</textarea>
                    </div>
                </div>
            </x-dashboard.card>

            {{-- Jenis Layanan (Dynamic, also populates Form dropdown) --}}
            <x-dashboard.card x-data="assServicesManager()">
                <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-5">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Jenis Layanan &amp; Opsi Problem Form</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Setiap layanan otomatis tampil sebagai kartu layanan dan pilihan dropdown Problem di Form Pelayanan</p>
                </div>

                <div class="space-y-4">
                    <template x-for="(service, index) in services" :key="index">
                        <div class="p-4 border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-50 dark:bg-slate-800/50 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-semibold text-slate-800 dark:text-slate-200" x-text="'Layanan #' + (index + 1)"></span>
                                <button type="button" @click="remove(index)" x-show="services.length > 1"
                                    class="text-xs text-red-600 hover:underline">Hapus</button>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Judul Layanan</label>
                                <input type="text" :name="'services[' + index + '][title]'" x-model="service.title" required
                                    class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Deskripsi</label>
                                <textarea :name="'services[' + index + '][description]'" x-model="service.description" required rows="2"
                                    class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white"></textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Foto Layanan (opsional, rasio 16:10, max 5MB)</label>
                                <input type="hidden" :name="'services[' + index + '][image]'" :value="service.image || ''">
                                <input type="hidden" :name="'services[' + index + '][remove_image]'" :value="service.remove_image ? 1 : 0">
                                <div class="flex flex-col sm:flex-row gap-3 items-start">
                                    <template x-if="(service.preview || service.image) && !service.remove_image">
                                        <div class="relative shrink-0">
                                            <img :src="service.preview || service.image" :alt="service.title" class="w-36 h-24 object-cover rounded-lg border border-slate-200 dark:border-slate-600">
                                            <button type="button" @click="clearImage(index)"
                                                class="mt-1 block text-xs text-red-600 hover:underline">Hapus foto</button>
                                        </div>
                                    </template>
                                    <div class="flex-1 w-full">
                                        <input type="file" :name="'service_images[' + index + ']'" accept="image/jpeg,image/png,image/jpg,image/webp"
                                            @change="onImageChange($event, index)"
                                            class="w-full text-xs text-slate-600 dark:text-slate-300 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>

                    <button type="button" @click="add()"
                        class="w-full py-2.5 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-lg text-sm text-slate-600 dark:text-slate-400 hover:border-blue-500 hover:text-blue-600 transition-colors">
                        + Tambah Jenis Layanan
                    </button>
                </div>
            </x-dashboard.card>

            {{-- Technician Team --}}
            <x-dashboard.card x-data="assTeamManager()">
                <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-5">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Technician Team</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Pilih langsung dari data <strong>Our Team</strong> (foto, nama &amp; jabatan otomatis terisi) atau ubah manual</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <template x-for="(tech, index) in technicians" :key="index">
                        <div class="p-4 border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-50 dark:bg-slate-800/50 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-semibold text-slate-800 dark:text-slate-200" x-text="'Teknisi #' + (index + 1)"></span>
                                <button type="button" @click="remove(index)" class="text-xs text-red-600 hover:underline">Hapus</button>
                            </div>

                            <template x-if="teamOptions.length > 0">
                                <div>
                                    <label class="block text-xs font-medium text-blue-600 dark:text-blue-400 mb-1">Ambil dari Our Team (otomatis pakai foto yang ada)</label>
                                    <select @change="pickFromTeam($event.target.value, index); $event.target.value = ''"
                                        class="w-full px-3 py-1.5 text-xs border border-blue-200 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 dark:text-white">
                                        <option value="">-- Pilih anggota Our Team --</option>
                                        <template x-for="member in teamOptions" :key="member.id">
                                            <option :value="member.id" x-text="member.name + ' — ' + member.position"></option>
                                        </template>
                                    </select>
                                </div>
                            </template>

                            <input type="hidden" :name="'technicians[' + index + '][photo]'" :value="tech.photo || ''">
                            <input type="hidden" :name="'technicians[' + index + '][remove_photo]'" :value="tech.remove_photo ? 1 : 0">

                            <div class="flex gap-3 items-start">
                                <template x-if="(tech.preview || tech.photo) && !tech.remove_photo">
                                    <div class="shrink-0">
                                        <img :src="tech.preview || tech.photo" :alt="tech.name" class="w-20 h-20 object-cover object-top rounded-lg border border-slate-200 dark:border-slate-600">
                                        <button type="button" @click="clearPhoto(index)" class="mt-1 block text-xs text-red-600 hover:underline">Hapus foto</button>
                                    </div>
                                </template>
                                <div class="flex-1 space-y-2.5">
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Nama <span class="text-red-500">*</span></label>
                                        <input type="text" :name="'technicians[' + index + '][name]'" x-model="tech.name" required placeholder="Contoh: Arifa Sakya"
                                            class="w-full px-3 py-1.5 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Jabatan / Title <span class="text-red-500">*</span></label>
                                        <input type="text" :name="'technicians[' + index + '][title]'" x-model="tech.title" required placeholder="Contoh: Head Teknisi"
                                            class="w-full px-3 py-1.5 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Upload Foto Baru (opsional, max 5MB)</label>
                                        <input type="file" :name="'technician_photos[' + index + ']'" accept="image/jpeg,image/png,image/jpg,image/webp"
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
                    + Tambah Anggota Technician Team
                </button>
            </x-dashboard.card>

            {{-- Info Kontak & Alamat --}}
            <x-dashboard.card x-data="assAddressesManager()">
                <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-5">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Info Kontak &amp; Alamat</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="contact_email" required value="{{ old('contact_email', $config['contact_email'] ?? 'admin@visiyosindo.com') }}"
                            class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">WhatsApp Head Teknisi (Tujuan Form) <span class="text-red-500">*</span></label>
                        <input type="text" name="contact_whatsapp" required value="{{ old('contact_whatsapp', $config['contact_whatsapp'] ?? '+62 896-3098-5976') }}"
                            class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Telepon Kantor</label>
                        <input type="text" name="contact_phone" value="{{ old('contact_phone', $config['contact_phone'] ?? '021-3005-3504') }}"
                            class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Daftar Alamat / Warehouse</label>
                    <template x-for="(addr, index) in addresses" :key="index">
                        <div class="flex flex-col md:flex-row gap-3 p-3 border border-slate-200 dark:border-slate-700 rounded-lg bg-slate-50 dark:bg-slate-800/50 md:items-end">
                            <div class="md:w-1/3">
                                <label class="block text-xs text-slate-500 mb-1">Nama Lokasi</label>
                                <input type="text" :name="'addresses[' + index + '][label]'" x-model="addr.label" required placeholder="Contoh: Head Quarter AXA"
                                    class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                            </div>
                            <div class="flex-1">
                                <label class="block text-xs text-slate-500 mb-1">Detail Alamat (opsional)</label>
                                <input type="text" :name="'addresses[' + index + '][detail]'" x-model="addr.detail" placeholder="Alamat lengkap"
                                    class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                            </div>
                            <div class="shrink-0">
                                <button type="button" @click="remove(index)" class="text-xs font-medium text-red-600 hover:underline py-2 px-2">Hapus</button>
                            </div>
                        </div>
                    </template>
                    <button type="button" @click="add()"
                        class="w-full py-2 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-lg text-sm text-slate-600 dark:text-slate-400 hover:border-blue-500 hover:text-blue-600">
                        + Tambah Alamat
                    </button>
                </div>
            </x-dashboard.card>

            {{-- Galeri Foto Slide --}}
            <x-dashboard.card x-data="assGalleryManager()">
                <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-5">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Galeri Foto Dokumentasi (Slide)</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Kelola foto slide dokumentasi Service (max 5MB per file)</p>
                </div>

                {{-- Existing Images --}}
                <template x-if="existing.length > 0">
                    <div class="mb-6">
                        <p class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">Foto saat ini (<span x-text="existing.length"></span>):</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            <template x-for="(item, index) in existing" :key="item._uid">
                                <div class="relative bg-slate-50 dark:bg-slate-800 rounded-xl p-3 border border-slate-200 dark:border-slate-700 space-y-2">
                                    <img :src="item.image" :alt="item.caption" class="w-full h-36 object-cover rounded-lg">
                                    <input type="hidden" :name="'existing_gallery[' + item._origIdx + '][image]'" :value="item.image">
                                    <input type="text" :name="'existing_gallery[' + item._origIdx + '][caption]'" x-model="item.caption"
                                        placeholder="Caption foto"
                                        class="w-full px-2.5 py-1.5 text-xs border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                                    <button type="button" @click="removeExisting(index)"
                                        class="w-full py-1.5 text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 rounded-lg transition-colors">
                                        Hapus Foto
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                {{-- Hidden deletion inputs --}}
                <template x-for="(delIdx, i) in deletedOrigIndices" :key="'del-' + i">
                    <input type="hidden" name="delete_gallery_images[]" :value="delIdx">
                </template>

                {{-- Upload New Photos --}}
                <div class="space-y-3">
                    <p class="text-sm font-medium text-slate-700 dark:text-slate-300">Tambah Foto Baru:</p>
                    <template x-for="(slot, idx) in newUploads" :key="idx">
                        <div class="flex flex-col md:flex-row gap-3 p-3 bg-slate-50 dark:bg-slate-800/50 rounded-lg border border-slate-200 dark:border-slate-700 items-start">
                            <div class="w-full md:w-2/5">
                                <input type="file" :name="'gallery_files[' + idx + ']'" accept="image/jpeg,image/png,image/jpg,image/webp"
                                    @change="onFileChange($event, idx)"
                                    class="w-full text-xs text-slate-600 dark:text-slate-300 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700">
                                <img x-show="slot.preview" :src="slot.preview" class="mt-2 w-24 h-20 object-cover rounded-lg">
                            </div>
                            <div class="w-full flex-1">
                                <input type="text" :name="'gallery_captions[' + idx + ']'" x-model="slot.caption"
                                    placeholder="Caption foto (contoh: Instalasi X-Ray di RS ...)"
                                    class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                            </div>
                            <div class="shrink-0">
                                <button type="button" @click="removeSlot(idx)" class="text-xs font-medium text-red-600 hover:underline py-2 px-2">Hapus</button>
                            </div>
                        </div>
                    </template>

                    <button type="button" @click="addSlot()"
                        class="w-full py-2.5 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-lg text-sm text-slate-600 dark:text-slate-400 hover:border-blue-500 hover:text-blue-600">
                        + Tambah Slot Upload Foto
                    </button>
                </div>
            </x-dashboard.card>

            {{-- Warehouse Gallery --}}
            <x-dashboard.card x-data="assWarehouseGalleryManager()">
                <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-5">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Warehouse Gallery</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Kelola foto galeri warehouse yang tampil setelah Galeri Service (max 5MB per file)</p>
                </div>

                {{-- Existing Warehouse Images --}}
                <template x-if="existing.length > 0">
                    <div class="mb-6">
                        <p class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">Foto Warehouse saat ini (<span x-text="existing.length"></span>):</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            <template x-for="(item, index) in existing" :key="item._uid">
                                <div class="relative bg-slate-50 dark:bg-slate-800 rounded-xl p-3 border border-slate-200 dark:border-slate-700 space-y-2">
                                    <img :src="item.image" :alt="item.caption" class="w-full h-36 object-cover rounded-lg">
                                    <input type="hidden" :name="'existing_warehouse_gallery[' + item._origIdx + '][image]'" :value="item.image">
                                    <input type="text" :name="'existing_warehouse_gallery[' + item._origIdx + '][caption]'" x-model="item.caption"
                                        placeholder="Caption foto warehouse"
                                        class="w-full px-2.5 py-1.5 text-xs border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                                    <button type="button" @click="removeExisting(index)"
                                        class="w-full py-1.5 text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 rounded-lg transition-colors">
                                        Hapus Foto
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                {{-- Hidden deletion inputs --}}
                <template x-for="(delIdx, i) in deletedOrigIndices" :key="'wdel-' + i">
                    <input type="hidden" name="delete_warehouse_gallery_images[]" :value="delIdx">
                </template>

                {{-- Upload New Warehouse Photos --}}
                <div class="space-y-3">
                    <p class="text-sm font-medium text-slate-700 dark:text-slate-300">Tambah Foto Warehouse Baru:</p>
                    <template x-for="(slot, idx) in newUploads" :key="idx">
                        <div class="flex flex-col md:flex-row gap-3 p-3 bg-slate-50 dark:bg-slate-800/50 rounded-lg border border-slate-200 dark:border-slate-700 items-start">
                            <div class="w-full md:w-2/5">
                                <input type="file" :name="'warehouse_gallery_files[' + idx + ']'" accept="image/jpeg,image/png,image/jpg,image/webp"
                                    @change="onFileChange($event, idx)"
                                    class="w-full text-xs text-slate-600 dark:text-slate-300 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700">
                                <img x-show="slot.preview" :src="slot.preview" class="mt-2 w-24 h-20 object-cover rounded-lg">
                            </div>
                            <div class="w-full flex-1">
                                <input type="text" :name="'warehouse_gallery_captions[' + idx + ']'" x-model="slot.caption"
                                    placeholder="Caption foto (contoh: Warehouse Pusat Pekanbaru)"
                                    class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                            </div>
                            <div class="shrink-0">
                                <button type="button" @click="removeSlot(idx)" class="text-xs font-medium text-red-600 hover:underline py-2 px-2">Hapus</button>
                            </div>
                        </div>
                    </template>

                    <button type="button" @click="addSlot()"
                        class="w-full py-2.5 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-lg text-sm text-slate-600 dark:text-slate-400 hover:border-blue-500 hover:text-blue-600">
                        + Tambah Slot Upload Foto Warehouse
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
    $assInitData = [
        'services' => array_values($config['services'] ?? []),
        'technicians' => array_values($config['technicians'] ?? []),
        'teamMembers' => array_values($teamMembers ?? []),
        'addresses' => array_values($config['addresses'] ?? []),
        'gallery' => array_values($config['gallery'] ?? []),
        'warehouse_gallery' => array_values($config['warehouse_gallery'] ?? []),
    ];
@endphp
<script>
window.__ASS_INIT__ = {!! json_encode($assInitData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) !!};

// Shrink big photos in the browser before upload so the shared host is not overloaded (503)
function assCompressImage(file, maxDimension = 1600, quality = 0.82) {
    return new Promise((resolve) => {
        if (!file || file.size <= 350 * 1024 || !file.type.startsWith('image/')) return resolve(file);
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

async function assShrinkInput(input) {
    const original = input?.files?.[0];
    if (!original) return null;
    const compressed = await assCompressImage(original);
    if (compressed !== original && typeof DataTransfer !== 'undefined') {
        const dt = new DataTransfer();
        dt.items.add(compressed);
        input.files = dt.files;
    }
    return compressed;
}

function assServicesManager() {
    const initial = window.__ASS_INIT__.services || [];
    return {
        services: initial.length
            ? initial.map(s => ({ title: s.title || '', description: s.description || '', image: s.image || '', preview: null, remove_image: false }))
            : [{ title: '', description: '', image: '', preview: null, remove_image: false }],
        add() { this.services.push({ title: '', description: '', image: '', preview: null, remove_image: false }); },
        remove(idx) { if (this.services.length > 1) this.services.splice(idx, 1); },
        async onImageChange(event, idx) {
            const file = await assShrinkInput(event.target);
            if (!file) return;
            this.services[idx].remove_image = false;
            const reader = new FileReader();
            reader.onload = (e) => { this.services[idx].preview = e.target.result; };
            reader.readAsDataURL(file);
        },
        clearImage(idx) {
            this.services[idx].preview = null;
            this.services[idx].remove_image = true;
        }
    };
}

function assAddressesManager() {
    const initial = window.__ASS_INIT__.addresses || [];
    return {
        addresses: initial.map(a => ({ label: a.label || '', detail: a.detail || '' })),
        add() { this.addresses.push({ label: '', detail: '' }); },
        remove(idx) { this.addresses.splice(idx, 1); }
    };
}

function assTeamManager() {
    const initial = window.__ASS_INIT__.technicians || [];
    const teamOptions = window.__ASS_INIT__.teamMembers || [];
    return {
        teamOptions: teamOptions,
        technicians: initial.length
            ? initial.map(t => ({ name: t.name || '', title: t.title || '', photo: t.photo || '', preview: null, remove_photo: false }))
            : [],
        add() { this.technicians.push({ name: '', title: '', photo: '', preview: null, remove_photo: false }); },
        remove(idx) { this.technicians.splice(idx, 1); },
        pickFromTeam(memberId, idx) {
            const found = this.teamOptions.find(m => String(m.id) === String(memberId));
            if (!found) return;
            this.technicians[idx].name = found.name || '';
            this.technicians[idx].title = found.position || '';
            this.technicians[idx].photo = found.photo || '';
            this.technicians[idx].preview = null;
            this.technicians[idx].remove_photo = false;
        },
        async onPhotoChange(event, idx) {
            const file = await assShrinkInput(event.target);
            if (!file) return;
            this.technicians[idx].remove_photo = false;
            const reader = new FileReader();
            reader.onload = (e) => { this.technicians[idx].preview = e.target.result; };
            reader.readAsDataURL(file);
        },
        clearPhoto(idx) {
            this.technicians[idx].preview = null;
            this.technicians[idx].remove_photo = true;
        }
    };
}

function assGalleryManager() {
    const initial = window.__ASS_INIT__.gallery || [];
    return {
        existing: initial.map((item, idx) => ({ ...item, _origIdx: idx, _uid: 'g-' + idx })),
        deletedOrigIndices: [],
        newUploads: [{ preview: null, caption: '' }],
        removeExisting(idx) {
            if (confirm('Hapus foto ini dari galeri ASS?')) {
                const removed = this.existing.splice(idx, 1)[0];
                this.deletedOrigIndices.push(removed._origIdx);
            }
        },
        addSlot() { this.newUploads.push({ preview: null, caption: '' }); },
        removeSlot(idx) { this.newUploads.splice(idx, 1); },
        async onFileChange(event, idx) {
            const file = await assShrinkInput(event.target);
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => { this.newUploads[idx].preview = e.target.result; };
            reader.readAsDataURL(file);
        }
    };
}

function assWarehouseGalleryManager() {
    const initial = window.__ASS_INIT__.warehouse_gallery || [];
    return {
        existing: initial.map((item, idx) => ({ ...item, _origIdx: idx, _uid: 'wg-' + idx })),
        deletedOrigIndices: [],
        newUploads: [{ preview: null, caption: '' }],
        removeExisting(idx) {
            if (confirm('Hapus foto ini dari Warehouse Gallery?')) {
                const removed = this.existing.splice(idx, 1)[0];
                this.deletedOrigIndices.push(removed._origIdx);
            }
        },
        addSlot() { this.newUploads.push({ preview: null, caption: '' }); },
        removeSlot(idx) { this.newUploads.splice(idx, 1); },
        async onFileChange(event, idx) {
            const file = await assShrinkInput(event.target);
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => { this.newUploads[idx].preview = e.target.result; };
            reader.readAsDataURL(file);
        }
    };
}
</script>
@endpush
</x-layouts.dashboard>
