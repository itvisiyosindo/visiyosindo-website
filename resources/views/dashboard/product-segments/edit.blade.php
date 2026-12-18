<x-layouts.dashboard
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Segmen Produk (' . ($config['label'] ?? strtoupper($slug)) . ')']
    ]"
    :title="'Segmen Produk - ' . ($config['label'] ?? strtoupper($slug))"
>
    <x-slot:pageHeader>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white">Kategori Package &amp; Special Offers</h1>
                <p class="text-slate-600 dark:text-slate-400 mt-1">Kelola Flyer (1080×1350 / 4:5), Produk, Service (poin tulisan), dan Dokumentasi Instalasi</p>
            </div>
            <a href="{{ $slug === 'special-offers' ? route('products.special-offers') : route('products.segment', $slug) }}" target="_blank"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 text-sm font-medium transition-colors">
                Lihat Halaman {{ $config['label'] ?? strtoupper($slug) }} →
            </a>
        </div>
    </x-slot:pageHeader>

    {{-- Segment Tabs --}}
    <div class="flex flex-wrap gap-2 mb-6">
        @foreach($allSegments as $segSlug => $segMeta)
            <a href="{{ route('dashboard.product-segments.edit', $segSlug) }}"
                class="px-4 py-2 rounded-lg text-sm font-semibold transition-colors {{ $segSlug === $slug ? 'bg-blue-600 text-white shadow' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700' }}">
                {{ $segMeta['label'] }}
            </a>
        @endforeach
        <a href="{{ route('dashboard.product-installations.index') }}"
            class="px-4 py-2 rounded-lg text-sm font-medium bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100">
            Instalasi All Product (Home) →
        </a>
    </div>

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

    <form action="{{ route('dashboard.product-segments.update', $slug) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            {{-- Header & Deskripsi Segmen --}}
            <x-dashboard.card>
                <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-5">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Informasi Halaman {{ $config['label'] ?? strtoupper($slug) }}</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Judul Hero <span class="text-red-500">*</span></label>
                        <input type="text" name="title" required value="{{ old('title', $config['title'] ?? '') }}"
                            class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Keterangan di Bawah Judul (Tagline)</label>
                        <input type="text" name="tagline" value="{{ old('tagline', $config['tagline'] ?? '') }}"
                            placeholder="Contoh: GOVERNMENT / RSIA PACKAGE / PUBLIC HOSPITAL PACKAGE"
                            class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Subjudul Hero <span class="text-red-500">*</span></label>
                        <textarea name="subtitle" required rows="2"
                            class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white text-sm">{{ old('subtitle', $config['subtitle'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Judul Section Instalasi</label>
                        <input type="text" name="installation_title" value="{{ old('installation_title', $config['installation_title'] ?? '') }}"
                            class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Subjudul Section Instalasi</label>
                        <textarea name="installation_subtitle" rows="2"
                            class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white text-sm">{{ old('installation_subtitle', $config['installation_subtitle'] ?? '') }}</textarea>
                    </div>
                </div>
            </x-dashboard.card>

            {{-- Space Flyer 1080 x 1350 px (rasio 4:5) --}}
            <x-dashboard.card x-data="psFlyerManager()">
                <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-5">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Space Flyer (1080 × 1350 px / Rasio 4:5)</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Upload flyer produk atau promo dengan rasio 4:5 (1080 × 1350 px) untuk ditampilkan di halaman {{ $config['label'] ?? strtoupper($slug) }}</p>
                </div>

                <template x-if="existing.length > 0">
                    <div class="mb-6">
                        <p class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">Flyer saat ini (<span x-text="existing.length"></span>):</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            <template x-for="(item, index) in existing" :key="item._uid">
                                <div class="bg-slate-50 dark:bg-slate-800 rounded-xl p-3 border border-slate-200 dark:border-slate-700 space-y-2">
                                    <div class="aspect-[4/5] w-full overflow-hidden rounded-lg bg-slate-200 dark:bg-slate-900">
                                        <img :src="item.image" :alt="item.title" class="w-full h-full object-cover">
                                    </div>
                                    <input type="hidden" :name="'existing_flyers[' + item._origIdx + '][image]'" :value="item.image">
                                    <input type="text" :name="'existing_flyers[' + item._origIdx + '][title]'" x-model="item.title"
                                        placeholder="Judul Flyer"
                                        class="w-full px-2.5 py-1.5 text-xs border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                                    <textarea :name="'existing_flyers[' + item._origIdx + '][description]'" x-model="item.description" rows="2"
                                        placeholder="Keterangan singkat (opsional)"
                                        class="w-full px-2.5 py-1.5 text-xs border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white"></textarea>
                                    <button type="button" @click="removeExisting(index)"
                                        class="w-full py-1.5 text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 rounded-lg">
                                        Hapus Flyer
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                <template x-for="(delIdx, i) in deletedOrigIndices" :key="'fdel-' + i">
                    <input type="hidden" name="delete_flyers[]" :value="delIdx">
                </template>

                <div class="space-y-3">
                    <p class="text-sm font-medium text-slate-700 dark:text-slate-300">Tambah Flyer Baru (4:5):</p>
                    <template x-for="(slot, idx) in newUploads" :key="idx">
                        <div class="flex flex-col md:flex-row gap-3 p-3 bg-slate-50 dark:bg-slate-800/50 rounded-lg border border-slate-200 dark:border-slate-700 items-start">
                            <div class="w-full md:w-1/3">
                                <input type="file" :name="'flyer_files[' + idx + ']'" accept="image/jpeg,image/png,image/jpg,image/webp"
                                    @change="onFileChange($event, idx)"
                                    class="w-full text-xs text-slate-600 dark:text-slate-300 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700">
                                <img x-show="slot.preview" :src="slot.preview" class="mt-2 w-24 aspect-[4/5] object-cover rounded-lg">
                            </div>
                            <div class="w-full flex-1 space-y-2">
                                <input type="text" :name="'flyer_titles[' + idx + ']'" x-model="slot.title"
                                    placeholder="Judul Flyer / Nama Produk Promo"
                                    class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                                <textarea :name="'flyer_descriptions[' + idx + ']'" x-model="slot.description" rows="2"
                                    placeholder="Deskripsi singkat / detail promo (opsional)"
                                    class="w-full px-3 py-2 text-xs border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white"></textarea>
                            </div>
                            <div class="shrink-0">
                                <button type="button" @click="removeSlot(idx)" class="text-xs font-medium text-red-600 hover:underline py-2 px-2">Hapus</button>
                            </div>
                        </div>
                    </template>

                    <button type="button" @click="addSlot()"
                        class="w-full py-2.5 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-lg text-sm text-slate-600 dark:text-slate-400 hover:border-blue-500 hover:text-blue-600">
                        + Tambah Slot Upload Flyer (4:5)
                    </button>
                </div>
            </x-dashboard.card>

            @if($slug === 'klinik')
            {{-- Dokumentasi Instalasi Bus Station (Di bawah Penawaran & Flyer Klinik Package) --}}
            <x-dashboard.card x-data="psBusStationManager()">
                <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-5">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Dokumentasi Instalasi Bus Station</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Tampil tepat di bawah Penawaran &amp; Flyer Klinik Package. Atur judul, keterangan, dan upload foto dokumentasi.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Judul Section</label>
                        <input type="text" name="bus_station_title" value="{{ old('bus_station_title', $config['bus_station_title'] ?? 'Dokumentasi Instalasi Bus Station') }}"
                            class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Keterangan / Subjudul</label>
                        <input type="text" name="bus_station_subtitle" value="{{ old('bus_station_subtitle', $config['bus_station_subtitle'] ?? '') }}"
                            placeholder="Keterangan singkat dokumentasi instalasi Bus Station..."
                            class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white text-sm">
                    </div>
                </div>

                <template x-if="existing.length > 0">
                    <div class="mb-6">
                        <p class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">Foto Bus Station saat ini (<span x-text="existing.length"></span>):</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            <template x-for="(item, index) in existing" :key="item._uid">
                                <div class="bg-slate-50 dark:bg-slate-800 rounded-xl p-3 border border-slate-200 dark:border-slate-700 space-y-2">
                                    <img :src="item.image" :alt="item.caption" class="w-full h-36 object-cover rounded-lg">
                                    <input type="hidden" :name="'existing_bus_station_photos[' + item._origIdx + '][image]'" :value="item.image">
                                    <input type="text" :name="'existing_bus_station_photos[' + item._origIdx + '][caption]'" x-model="item.caption"
                                        placeholder="Keterangan foto instalasi Bus Station"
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

                <template x-for="(delIdx, i) in deletedOrigIndices" :key="'busdel-' + i">
                    <input type="hidden" name="delete_bus_station_photos[]" :value="delIdx">
                </template>

                <div class="space-y-3">
                    <p class="text-sm font-medium text-slate-700 dark:text-slate-300">Tambah Foto Dokumentasi Bus Station:</p>
                    <template x-for="(slot, idx) in newUploads" :key="idx">
                        <div class="flex flex-col md:flex-row gap-3 p-3 bg-slate-50 dark:bg-slate-800/50 rounded-lg border border-slate-200 dark:border-slate-700 items-start">
                            <div class="w-full md:w-2/5">
                                <input type="file" :name="'bus_station_files[' + idx + ']'" accept="image/jpeg,image/png,image/jpg,image/webp"
                                    @change="onFileChange($event, idx)"
                                    class="w-full text-xs text-slate-600 dark:text-slate-300 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700">
                                <img x-show="slot.preview" :src="slot.preview" class="mt-2 w-24 h-20 object-cover rounded-lg">
                            </div>
                            <div class="w-full flex-1">
                                <input type="text" :name="'bus_station_captions[' + idx + ']'" x-model="slot.caption"
                                    placeholder="Keterangan foto instalasi Bus Station"
                                    class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                            </div>
                            <div class="shrink-0">
                                <button type="button" @click="removeSlot(idx)" class="text-xs font-medium text-red-600 hover:underline py-2 px-2">Hapus</button>
                            </div>
                        </div>
                    </template>

                    <button type="button" @click="addSlot()"
                        class="w-full py-2.5 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-lg text-sm text-slate-600 dark:text-slate-400 hover:border-blue-500 hover:text-blue-600">
                        + Tambah Slot Upload Foto Bus Station
                    </button>
                </div>
            </x-dashboard.card>
            @endif

            {{-- Service (Point-point Tulisan Only) --}}
            <x-dashboard.card>
                <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-5">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Service (Poin-Poin Tulisan Only)</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Masukkan daftar layanan/dukungan (tulis 1 poin per baris, tanpa gambar)</p>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Judul Section Service</label>
                        <input type="text" name="service_title" value="{{ old('service_title', $config['service_title'] ?? 'Service & Dukungan') }}"
                            class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Daftar Poin Service (satu poin per baris)</label>
                        <textarea name="service_points_text" rows="5"
                            placeholder="Garansi resmi dan dukungan suku cadang original&#10;Instalasi dan uji fungsi oleh teknisi bersertifikat&#10;Training operator & pendampingan perizinan BAPETEN"
                            class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white text-sm">{{ old('service_points_text', implode("\n", $config['service_points'] ?? [])) }}</textarea>
                    </div>
                </div>
            </x-dashboard.card>

            {{-- Pilih Produk untuk Segmen --}}
            <x-dashboard.card x-data="psProductPicker()">
                <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">
                            Pilih Produk {{ $config['label'] ?? strtoupper($slug) }}
                            <span class="ml-2 px-2.5 py-0.5 text-xs rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300" x-text="selectedIds.length + ' dipilih'"></span>
                        </h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Centang produk dari katalog yang ingin ditampilkan di halaman {{ $config['label'] ?? strtoupper($slug) }}</p>
                    </div>
                    <input type="text" x-model="query" placeholder="Cari nama / brand / kategori..."
                        class="w-full sm:w-72 px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                </div>

                {{-- Hidden inputs for selected product IDs --}}
                <template x-for="pid in selectedIds" :key="'pid-' + pid">
                    <input type="hidden" name="product_ids[]" :value="pid">
                </template>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 max-h-96 overflow-y-auto pr-1">
                    <template x-for="prod in filteredProducts()" :key="prod.id">
                        <label
                            class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer transition-colors"
                            :class="isSelected(prod.id) ? 'border-blue-500 bg-blue-50/70 dark:bg-blue-900/20' : 'border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/40 hover:border-slate-300'"
                        >
                            <input type="checkbox" :checked="isSelected(prod.id)" @change="toggle(prod.id)" class="w-4 h-4 rounded text-blue-600">
                            <img :src="prod.image" :alt="prod.name" class="w-12 h-12 rounded-lg object-cover shrink-0 bg-slate-200">
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-semibold text-blue-600 dark:text-blue-400 truncate" x-text="prod.category"></div>
                                <div class="text-sm font-bold text-slate-900 dark:text-white truncate" x-text="prod.name"></div>
                                <div class="text-xs text-slate-500 truncate" x-text="prod.brand || prod.sku"></div>
                            </div>
                        </label>
                    </template>
                </div>
            </x-dashboard.card>

            {{-- Pilih dari Data Instalasi Produk (Centang) --}}
            <x-dashboard.card x-data="psInstallationPicker()">
                <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">
                            Pilih Dokumentasi Instalasi ({{ $config['label'] ?? strtoupper($slug) }})
                            <span class="ml-2 px-2.5 py-0.5 text-xs rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300" x-text="selectedIds.length + ' dipilih'"></span>
                        </h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Centang langsung dari data <strong>Instalasi Produk</strong> yang sudah ada (nama RS/Klinik, lokasi &amp; foto otomatis tampil)</p>
                    </div>
                    <input type="text" x-model="query" placeholder="Cari RS / Klinik / produk / lokasi..."
                        class="w-full sm:w-72 px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                </div>

                <template x-for="iid in selectedIds" :key="'iid-' + iid">
                    <input type="hidden" name="installation_ids[]" :value="iid">
                </template>

                <template x-if="items.length === 0">
                    <p class="text-sm text-slate-500 dark:text-slate-400">Belum ada data di menu Instalasi Produk.</p>
                </template>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 max-h-96 overflow-y-auto pr-1" x-show="items.length > 0">
                    <template x-for="inst in filteredItems()" :key="inst.id">
                        <label
                            class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer transition-colors"
                            :class="isSelected(inst.id) ? 'border-emerald-500 bg-emerald-50/70 dark:bg-emerald-900/20' : 'border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/40 hover:border-slate-300'"
                        >
                            <input type="checkbox" :checked="isSelected(inst.id)" @change="toggle(inst.id)" class="w-4 h-4 rounded text-emerald-600">
                            <img :src="inst.image" :alt="inst.title" class="w-12 h-12 rounded-lg object-cover shrink-0 bg-slate-200">
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-bold text-emerald-600 dark:text-emerald-400 truncate" x-text="inst.institution || 'RS / Klinik Mitra'"></div>
                                <div class="text-sm font-bold text-slate-900 dark:text-white truncate" x-text="inst.title"></div>
                                <div class="text-xs text-slate-500 truncate" x-text="[inst.product, inst.location].filter(Boolean).join(' • ')"></div>
                            </div>
                        </label>
                    </template>
                </div>
            </x-dashboard.card>

            {{-- Upload Foto Instalasi Tambahan (Opsional) --}}
            <x-dashboard.card x-data="psInstallationManager()">
                <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-5">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Upload Foto Instalasi Tambahan (Opsional)</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Tambahkan foto khusus untuk segmen {{ $config['label'] ?? strtoupper($slug) }} jika belum ada di daftar Instalasi Produk di atas (otomatis dikompres, max 5MB)</p>
                </div>

                <template x-if="existing.length > 0">
                    <div class="mb-6">
                        <p class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">Foto instalasi saat ini (<span x-text="existing.length"></span>):</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            <template x-for="(item, index) in existing" :key="item._uid">
                                <div class="bg-slate-50 dark:bg-slate-800 rounded-xl p-3 border border-slate-200 dark:border-slate-700 space-y-2">
                                    <img :src="item.image" :alt="item.caption" class="w-full h-36 object-cover rounded-lg">
                                    <input type="hidden" :name="'existing_installations[' + item._origIdx + '][image]'" :value="item.image">
                                    <input type="text" :name="'existing_installations[' + item._origIdx + '][caption]'" x-model="item.caption"
                                        placeholder="Caption instalasi (contoh: Instalasi X-Ray di Klinik Hewan ...)"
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

                <template x-for="(delIdx, i) in deletedOrigIndices" :key="'del-' + i">
                    <input type="hidden" name="delete_installations[]" :value="delIdx">
                </template>

                <div class="space-y-3">
                    <p class="text-sm font-medium text-slate-700 dark:text-slate-300">Tambah Foto Instalasi Baru:</p>
                    <template x-for="(slot, idx) in newUploads" :key="idx">
                        <div class="flex flex-col md:flex-row gap-3 p-3 bg-slate-50 dark:bg-slate-800/50 rounded-lg border border-slate-200 dark:border-slate-700 items-start">
                            <div class="w-full md:w-2/5">
                                <input type="file" :name="'installation_files[' + idx + ']'" accept="image/jpeg,image/png,image/jpg,image/webp"
                                    @change="onFileChange($event, idx)"
                                    class="w-full text-xs text-slate-600 dark:text-slate-300 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700">
                                <img x-show="slot.preview" :src="slot.preview" class="mt-2 w-24 h-20 object-cover rounded-lg">
                            </div>
                            <div class="w-full flex-1">
                                <input type="text" :name="'installation_captions[' + idx + ']'" x-model="slot.caption"
                                    placeholder="Caption foto instalasi"
                                    class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                            </div>
                            <div class="shrink-0">
                                <button type="button" @click="removeSlot(idx)" class="text-xs font-medium text-red-600 hover:underline py-2 px-2">Hapus</button>
                            </div>
                        </div>
                    </template>

                    <button type="button" @click="addSlot()"
                        class="w-full py-2.5 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-lg text-sm text-slate-600 dark:text-slate-400 hover:border-blue-500 hover:text-blue-600">
                        + Tambah Slot Upload Foto Instalasi
                    </button>
                </div>
            </x-dashboard.card>

            <div class="flex justify-end">
                <button type="submit"
                    class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow transition-colors cursor-pointer">
                    Simpan Segmen {{ $config['label'] ?? strtoupper($slug) }}
                </button>
            </div>
        </div>
    </form>

@push('scripts')
@php
    $psInitData = [
        'selectedIds' => array_values(array_map('intval', $config['product_ids'] ?? [])),
        'selectedInstallationIds' => array_values(array_map('intval', $config['installation_ids'] ?? [])),
        'products' => $allProducts->map(fn ($p) => [
            'id' => (int) $p->id,
            'name' => $p->name,
            'brand' => $p->brand ?? '',
            'sku' => $p->sku ?? '',
            'category' => $p->category->name ?? 'Umum',
            'image' => $p->thumbnail ? asset('storage/' . $p->thumbnail) : 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=200&h=200&fit=crop',
        ])->values()->all(),
        'allInstallations' => ($allInstallations ?? collect())->map(fn ($inst) => [
            'id' => (int) $inst->id,
            'title' => $inst->title ?? '',
            'institution' => $inst->institution_name ?? '',
            'location' => $inst->location ?? '',
            'product' => $inst->product_name ?? '',
            'image' => $inst->image_url,
        ])->values()->all(),
        'flyers' => array_values($config['flyers'] ?? []),
        'busStationPhotos' => array_values($config['bus_station_photos'] ?? []),
        'installations' => array_values($config['installations'] ?? []),
    ];
@endphp
<script>
window.__PS_INIT__ = {!! json_encode($psInitData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) !!};

function psCompressImage(file, maxDimension = 1600, quality = 0.82) {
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

async function psShrinkInput(input) {
    const original = input?.files?.[0];
    if (!original) return null;
    const compressed = await psCompressImage(original);
    if (compressed !== original && typeof DataTransfer !== 'undefined') {
        const dt = new DataTransfer();
        dt.items.add(compressed);
        input.files = dt.files;
    }
    return compressed;
}

function psProductPicker() {
    return {
        query: '',
        products: window.__PS_INIT__.products || [],
        selectedIds: (window.__PS_INIT__.selectedIds || []).map(Number),
        filteredProducts() {
            const q = this.query.trim().toLowerCase();
            if (!q) return this.products;
            return this.products.filter(p =>
                (p.name || '').toLowerCase().includes(q) ||
                (p.brand || '').toLowerCase().includes(q) ||
                (p.category || '').toLowerCase().includes(q) ||
                (p.sku || '').toLowerCase().includes(q)
            );
        },
        isSelected(id) {
            return this.selectedIds.includes(Number(id));
        },
        toggle(id) {
            const num = Number(id);
            const idx = this.selectedIds.indexOf(num);
            if (idx >= 0) this.selectedIds.splice(idx, 1);
            else this.selectedIds.push(num);
        }
    };
}

function psInstallationPicker() {
    return {
        query: '',
        items: window.__PS_INIT__.allInstallations || [],
        selectedIds: (window.__PS_INIT__.selectedInstallationIds || []).map(Number),
        filteredItems() {
            const q = this.query.trim().toLowerCase();
            if (!q) return this.items;
            return this.items.filter(i =>
                (i.title || '').toLowerCase().includes(q) ||
                (i.institution || '').toLowerCase().includes(q) ||
                (i.location || '').toLowerCase().includes(q) ||
                (i.product || '').toLowerCase().includes(q)
            );
        },
        isSelected(id) {
            return this.selectedIds.includes(Number(id));
        },
        toggle(id) {
            const num = Number(id);
            const idx = this.selectedIds.indexOf(num);
            if (idx >= 0) this.selectedIds.splice(idx, 1);
            else this.selectedIds.push(num);
        }
    };
}

function psFlyerManager() {
    const initial = window.__PS_INIT__.flyers || [];
    return {
        existing: initial.map((item, idx) => ({ ...item, _origIdx: idx, _uid: 'flyer-' + idx })),
        deletedOrigIndices: [],
        newUploads: [{ preview: null, title: '', description: '' }],
        removeExisting(idx) {
            if (confirm('Hapus flyer ini?')) {
                const removed = this.existing.splice(idx, 1)[0];
                this.deletedOrigIndices.push(removed._origIdx);
            }
        },
        addSlot() { this.newUploads.push({ preview: null, title: '', description: '' }); },
        removeSlot(idx) { this.newUploads.splice(idx, 1); },
        async onFileChange(event, idx) {
            const file = await psShrinkInput(event.target);
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => { this.newUploads[idx].preview = e.target.result; };
            reader.readAsDataURL(file);
        }
    };
}

function psBusStationManager() {
    const initial = window.__PS_INIT__.busStationPhotos || [];
    return {
        existing: initial.map((item, idx) => ({ ...item, _origIdx: idx, _uid: 'bus-' + idx })),
        deletedOrigIndices: [],
        newUploads: [{ preview: null, caption: '' }],
        removeExisting(idx) {
            if (confirm('Hapus foto Bus Station ini?')) {
                const removed = this.existing.splice(idx, 1)[0];
                this.deletedOrigIndices.push(removed._origIdx);
            }
        },
        addSlot() { this.newUploads.push({ preview: null, caption: '' }); },
        removeSlot(idx) { this.newUploads.splice(idx, 1); },
        async onFileChange(event, idx) {
            const file = await psShrinkInput(event.target);
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => { this.newUploads[idx].preview = e.target.result; };
            reader.readAsDataURL(file);
        }
    };
}

function psInstallationManager() {
    const initial = window.__PS_INIT__.installations || [];
    return {
        existing: initial.map((item, idx) => ({ ...item, _origIdx: idx, _uid: 'inst-' + idx })),
        deletedOrigIndices: [],
        newUploads: [{ preview: null, caption: '' }],
        removeExisting(idx) {
            if (confirm('Hapus foto instalasi ini?')) {
                const removed = this.existing.splice(idx, 1)[0];
                this.deletedOrigIndices.push(removed._origIdx);
            }
        },
        addSlot() { this.newUploads.push({ preview: null, caption: '' }); },
        removeSlot(idx) { this.newUploads.splice(idx, 1); },
        async onFileChange(event, idx) {
            const file = await psShrinkInput(event.target);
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
