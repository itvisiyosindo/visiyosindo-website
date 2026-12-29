<x-layouts.dashboard
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Business Partner', 'url' => route('dashboard.business-partners.index')],
        ['label' => $application->registration_code]
    ]"
    title="Verifikasi Pendaftar Partner"
>
    <x-slot:pageHeader>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white">{{ $application->full_name }}</h1>
                <p class="text-slate-600 dark:text-slate-400 mt-1">
                    Kode: <strong>{{ $application->registration_code }}</strong>
                    &bull; Status: <strong class="{{ $application->status === 'approved' ? 'text-emerald-600' : ($application->status === 'rejected' || $application->status === 'suspended' ? 'text-red-600' : 'text-amber-600') }}">{{ $application->status_label }}</strong>
                    @if($application->partner_id)
                        &bull; Partner ID: <strong class="text-emerald-600">{{ $application->partner_id }}</strong>
                    @endif
                    @if($application->user)
                        &bull; Akun Login: <strong>{{ $application->user->email }}</strong>
                    @endif
                </p>
            </div>
            <a href="{{ route('dashboard.business-partners.index') }}"
                class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 text-sm font-medium">
                ← Kembali ke Daftar
            </a>
        </div>
    </x-slot:pageHeader>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl text-sm font-semibold" style="background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 rounded-xl text-sm" style="background-color: #fef2f2; border: 1px solid #fecaca; color: #b91c1c;">
            @foreach($errors->all() as $err)<div>{{ $err }}</div>@endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left 2 cols: Data & Dokumen --}}
        <div class="lg:col-span-2 space-y-6">
            <x-dashboard.card>
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-4">Data Pendaftar &amp; Perusahaan</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div><span class="text-xs text-slate-500 block">Kategori Kemitraan</span><strong class="text-slate-900 dark:text-white">{{ $application->category_label }}</strong></div>
                    <div><span class="text-xs text-slate-500 block">Tipe Entitas</span><strong class="text-slate-900 dark:text-white">{{ $application->entity_type_label }}</strong></div>
                    <div><span class="text-xs text-slate-500 block">Email</span><strong class="text-slate-900 dark:text-white">{{ $application->email }}</strong></div>
                    <div><span class="text-xs text-slate-500 block">No. WhatsApp / Telp</span><strong class="text-slate-900 dark:text-white">{{ $application->phone }}</strong></div>
                    <div><span class="text-xs text-slate-500 block">Status Kerja / Jabatan</span><strong class="text-slate-900 dark:text-white">{{ $application->job_status }}</strong></div>
                    <div><span class="text-xs text-slate-500 block">Nama Perusahaan</span><strong class="text-slate-900 dark:text-white">{{ $application->company_name ?: '-' }}</strong></div>
                    <div><span class="text-xs text-slate-500 block">Nomor NPWP</span><strong class="text-slate-900 dark:text-white">{{ $application->npwp_number }}</strong></div>
                    <div><span class="text-xs text-slate-500 block">Rekening</span><strong class="text-slate-900 dark:text-white">{{ $application->bank_name }} - {{ $application->bank_account_number }} (a.n. {{ $application->bank_account_name }})</strong></div>
                    <div class="sm:col-span-2"><span class="text-xs text-slate-500 block">Alamat Lengkap</span><strong class="text-slate-900 dark:text-white">{{ $application->address }}</strong></div>
                    <div class="sm:col-span-2">
                        <span class="text-xs text-slate-500 block">Deklarasi Conflict of Interest &amp; Kode Etik</span>
                        <strong class="{{ $application->conflict_of_interest_declared ? 'text-emerald-600' : 'text-amber-600' }}">
                            {{ $application->conflict_of_interest_declared ? 'Sudah Dideklarasikan' : 'Belum Tercatat (Data Lama)' }}
                        </strong>
                        @if($application->conflict_of_interest_notes)
                            <span class="block text-xs text-slate-600 dark:text-slate-300 mt-0.5">Catatan: {{ $application->conflict_of_interest_notes }}</span>
                        @endif
                    </div>
                    <div class="sm:col-span-2">
                        <span class="text-xs text-slate-500 block">Digital Statement &amp; E-Signature</span>
                        <strong class="text-emerald-600">Disetujui (14 Poin)</strong> — TTD: <strong>{{ $application->digital_signature }}</strong> ({{ $application->agreed_at?->format('d M Y H:i') }})
                    </div>
                </div>
            </x-dashboard.card>

            <x-dashboard.card>
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-4">Dokumen Persyaratan &amp; Bukti Pembayaran</h2>
                @php
                    $docs = [
                        ['key' => 'ktp', 'label' => 'KTP Pemilik / PIC', 'path' => $application->ktp_path],
                        ['key' => 'npwp', 'label' => 'NPWP', 'path' => $application->npwp_path],
                        ['key' => 'company_profile', 'label' => 'Company Profile', 'path' => $application->company_profile_path],
                        ['key' => 'akta', 'label' => 'Akta Perusahaan', 'path' => $application->akta_path],
                        ['key' => 'nib', 'label' => 'NIB', 'path' => $application->nib_path],
                        ['key' => 'portfolio', 'label' => 'Portofolio', 'path' => $application->portfolio_path],
                        ['key' => 'supporting_doc', 'label' => 'Dokumen Pendukung', 'path' => $application->supporting_doc_path],
                        ['key' => 'payment_proof', 'label' => 'Bukti Pembayaran (Rp 100.000)', 'path' => $application->payment_proof_path],
                    ];
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($docs as $d)
                        <div class="p-3 rounded-xl border border-slate-200 dark:border-slate-700 flex items-center justify-between gap-2">
                            <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $d['label'] }}</span>
                            @if($d['path'])
                                <a href="{{ route('dashboard.business-partners.document', [$application->id, $d['key']]) }}" target="_blank"
                                    class="px-3 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold">
                                    Lihat File →
                                </a>
                            @else
                                <span class="text-xs text-slate-400">Tidak diunggah</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </x-dashboard.card>

            @if($application->status === 'approved' && $application->partner_id)
                <x-dashboard.card>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Business Digital Membership Card (Diterbitkan)</h2>
                            <p class="text-xs text-slate-500">Aktif sejak {{ $application->approved_at?->format('d M Y') ?? '-' }} &bull; Berlaku hingga {{ $application->expires_at?->format('d M Y') ?? '-' }}</p>
                        </div>
                        <button type="button" onclick="window.print()" class="px-3 py-1.5 rounded-lg text-xs font-semibold cursor-pointer" style="background-color: #2563eb; color: #ffffff;">
                            Cetak Kartu
                        </button>
                    </div>
                    <div style="position: relative; width: 100%; max-width: 26rem; aspect-ratio: 1.586 / 1; border-radius: 1.15rem; overflow: hidden; color: #ffffff; padding: 1.25rem 1.4rem; display: flex; flex-direction: column; justify-content: space-between; background: linear-gradient(135deg, #0b1220 0%, #1d4ed8 55%, #0891b2 100%); box-shadow: 0 20px 38px -18px rgba(15, 23, 42, 0.55); border: 1px solid rgba(255, 255, 255, 0.2);">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 0.75rem;">
                            <div>
                                <div style="font-size: 0.65rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: #bae6fd;">PT VISI YOSINDO MEDIKAL</div>
                                <div style="font-size: 0.98rem; font-weight: 900; letter-spacing: 0.03em;">VISILAB ACADEMY</div>
                            </div>
                            <span style="padding: 0.22rem 0.65rem; border-radius: 999px; background: rgba(255,255,255,0.2); font-size: 0.65rem; font-weight: 800; text-transform: uppercase;">
                                {{ $application->category_label }}
                            </span>
                        </div>
                        <div>
                            <div style="font-size: 0.62rem; text-transform: uppercase; letter-spacing: 0.08em; color: #cbd5e1;">Partner ID</div>
                            <div style="font-size: 1.18rem; font-weight: 900; letter-spacing: 0.08em; color: #38bdf8;">{{ $application->partner_id }}</div>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 0.75rem;">
                            <div>
                                <div style="font-size: 0.95rem; font-weight: 800; line-height: 1.2;">{{ $application->full_name }}</div>
                                <div style="font-size: 0.72rem; color: #e2e8f0;">{{ $application->company_name ?: $application->job_status }}</div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-size: 0.6rem; text-transform: uppercase; color: #cbd5e1;">Valid Thru</div>
                                <div style="font-size: 0.78rem; font-weight: 800;">{{ $application->expires_at?->format('m/Y') ?? '-' }}</div>
                            </div>
                        </div>
                    </div>
                </x-dashboard.card>
            @endif
        </div>

        {{-- Right col: Aksi Verifikasi --}}
        <div class="space-y-6">
            {{-- Verifikasi Pembayaran --}}
            <x-dashboard.card>
                <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2">1. Verifikasi Pembayaran</h3>
                <p class="text-xs text-slate-500 mb-3">Status saat ini: <strong>{{ $application->payment_status_label }}</strong></p>
                <form action="{{ route('dashboard.business-partners.verify-payment', $application->id) }}" method="POST" class="space-y-3">
                    @csrf
                    <select name="payment_status" class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                        <option value="verified" {{ $application->payment_status === 'verified' ? 'selected' : '' }}>Pembayaran Valid / Terverifikasi</option>
                        <option value="rejected" {{ $application->payment_status === 'rejected' ? 'selected' : '' }}>Bukti Bayar Ditolak (Minta Upload Ulang)</option>
                    </select>
                    <textarea name="admin_notes" rows="2" placeholder="Catatan pembayaran (opsional)"
                        class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">{{ $application->admin_notes }}</textarea>
                    <button type="submit" class="w-full py-2 rounded-lg text-sm font-semibold cursor-pointer" style="background-color: #d97706; color: #ffffff;">
                        Simpan Status Pembayaran
                    </button>
                </form>
            </x-dashboard.card>

            {{-- Approve & Terbitkan Partner ID --}}
            <x-dashboard.card>
                <h3 class="text-base font-bold mb-2" style="color: #047857;">2. Setujui &amp; Terbitkan Partner ID</h3>
                <p class="text-xs text-slate-500 mb-3">
                    Menyetujui pendaftaran akan otomatis menerbitkan <strong>Partner ID</strong>, mengaktifkan <strong>Digital Membership Card (1 tahun)</strong>, dan membuatkan akun login Portal Partner untuk pendaftar.
                </p>
                @if($application->payment_status !== 'verified')
                    <div class="mb-3 p-2.5 rounded-lg text-xs" style="background-color: #fffbeb; border: 1px solid #fde68a; color: #92400e;">
                        <strong>Perhatian:</strong> Pembayaran berstatus <strong>{{ $application->payment_status_label }}</strong>. Pastikan dana Rp100.000 sudah diterima sebelum menyetujui.
                    </div>
                @endif
                <form action="{{ route('dashboard.business-partners.approve', $application->id) }}" method="POST" class="space-y-3">
                    @csrf
                    <textarea name="admin_notes" rows="2" placeholder="Catatan persetujuan (opsional)"
                        class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">{{ $application->admin_notes }}</textarea>
                    <button type="submit" onclick="return confirm('Setujui pendaftaran dan terbitkan Partner ID?')"
                        class="w-full py-2.5 rounded-lg text-sm font-bold cursor-pointer"
                        style="background-color: #059669; color: #ffffff;">
                        ✓ Setujui &amp; Terbitkan Partner ID
                    </button>
                </form>
            </x-dashboard.card>

            {{-- Reject / Suspend --}}
            <x-dashboard.card>
                <h3 class="text-base font-bold mb-2" style="color: #dc2626;">3. Tolak / Tangguhkan</h3>
                <form action="{{ route('dashboard.business-partners.reject', $application->id) }}" method="POST" class="space-y-3">
                    @csrf
                    <select name="status" class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                        <option value="rejected">Tolak Pendaftaran</option>
                        <option value="suspended">Tangguhkan (Suspend) Keanggotaan</option>
                    </select>
                    <textarea name="admin_notes" required rows="2" placeholder="Wajib isi alasan penolakan / penangguhan..."
                        class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white"></textarea>
                    <button type="submit" class="w-full py-2 rounded-lg text-sm font-semibold cursor-pointer" style="background-color: #dc2626; color: #ffffff;">
                        Simpan Penolakan / Suspend
                    </button>
                </form>
            </x-dashboard.card>
        </div>
    </div>
</x-layouts.dashboard>
