<x-layouts.dashboard
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Barcode Kontak']
    ]"
    title="Barcode Kontak"
>
    <x-slot:pageHeader>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-surface-900 dark:text-white">Barcode Kontak (QR WhatsApp)</h1>
                <p class="mt-0.5 text-[13px] text-surface-500 dark:text-surface-400">
                    Upload gambar barcode/QR dan atur keterangan untuk Home, Wilayah Operasional, After Sales (Head Teknisi), dan VISILAB.
                </p>
            </div>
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

    <form action="{{ route('dashboard.contact-barcodes.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach($slots as $key => $slot)
                <x-dashboard.card>
                    <x-slot:header>
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <h3 class="text-sm font-bold text-surface-900 dark:text-white">{{ $slot['group'] }}</h3>
                            </div>
                            <label class="inline-flex items-center gap-2 text-xs font-semibold text-surface-700 dark:text-surface-300 cursor-pointer shrink-0">
                                <input type="hidden" name="slots[{{ $key }}][is_active]" value="0">
                                <input type="checkbox"
                                    name="slots[{{ $key }}][is_active]"
                                    value="1"
                                    style="width:1rem;height:1rem;accent-color:#16a34a;cursor:pointer;"
                                    {{ old("slots.{$key}.is_active", $slot['is_active']) ? 'checked' : '' }}>
                                <span>Tampilkan</span>
                            </label>
                        </div>
                    </x-slot:header>

                    <div class="space-y-4">
                        <div class="flex flex-col sm:flex-row gap-4 items-start">
                            {{-- Preview QR --}}
                            <div style="width:110px;flex-shrink:0;">
                                <div style="width:110px;height:110px;border-radius:0.85rem;border:1px solid #cbd5e1;background:#ffffff;display:flex;align-items:center;justify-content:center;overflow:hidden;padding:0.35rem;">
                                    @if(!empty($slot['image']))
                                        <img src="{{ $slot['image'] }}" alt="{{ $slot['title'] }}" style="width:100%;height:100%;object-fit:contain;display:block;">
                                    @else
                                        <span style="font-size:0.7rem;font-weight:700;color:#94a3b8;text-align:center;">Belum ada<br>Barcode</span>
                                    @endif
                                </div>
                                @if(!empty($slot['image']))
                                    <label class="mt-2 inline-flex items-center gap-1.5 text-xs text-red-600 dark:text-red-400 cursor-pointer">
                                        <input type="checkbox" name="slots[{{ $key }}][remove_image]" value="1" style="accent-color:#dc2626;">
                                        <span>Hapus gambar</span>
                                    </label>
                                @endif
                            </div>

                            {{-- Upload & Badge/Title --}}
                            <div class="flex-1 min-w-0 space-y-3 w-full">
                                <div>
                                    <label class="block text-xs font-semibold text-surface-700 dark:text-surface-300 mb-1">
                                        Upload Gambar Barcode / QR (Rasio 1:1)
                                    </label>
                                    <input type="file"
                                        name="barcode_files[{{ $key }}]"
                                        accept="image/jpeg,image/png,image/jpg,image/webp"
                                        class="block w-full text-xs text-surface-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                                    <p class="text-[11px] text-surface-400 mt-1">JPG/PNG/WebP, maks 5MB. Rekomendasi persegi (mis. 500×500px).</p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-surface-700 dark:text-surface-300 mb-1">Label Badge</label>
                                        <input type="text"
                                            name="slots[{{ $key }}][badge]"
                                            value="{{ old("slots.{$key}.badge", $slot['badge'] ?? '') }}"
                                            placeholder="Contoh: ADMIN CRO"
                                            class="w-full px-3 py-2 text-sm border border-surface-300 dark:border-surface-600 rounded-lg bg-white dark:bg-surface-700 text-surface-900 dark:text-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-surface-700 dark:text-surface-300 mb-1">Judul / Nama Kontak</label>
                                        <input type="text"
                                            name="slots[{{ $key }}][title]"
                                            value="{{ old("slots.{$key}.title", $slot['title'] ?? '') }}"
                                            placeholder="Contoh: Admin CRO"
                                            class="w-full px-3 py-2 text-sm border border-surface-300 dark:border-surface-600 rounded-lg bg-white dark:bg-surface-700 text-surface-900 dark:text-white">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-surface-700 dark:text-surface-300 mb-1">Keterangan (Opsional)</label>
                            <textarea
                                name="slots[{{ $key }}][description]"
                                rows="2"
                                placeholder="Tulis keterangan singkat kontak / nomor / layanan..."
                                class="w-full px-3 py-2 text-sm border border-surface-300 dark:border-surface-600 rounded-lg bg-white dark:bg-surface-700 text-surface-900 dark:text-white">{{ old("slots.{$key}.description", $slot['description'] ?? '') }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-surface-700 dark:text-surface-300 mb-1">Nomor / Link WhatsApp</label>
                                <input type="text"
                                    name="slots[{{ $key }}][whatsapp]"
                                    value="{{ old("slots.{$key}.whatsapp", $slot['whatsapp'] ?? '') }}"
                                    placeholder="6281261457547 atau https://wa.me/..."
                                    class="w-full px-3 py-2 text-sm border border-surface-300 dark:border-surface-600 rounded-lg bg-white dark:bg-surface-700 text-surface-900 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-surface-700 dark:text-surface-300 mb-1">Teks Tombol WA</label>
                                <input type="text"
                                    name="slots[{{ $key }}][button_text]"
                                    value="{{ old("slots.{$key}.button_text", $slot['button_text'] ?? 'Klik WA') }}"
                                    placeholder="Klik WA"
                                    class="w-full px-3 py-2 text-sm border border-surface-300 dark:border-surface-600 rounded-lg bg-white dark:bg-surface-700 text-surface-900 dark:text-white">
                            </div>
                        </div>
                    </div>
                </x-dashboard.card>
            @endforeach
        </div>

        <div class="mt-6 flex justify-end">
            <button type="submit"
                class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-lg shadow transition-colors cursor-pointer">
                Simpan Semua Barcode Kontak
            </button>
        </div>
    </form>
</x-layouts.dashboard>
