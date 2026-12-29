<x-layouts.dashboard
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Business Partner', 'url' => route('dashboard.business-partners.index')],
        ['label' => 'Katalog & Materi Partner']
    ]"
    title="Katalog & Materi Business Partner"
>
    <x-slot:pageHeader>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white">Katalog, Brosur &amp; Materi Partner</h1>
                <p class="text-slate-600 dark:text-slate-400 mt-1">Kelola Katalog &amp; Harga Produk, Brosur, Konten Promosi, Product Knowledge, serta Training &amp; Webinar khusus Business Partner</p>
            </div>
            <a href="{{ route('dashboard.business-partners.index') }}"
                class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 text-sm font-medium">
                ← Kembali ke Pendaftar
            </a>
        </div>
    </x-slot:pageHeader>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl text-sm font-semibold" style="background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46;">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-6 p-4 rounded-xl text-sm" style="background-color: #fef2f2; border: 1px solid #fecaca; color: #b91c1c;">
            @foreach($errors->all() as $err)<div>{{ $err }}</div>@endforeach
        </div>
    @endif

    {{-- Form Tambah Materi --}}
    <x-dashboard.card class="mb-6">
        <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-4">Tambah Materi / Katalog Baru</h2>
        <form action="{{ route('dashboard.business-partners.resources.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Jenis Materi *</label>
                <select name="type" required class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                    @foreach($types as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Untuk Kategori Partner *</label>
                <select name="for_category" required class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                    <option value="all">Semua (Reseller &amp; Sales Partner)</option>
                    <option value="reseller">Khusus Reseller</option>
                    <option value="sales_partner">Khusus Sales Partner</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Judul *</label>
                <input type="text" name="title" required placeholder="Contoh: Pricelist Alerio Smart 4000 / Modul Product Knowledge"
                    class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Label Kategori Barang (opsional)</label>
                <input type="text" name="category_label" placeholder="Contoh: Mobile X-Ray / DR Panel / USG"
                    class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Harga Partner (opsional, untuk Katalog)</label>
                <input type="text" name="partner_price" placeholder="Contoh: Rp 185.000.000"
                    class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Harga Acuan / Retail (opsional)</label>
                <input type="text" name="retail_price" placeholder="Contoh: Rp 215.000.000"
                    class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Jadwal (opsional, untuk Training/Webinar)</label>
                <input type="text" name="event_date" placeholder="Contoh: 20 Des 2026, 13.00 WIB via Zoom"
                    class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Tautan Eksternal (Zoom / Drive / YouTube, opsional)</label>
                <input type="url" name="external_url" placeholder="https://..."
                    class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Deskripsi Singkat</label>
                <textarea name="description" rows="2" placeholder="Keterangan produk, ketentuan komisi per kategori barang, atau ringkasan materi..."
                    class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white"></textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Upload File (PDF / Gambar / Office, max 10MB)</label>
                <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.xls,.xlsx,.ppt,.pptx"
                    class="w-full text-xs text-slate-600 dark:text-slate-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700">
            </div>
            <div class="md:col-span-2 flex justify-end">
                <button type="submit" class="px-5 py-2.5 rounded-lg text-sm font-semibold cursor-pointer" style="background-color: #2563eb; color: #ffffff;">
                    + Simpan Materi
                </button>
            </div>
        </form>
    </x-dashboard.card>

    {{-- Daftar Materi --}}
    <x-dashboard.card>
        <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-4">Daftar Materi Aktif ({{ $resources->count() }})</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                    <tr>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Judul &amp; Detail</th>
                        <th class="px-4 py-3">Harga / Jadwal</th>
                        <th class="px-4 py-3">Target</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($resources as $res)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-blue-600 dark:text-blue-400">{{ $res->type_label }}</td>
                            <td class="px-4 py-3">
                                <div class="font-bold text-slate-900 dark:text-white">{{ $res->title }}</div>
                                @if($res->description)
                                    <div class="text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($res->description, 90) }}</div>
                                @endif
                                <div class="flex gap-3 mt-1 text-xs">
                                    @if($res->admin_file_url)<a href="{{ $res->admin_file_url }}" target="_blank" class="text-blue-600 hover:underline">Lihat File</a>@endif
                                    @if($res->external_url)<a href="{{ $res->external_url }}" target="_blank" class="text-emerald-600 hover:underline">Buka Link</a>@endif
                                </div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                @if($res->partner_price)<div class="font-bold text-emerald-600">{{ $res->partner_price }}</div>@endif
                                @if($res->retail_price)<div class="text-slate-400">Retail: {{ $res->retail_price }}</div>@endif
                                @if($res->event_date)<div class="text-purple-600 font-semibold">{{ $res->event_date }}</div>@endif
                            </td>
                            <td class="px-4 py-3 text-xs uppercase font-semibold">{{ $res->for_category }}</td>
                            <td class="px-4 py-3 text-right">
                                <form action="{{ route('dashboard.business-partners.resources.destroy', $res->id) }}" method="POST" onsubmit="return confirm('Hapus materi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada materi partner.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-dashboard.card>
</x-layouts.dashboard>
