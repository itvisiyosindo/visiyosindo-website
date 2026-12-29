<x-layouts.frontend :title="'Cek Status Pendaftaran Partner - ' . config('app.name')">
    <style>
        .bps-hero {
            padding: 8rem 0 3.25rem;
            background: linear-gradient(145deg, #0b1220 0%, #1e3a8a 55%, #0e7490 100%);
            color: #ffffff;
        }
        .bps-wrap { max-width: 56rem; margin: 0 auto; padding: 0 1.25rem; }
        .bps-section { padding: 3rem 0 5rem; background: #f8fafc; min-height: 55vh; }
        html.dark .bps-section { background: #0b1120; }
        .bps-card {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1.5rem;
            padding: 1.75rem; margin-bottom: 1.5rem;
            box-shadow: 0 12px 26px -18px rgba(15, 23, 42, 0.12);
        }
        html.dark .bps-card { background: #111c32; border-color: rgba(255, 255, 255, 0.08); box-shadow: none; }
        .bps-badge {
            display: inline-flex; align-items: center; padding: 0.35rem 0.9rem; border-radius: 999px;
            font-size: 0.78rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em;
        }
        .bps-input {
            width: 100%; padding: 0.72rem 0.95rem; border-radius: 0.8rem;
            border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; font-size: 0.92rem;
        }
        html.dark .bps-input { background: #0f172a; border-color: #334155; color: #f8fafc; }
        .bps-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.45rem;
            padding: 0.75rem 1.45rem; border-radius: 0.85rem; border: 0; cursor: pointer;
            font-size: 0.9rem; font-weight: 700; color: #ffffff; text-decoration: none;
            background: linear-gradient(135deg, #2563eb, #06b6d4);
        }
        .bps-meta-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 0.85rem; margin-top: 1.25rem; }
        @media (min-width: 640px) { .bps-meta-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .bps-meta-item { padding: 0.85rem 1rem; border-radius: 0.9rem; background: #f8fafc; border: 1px solid #e2e8f0; }
        html.dark .bps-meta-item { background: #0f172a; border-color: #334155; }
        .bps-meta-lbl { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; color: #64748b; }
        .bps-meta-val { font-size: 0.92rem; font-weight: 700; color: #0f172a; margin-top: 0.2rem; }
        html.dark .bps-meta-val { color: #ffffff; }
        .bps-tracker { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.65rem; margin-top: 1.25rem; }
        @media (min-width: 640px) { .bps-tracker { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
        .bps-track-step { padding: 0.7rem 0.85rem; border-radius: 0.85rem; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.78rem; color: #64748b; }
        html.dark .bps-track-step { background: #0f172a; border-color: #334155; color: #94a3b8; }
        .bps-track-step.is-done { background: #ecfdf5; border-color: #6ee7b7; color: #065f46; font-weight: 700; }
        html.dark .bps-track-step.is-done { background: rgba(16, 185, 129, 0.14); border-color: rgba(52, 211, 153, 0.35); color: #6ee7b7; }
        .bps-track-step.is-current { background: #eff6ff; border-color: #93c5fd; color: #1d4ed8; font-weight: 700; }
        html.dark .bps-track-step.is-current { background: rgba(37, 99, 235, 0.16); border-color: rgba(96, 165, 250, 0.4); color: #93c5fd; }
        .bps-doc-pills { display: flex; flex-wrap: wrap; gap: 0.45rem; margin-top: 1rem; }
        .bps-doc-pill { padding: 0.3rem 0.75rem; border-radius: 999px; font-size: 0.74rem; font-weight: 700; }
    </style>

    <section class="bps-hero">
        <div class="bps-wrap">
            <a href="{{ route('business-partner.index') }}" style="color: #bae6fd; font-size: 0.84rem; font-weight: 600; text-decoration: none;">← Kembali ke Business Partner</a>
            <h1 style="margin: 0.75rem 0 0.45rem; font-size: clamp(1.75rem, 3.5vw, 2.4rem); font-weight: 800;">Status Verifikasi &amp; Pembayaran</h1>
            <p style="margin: 0; color: #cbd5e1; font-size: 0.94rem;">Pantau progres verifikasi pendaftaran Business Partner Membership Anda dan unggah bukti pembayaran.</p>
        </div>
    </section>

    <section class="bps-section">
        <div class="bps-wrap">
            @if(session('success'))
                <div style="margin-bottom: 1.25rem; padding: 1rem 1.25rem; border-radius: 1rem; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.9rem; font-weight: 600;">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div style="margin-bottom: 1.25rem; padding: 1rem 1.25rem; border-radius: 1rem; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; font-size: 0.86rem;">
                    @foreach($errors->all() as $err)
                        <div>{{ $err }}</div>
                    @endforeach
                </div>
            @endif

            {{-- Lookup Form --}}
            <div class="bps-card">
                <form action="{{ route('business-partner.status') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                    <input type="text" name="code" value="{{ $code }}" placeholder="Masukkan Kode Registrasi (contoh: VYM-REG-2026-XXXXXX)" required class="bps-input" style="flex: 1; min-width: 16rem;">
                    <button type="submit" class="bps-btn">Cek Status →</button>
                </form>
                @if($notFound)
                    <p style="margin: 0.85rem 0 0; font-size: 0.86rem; color: #dc2626; font-weight: 600;">
                        Kode registrasi "{{ $code }}" tidak ditemukan. Pastikan kode yang dimasukkan sudah benar.
                    </p>
                @endif
            </div>

            @if($application)
                @php
                    $statusBg = match ($application->status) {
                        'approved' => 'background: #dcfce7; color: #166534;',
                        'rejected', 'suspended' => 'background: #fee2e2; color: #991b1b;',
                        'payment_review' => 'background: #fef3c7; color: #92400e;',
                        default => 'background: #e0f2fe; color: #075985;',
                    };
                @endphp

                <div class="bps-card">
                    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 1.15rem;">
                        <div>
                            <div style="font-size: 0.76rem; font-weight: 700; text-transform: uppercase; color: #64748b;">Kode Registrasi</div>
                            <div style="font-size: 1.35rem; font-weight: 800; color: #2563eb;">{{ $application->registration_code }}</div>
                        </div>
                        <span class="bps-badge" style="{{ $statusBg }}">{{ $application->status_label }}</span>
                    </div>

                    <div class="bps-meta-grid">
                        <div class="bps-meta-item">
                            <div class="bps-meta-lbl">Nama Pendaftar</div>
                            <div class="bps-meta-val">{{ $application->full_name }}</div>
                        </div>
                        <div class="bps-meta-item">
                            <div class="bps-meta-lbl">Kategori &amp; Tipe</div>
                            <div class="bps-meta-val">{{ $application->category_label }} &bull; {{ $application->entity_type_label }}</div>
                        </div>
                        <div class="bps-meta-item">
                            <div class="bps-meta-lbl">Status Pembayaran ({{ $bankInfo['fee_formatted'] }})</div>
                            <div class="bps-meta-val">{{ $application->payment_status_label }}</div>
                        </div>
                        <div class="bps-meta-item">
                            <div class="bps-meta-lbl">Partner ID</div>
                            <div class="bps-meta-val">{{ $application->partner_id ?: 'Menunggu Persetujuan Admin' }}</div>
                        </div>
                    </div>

                    @php
                        $step2Done = in_array($application->payment_status, ['uploaded', 'verified'], true);
                        $step3Done = $application->payment_status === 'verified' || $application->status === 'approved';
                        $step4Done = $application->status === 'approved';
                        $isRejectedOrSuspended = in_array($application->status, ['rejected', 'suspended'], true);
                        $docSummary = [
                            ['label' => 'KTP', 'ok' => ! empty($application->ktp_path)],
                            ['label' => 'NPWP', 'ok' => ! empty($application->npwp_path)],
                        ];
                        if ($application->entity_type === 'badan_usaha') {
                            $docSummary[] = ['label' => 'Company Profile', 'ok' => ! empty($application->company_profile_path)];
                            $docSummary[] = ['label' => 'Akta Perusahaan', 'ok' => ! empty($application->akta_path)];
                        }
                        $docSummary[] = ['label' => 'Digital Statement', 'ok' => (bool) $application->agreed_statement];
                        $docSummary[] = ['label' => 'Bukti Bayar', 'ok' => ! empty($application->payment_proof_path)];
                    @endphp

                    <div class="bps-tracker">
                        <div class="bps-track-step is-done">1. Data &amp; Dokumen Diterima</div>
                        <div class="bps-track-step {{ $step2Done ? 'is-done' : (! $isRejectedOrSuspended ? 'is-current' : '') }}">2. Upload Bukti Bayar</div>
                        <div class="bps-track-step {{ $step3Done ? 'is-done' : ($step2Done && ! $isRejectedOrSuspended ? 'is-current' : '') }}">3. Verifikasi Admin</div>
                        <div class="bps-track-step {{ $step4Done ? 'is-done' : '' }}">4. Aktif &amp; Partner ID</div>
                    </div>

                    <div class="bps-doc-pills">
                        @foreach($docSummary as $ds)
                            <span class="bps-doc-pill" style="{{ $ds['ok'] ? 'background:#dcfce7;color:#166534;' : 'background:#f1f5f9;color:#64748b;' }}">
                                {{ $ds['ok'] ? '✓' : '○' }} {{ $ds['label'] }}
                            </span>
                        @endforeach
                    </div>

                    @if($application->admin_notes)
                        <div style="margin-top: 1.25rem; padding: 1rem 1.15rem; border-radius: 0.9rem; background: #fffbeb; border: 1px solid #fde68a; color: #92400e; font-size: 0.88rem;">
                            <strong>Catatan Admin:</strong> {{ $application->admin_notes }}
                        </div>
                    @endif

                    @if($application->status === 'approved')
                        @php
                            $isOwner = Auth::check() && (
                                (int) Auth::id() === (int) $application->user_id
                                || strtolower((string) Auth::user()->email) === strtolower((string) $application->email)
                            );
                            $loginEmail = $application->user?->email ?: $application->email;
                        @endphp
                        <div style="margin-top: 1.5rem; padding: 1.25rem; border-radius: 1rem; background: #ecfdf5; border: 1px solid #a7f3d0;">
                            <div style="font-weight: 800; color: #065f46; font-size: 1rem; margin-bottom: 0.35rem;">Selamat! Keanggotaan Business Partner Anda Aktif</div>
                            <p style="margin: 0 0 1rem; font-size: 0.86rem; color: #047857;">
                                Partner ID: <strong>{{ $application->partner_id }}</strong>
                                @if($application->expires_at)
                                    &bull; Berlaku hingga <strong>{{ $application->expires_at->format('d M Y') }}</strong>
                                @endif
                            </p>
                            @if($isOwner)
                                <a href="{{ route('partner.portal') }}" class="bps-btn">
                                    Buka Portal Partner &amp; Digital Card →
                                </a>
                            @elseif(Auth::check())
                                <p style="margin: 0 0 0.85rem; font-size: 0.83rem; color: #92400e; background: #fffbeb; padding: 0.65rem 0.9rem; border-radius: 0.7rem; border: 1px solid #fde68a;">
                                    Anda saat ini sedang login sebagai <strong>{{ Auth::user()->email }}</strong>. Silakan logout lalu login menggunakan akun partner <strong>{{ $loginEmail }}</strong> untuk mengakses Portal Partner.
                                </p>
                                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="bps-btn">Logout &amp; Login Akun Partner →</button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="bps-btn">
                                    Login ke Portal Partner ({{ $loginEmail }}) →
                                </a>
                            @endif
                        </div>
                    @elseif(! in_array($application->status, ['rejected', 'suspended'], true))
                        <div style="margin-top: 1.25rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem;">
                            <span style="font-size: 0.82rem; color: #64748b;">Sudah disetujui admin? Klik tombol di samping untuk memuat ulang status terbaru.</span>
                            <a href="{{ route('business-partner.status', ['code' => $application->registration_code]) }}" class="bps-btn" style="padding: 0.5rem 1rem; font-size: 0.82rem;">↻ Muat Ulang Status</a>
                        </div>
                    @endif
                </div>

                {{-- Upload / Re-upload Bukti Pembayaran --}}
                @if(! in_array($application->status, ['approved', 'rejected', 'suspended'], true) && $application->payment_status !== 'verified')
                    <div class="bps-card">
                        <h3 style="margin: 0 0 0.4rem; font-size: 1.1rem; font-weight: 800;" class="text-slate-900 dark:text-white">
                            Upload Bukti Pembayaran ({{ $bankInfo['fee_formatted'] }})
                        </h3>
                        <p style="margin: 0 0 1rem; font-size: 0.86rem;" class="text-slate-600 dark:text-slate-400">
                            Transfer ke <strong>{{ $bankInfo['bank'] }}</strong> No. Rek <strong>{{ $bankInfo['account_number'] }}</strong> a.n. <strong>{{ $bankInfo['account_name'] }}</strong>.
                            {{ $bankInfo['note'] }}
                            <a href="https://wa.me/{{ $bankInfo['whatsapp'] }}?text={{ urlencode('Halo Admin VISILAB, saya ingin konfirmasi rekening pembayaran Business Partner untuk kode ' . $application->registration_code) }}" target="_blank" style="color: #2563eb; font-weight: 700;">Chat WA Admin →</a>
                        </p>

                        <form id="bpPaymentForm" action="{{ route('business-partner.payment-proof') }}" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 0.85rem;">
                            @csrf
                            <input type="hidden" name="registration_code" value="{{ $application->registration_code }}">
                            <div>
                                <label style="display: block; font-size: 0.8rem; font-weight: 700; margin-bottom: 0.3rem;" class="text-slate-700 dark:text-slate-300">Konfirmasi Email Pendaftaran</label>
                                <input type="email" name="email" required value="{{ old('email', Auth::user()?->email) }}" placeholder="Masukkan email yang Anda gunakan saat mendaftar" class="bps-input">
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.8rem; font-weight: 700; margin-bottom: 0.3rem;" class="text-slate-700 dark:text-slate-300">File Bukti Transfer (JPG/PNG/PDF, max 5MB)</label>
                                <input type="file" name="payment_proof_file" required accept=".jpg,.jpeg,.png,.webp,.pdf" class="bps-input">
                            </div>
                            <div>
                                <button id="bpPaymentSubmitBtn" type="submit" class="bps-btn">Unggah Bukti Pembayaran →</button>
                            </div>
                        </form>
                    </div>
                @elseif(in_array($application->status, ['rejected', 'suspended'], true))
                    <div class="bps-card">
                        <h3 style="margin: 0 0 0.4rem; font-size: 1.05rem; font-weight: 800; color: #b91c1c;">
                            {{ $application->status === 'suspended' ? 'Keanggotaan Sedang Ditangguhkan' : 'Pendaftaran Belum Dapat Disetujui' }}
                        </h3>
                        <p style="margin: 0 0 1rem; font-size: 0.86rem;" class="text-slate-600 dark:text-slate-400">
                            Silakan hubungi Admin VISILAB untuk klarifikasi lebih lanjut
                            @if($application->status === 'rejected')
                                atau ajukan pendaftaran ulang setelah melengkapi persyaratan yang diminta.
                            @endif
                        </p>
                        <div style="display: flex; flex-wrap: wrap; gap: 0.65rem;">
                            <a href="https://wa.me/{{ $bankInfo['whatsapp'] }}?text={{ urlencode('Halo Admin VISILAB, saya ingin menanyakan status pendaftaran Business Partner kode ' . $application->registration_code) }}" target="_blank" class="bps-btn" style="background: #16a34a;">Hubungi Admin WA →</a>
                            @if($application->status === 'rejected')
                                <a href="{{ route('business-partner.register') }}" class="bps-btn">Daftar Ulang →</a>
                            @endif
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </section>

    <script>
        (function () {
            const form = document.getElementById('bpPaymentForm');
            const submitBtn = document.getElementById('bpPaymentSubmitBtn');
            if (!form) return;

            form.addEventListener('change', (e) => {
                const input = e.target;
                if (!input || input.type !== 'file' || !input.files || !input.files[0]) return;
                const file = input.files[0];
                if (!file.type || !file.type.startsWith('image/') || file.size <= 300 * 1024 || typeof DataTransfer === 'undefined') return;
                const reader = new FileReader();
                reader.onload = (ev) => {
                    const img = new Image();
                    img.onload = () => {
                        const maxDim = 1500;
                        let { width, height } = img;
                        if (width > maxDim || height > maxDim) {
                            const ratio = Math.min(maxDim / width, maxDim / height);
                            width = Math.round(width * ratio);
                            height = Math.round(height * ratio);
                        }
                        const canvas = document.createElement('canvas');
                        canvas.width = width;
                        canvas.height = height;
                        canvas.getContext('2d').drawImage(img, 0, 0, width, height);
                        canvas.toBlob((blob) => {
                            if (!blob || blob.size >= file.size) return;
                            const dt = new DataTransfer();
                            dt.items.add(new File([blob], file.name.replace(/\.[^/.]+$/, '') + '.jpg', { type: 'image/jpeg', lastModified: Date.now() }));
                            input.files = dt.files;
                        }, 'image/jpeg', 0.8);
                    };
                    img.src = ev.target.result;
                };
                reader.readAsDataURL(file);
            });

            form.addEventListener('submit', () => {
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.style.opacity = '0.75';
                    submitBtn.textContent = 'Mengunggah Bukti Pembayaran...';
                }
            });
        })();
    </script>
</x-layouts.frontend>
