<x-layouts.dashboard
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Business Partner']
    ]"
    title="Kelola Business Partner"
>
    <x-slot:pageHeader>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white">Business Partner Membership</h1>
                <p class="text-slate-600 dark:text-slate-400 mt-1">Verifikasi pendaftar Reseller &amp; Sales Partner, cek dokumen, bukti bayar, dan terbitkan Partner ID</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('dashboard.business-partners.resources') }}"
                    class="px-3.5 py-2 rounded-lg bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 text-xs font-semibold">
                    Katalog &amp; Materi Partner
                </a>
                <a href="{{ route('dashboard.business-partners.projects') }}"
                    class="px-3.5 py-2 rounded-lg bg-emerald-50 hover:bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 text-xs font-semibold">
                    Project Funnel &amp; Withdraw
                </a>
                <a href="{{ route('business-partner.index') }}" target="_blank"
                    class="px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold">
                    Halaman Publik →
                </a>
            </div>
        </div>
    </x-slot:pageHeader>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="p-4 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
            <div class="text-xs font-semibold text-slate-500 uppercase">Total Pendaftar</div>
            <div class="text-2xl font-bold text-slate-900 dark:text-white mt-1">{{ $stats['total'] }}</div>
        </div>
        <div class="p-4 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
            <div class="text-xs font-semibold text-amber-600 uppercase">Perlu Verifikasi</div>
            <div class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['pending'] }}</div>
        </div>
        <div class="p-4 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
            <div class="text-xs font-semibold text-emerald-600 uppercase">Partner Aktif</div>
            <div class="text-2xl font-bold text-emerald-600 mt-1">{{ $stats['approved'] }}</div>
        </div>
        <div class="p-4 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
            <div class="text-xs font-semibold text-red-600 uppercase">Ditolak / Suspended</div>
            <div class="text-2xl font-bold text-red-600 mt-1">{{ $stats['rejected'] }}</div>
        </div>
    </div>

    {{-- Filter --}}
    <x-dashboard.card class="mb-6">
        <form method="GET" action="{{ route('dashboard.business-partners.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, kode reg, Partner ID..."
                class="px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
            <select name="category" class="px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                <option value="">Semua Kategori</option>
                <option value="reseller" {{ request('category') === 'reseller' ? 'selected' : '' }}>Reseller</option>
                <option value="sales_partner" {{ request('category') === 'sales_partner' ? 'selected' : '' }}>Sales Partner</option>
            </select>
            <select name="status" class="px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="payment_review" {{ request('status') === 'payment_review' ? 'selected' : '' }}>Verifikasi Pembayaran</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui / Aktif</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Ditangguhkan</option>
            </select>
            <button type="submit" class="px-4 py-2 text-sm font-semibold rounded-lg cursor-pointer" style="background-color: #2563eb; color: #ffffff;">
                Filter
            </button>
        </form>
    </x-dashboard.card>

    {{-- Table --}}
    <x-dashboard.card>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                    <tr>
                        <th class="px-4 py-3">Kode / Partner ID</th>
                        <th class="px-4 py-3">Pendaftar</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Pembayaran</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($applications as $app)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50">
                            <td class="px-4 py-3">
                                <div class="font-bold text-blue-600 dark:text-blue-400">{{ $app->registration_code }}</div>
                                @if($app->partner_id)
                                    <div class="text-xs font-semibold text-emerald-600">{{ $app->partner_id }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-900 dark:text-white">{{ $app->full_name }}</div>
                                <div class="text-xs text-slate-500">{{ $app->email }} &bull; {{ $app->phone }}</div>
                                @if($app->company_name)
                                    <div class="text-xs text-slate-400">{{ $app->company_name }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-800 dark:text-slate-200">{{ $app->category_label }}</div>
                                <div class="text-xs text-slate-500">{{ $app->entity_type_label }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs font-semibold">
                                {{ $app->payment_status_label }}
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $badgeStyle = match ($app->status) {
                                        'approved' => 'background-color: #d1fae5; color: #047857;',
                                        'rejected', 'suspended' => 'background-color: #fee2e2; color: #b91c1c;',
                                        'payment_review' => 'background-color: #fef3c7; color: #b45309;',
                                        default => 'background-color: #dbeafe; color: #1d4ed8;',
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold" style="{{ $badgeStyle }}">{{ $app->status_label }}</span>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-500">{{ $app->created_at->format('d M Y H:i') }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('dashboard.business-partners.show', $app->id) }}"
                                    class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold"
                                    style="background-color: #2563eb; color: #ffffff;">
                                    Periksa &amp; Verifikasi →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-slate-500">Belum ada pendaftar Business Partner.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($applications->hasPages())
            <div class="mt-4">{{ $applications->links() }}</div>
        @endif
    </x-dashboard.card>
</x-layouts.dashboard>
