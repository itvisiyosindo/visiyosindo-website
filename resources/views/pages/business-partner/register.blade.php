<x-layouts.frontend :title="'Daftar Business Partner - ' . config('app.name')">
    <style>
        .bpr-hero {
            padding: 8rem 0 3.25rem;
            background: linear-gradient(145deg, #0b1220 0%, #1e3a8a 55%, #0e7490 100%);
            color: #ffffff;
        }
        .bpr-wrap { max-width: 60rem; margin: 0 auto; padding: 0 1.25rem; }
        .bpr-section { padding: 3rem 0 5rem; background: #f8fafc; }
        html.dark .bpr-section { background: #0b1120; }
        .bpr-card {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1.5rem;
            padding: 1.75rem; margin-bottom: 1.5rem;
            box-shadow: 0 12px 26px -18px rgba(15, 23, 42, 0.12);
        }
        html.dark .bpr-card { background: #111c32; border-color: rgba(255, 255, 255, 0.08); box-shadow: none; }
        .bpr-card-title { margin: 0 0 0.35rem; font-size: 1.15rem; font-weight: 800; color: #0f172a; }
        html.dark .bpr-card-title { color: #ffffff; }
        .bpr-card-sub { margin: 0 0 1.25rem; font-size: 0.85rem; color: #64748b; }
        html.dark .bpr-card-sub { color: #94a3b8; }
        .bpr-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1rem; }
        @media (min-width: 640px) { .bpr-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .bpr-label { display: block; font-size: 0.8rem; font-weight: 700; color: #334155; margin-bottom: 0.35rem; }
        html.dark .bpr-label { color: #cbd5e1; }
        .bpr-input, .bpr-select, .bpr-textarea {
            width: 100%; padding: 0.68rem 0.9rem; border-radius: 0.75rem;
            border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; font-size: 0.9rem;
        }
        html.dark .bpr-input, html.dark .bpr-select, html.dark .bpr-textarea {
            background: #0f172a; border-color: #334155; color: #f8fafc;
        }
        .bpr-file {
            width: 100%; padding: 0.55rem; border-radius: 0.75rem; border: 1px dashed #94a3b8;
            background: #f8fafc; font-size: 0.8rem; color: #334155;
        }
        html.dark .bpr-file { background: #0f172a; border-color: #475569; color: #cbd5e1; }
        .bpr-stmt-box {
            max-height: 15rem; overflow-y: auto; padding: 1rem 1.25rem; border-radius: 0.9rem;
            background: #f8fafc; border: 1px solid #e2e8f0; margin-bottom: 1rem;
        }
        html.dark .bpr-stmt-box { background: #0f172a; border-color: #334155; }
        .bpr-stmt-box ol { margin: 0; padding-left: 1.2rem; font-size: 0.82rem; line-height: 1.55; color: #334155; display: flex; flex-direction: column; gap: 0.45rem; }
        html.dark .bpr-stmt-box ol { color: #cbd5e1; }
        .bpr-submit {
            width: 100%; padding: 1rem 1.5rem; border-radius: 0.95rem; border: 0; cursor: pointer;
            font-size: 0.98rem; font-weight: 800; color: #ffffff;
            background: linear-gradient(135deg, #2563eb, #06b6d4);
            box-shadow: 0 14px 28px -10px rgba(37, 99, 235, 0.55);
        }
        .bpr-req { color: #ef4444; }
    </style>

    <section class="bpr-hero">
        <div class="bpr-wrap">
            <a href="{{ route('business-partner.index') }}" style="color: #bae6fd; font-size: 0.84rem; font-weight: 600; text-decoration: none;">← Kembali ke Info Program</a>
            <h1 style="margin: 0.75rem 0 0.5rem; font-size: clamp(1.75rem, 3.5vw, 2.5rem); font-weight: 800;">Formulir Pendaftaran Business Partner</h1>
            <p style="margin: 0; color: #cbd5e1; font-size: 0.95rem;">VISILAB ACADEMY – Business Partner Membership PT Visi Yosindo Medikal ({{ $bankInfo['fee_formatted'] }})</p>
        </div>
    </section>

    <section class="bpr-section" x-data="{ entityType: @js(old('entity_type', 'individu')), category: @js(old('category', $defaultCategory)) }">
        <div class="bpr-wrap">
            @if($errors->any())
                <div style="margin-bottom: 1.25rem; padding: 1rem 1.25rem; border-radius: 1rem; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; font-size: 0.86rem;">
                    <strong>Mohon periksa kembali data berikut:</strong>
                    <ul style="margin: 0.4rem 0 0; padding-left: 1.2rem;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="bpRegisterForm" action="{{ route('business-partner.register.submit') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- 1. Kategori & Tipe Pendaftar --}}
                <div class="bpr-card">
                    <h2 class="bpr-card-title">1. Kategori Kemitraan &amp; Tipe Pendaftar</h2>
                    <p class="bpr-card-sub">Pilih skema kemitraan dan status entitas (Individu atau Badan Usaha PT/CV).</p>

                    <div class="bpr-grid">
                        <div>
                            <label class="bpr-label">Kategori Kemitraan <span class="bpr-req">*</span></label>
                            <select name="category" x-model="category" required class="bpr-select">
                                <option value="reseller">Reseller (Membeli &amp; Menjual Kembali Produk)</option>
                                <option value="sales_partner">Sales Partner (Pengembangan Peluang &amp; Proyek)</option>
                            </select>
                        </div>
                        <div>
                            <label class="bpr-label">Tipe Pendaftar <span class="bpr-req">*</span></label>
                            <select name="entity_type" x-model="entityType" required class="bpr-select">
                                <option value="individu">Individu / Perorangan</option>
                                <option value="badan_usaha">Badan Usaha (PT / CV)</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- 2. Data Pribadi & Perusahaan --}}
                <div class="bpr-card">
                    <h2 class="bpr-card-title">2. Data Pribadi / PIC &amp; Perusahaan</h2>
                    <p class="bpr-card-sub">Pastikan email aktif karena digunakan untuk notifikasi status &amp; akun login Portal Partner.</p>

                    <div class="bpr-grid">
                        <div>
                            <label class="bpr-label">Nama Lengkap Pemilik / PIC <span class="bpr-req">*</span></label>
                            <input type="text" name="full_name" required value="{{ old('full_name', $user?->name) }}" placeholder="Sesuai KTP" class="bpr-input">
                        </div>
                        <div>
                            <label class="bpr-label">Email Aktif <span class="bpr-req">*</span></label>
                            <input type="email" name="email" required value="{{ old('email', $user?->email) }}" placeholder="email@contoh.com" class="bpr-input">
                        </div>
                        <div>
                            <label class="bpr-label">No. WhatsApp / Telepon <span class="bpr-req">*</span></label>
                            <input type="text" name="phone" required value="{{ old('phone', $user?->phone) }}" placeholder="08xxxxxxxxxx" class="bpr-input">
                        </div>
                        <div>
                            <label class="bpr-label">Status Kerja / Jabatan (atau Bentuk Usaha PT/CV) <span class="bpr-req">*</span></label>
                            <input type="text" name="job_status" required value="{{ old('job_status', $user?->profession) }}" placeholder="Contoh: Direktur / Marketing / Freelance / PT" class="bpr-input">
                        </div>
                        <div>
                            <label class="bpr-label">Nama Perusahaan / Usaha <span x-show="entityType === 'badan_usaha'" class="bpr-req">*</span></label>
                            <input type="text" name="company_name" :required="entityType === 'badan_usaha'" value="{{ old('company_name', $user?->institution) }}" placeholder="Nama PT/CV atau Usaha (opsional untuk Individu)" class="bpr-input">
                        </div>
                        <div>
                            <label class="bpr-label">Nomor NPWP <span class="bpr-req">*</span></label>
                            <input type="text" name="npwp_number" required value="{{ old('npwp_number') }}" placeholder="Nomor NPWP aktif" class="bpr-input">
                        </div>
                    </div>

                    <div style="margin-top: 1rem;">
                        <label class="bpr-label">Alamat Usaha / Domisili Lengkap <span class="bpr-req">*</span></label>
                        <textarea name="address" required rows="3" placeholder="Alamat lengkap beserta kota & provinsi" class="bpr-textarea">{{ old('address', $user?->address) }}</textarea>
                    </div>

                    <div class="bpr-grid" style="margin-top: 1rem;">
                        <div>
                            <label class="bpr-label">Nama Bank <span class="bpr-req">*</span></label>
                            <input type="text" name="bank_name" required value="{{ old('bank_name') }}" placeholder="Contoh: BCA / Mandiri / BRI / BNI" class="bpr-input">
                        </div>
                        <div>
                            <label class="bpr-label">Nomor Rekening <span class="bpr-req">*</span></label>
                            <input type="text" name="bank_account_number" required value="{{ old('bank_account_number') }}" placeholder="Nomor rekening aktif" class="bpr-input">
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <label class="bpr-label">Nama Pemilik Rekening <span class="bpr-req">*</span></label>
                            <input type="text" name="bank_account_name" required value="{{ old('bank_account_name') }}" placeholder="Sesuai buku tabungan / rekening perusahaan" class="bpr-input">
                        </div>
                    </div>
                </div>

                {{-- 3. Upload Dokumen Persyaratan --}}
                <div class="bpr-card">
                    <h2 class="bpr-card-title">3. Upload Dokumen Persyaratan</h2>
                    <p class="bpr-card-sub">Format JPG, PNG, WEBP, atau PDF (maksimal 5MB per file). Dokumen disimpan aman secara privat dan hanya dapat diperiksa oleh Admin PT Visi Yosindo Medikal.</p>

                    <div class="bpr-grid">
                        <div>
                            <label class="bpr-label">KTP Pemilik / PIC <span class="bpr-req">*</span></label>
                            <input type="file" name="ktp_file" required accept=".jpg,.jpeg,.png,.webp,.pdf" class="bpr-file">
                        </div>
                        <div>
                            <label class="bpr-label">NPWP <span class="bpr-req">*</span></label>
                            <input type="file" name="npwp_file" required accept=".jpg,.jpeg,.png,.webp,.pdf" class="bpr-file">
                        </div>

                        <template x-if="entityType === 'badan_usaha'">
                            <div>
                                <label class="bpr-label">Company Profile <span class="bpr-req">*</span></label>
                                <input type="file" name="company_profile_file" required accept=".jpg,.jpeg,.png,.webp,.pdf" class="bpr-file">
                            </div>
                        </template>
                        <template x-if="entityType === 'badan_usaha'">
                            <div>
                                <label class="bpr-label">Akta Perusahaan <span class="bpr-req">*</span></label>
                                <input type="file" name="akta_file" required accept=".jpg,.jpeg,.png,.webp,.pdf" class="bpr-file">
                            </div>
                        </template>
                        <template x-if="entityType === 'badan_usaha'">
                            <div>
                                <label class="bpr-label">NIB (Opsional / Jika Ada)</label>
                                <input type="file" name="nib_file" accept=".jpg,.jpeg,.png,.webp,.pdf" class="bpr-file">
                            </div>
                        </template>
                        <template x-if="entityType === 'badan_usaha'">
                            <div>
                                <label class="bpr-label">Portofolio (Opsional / Jika Ada)</label>
                                <input type="file" name="portfolio_file" accept=".jpg,.jpeg,.png,.webp,.pdf" class="bpr-file">
                            </div>
                        </template>

                        <div style="grid-column: 1 / -1;">
                            <label class="bpr-label">Dokumen Pendukung Lainnya (Opsional)</label>
                            <input type="file" name="supporting_doc_file" accept=".jpg,.jpeg,.png,.webp,.pdf" class="bpr-file">
                        </div>
                    </div>
                </div>

                {{-- 4. Bukti Pembayaran (Opsional saat daftar, bisa menyusul di halaman Cek Status) --}}
                <div class="bpr-card">
                    <h2 class="bpr-card-title">4. Bukti Pembayaran Membership ({{ $bankInfo['fee_formatted'] }})</h2>
                    <p class="bpr-card-sub">
                        Anda dapat langsung mengunggah bukti transfer sekarang atau menyusul melalui halaman <strong>Cek Status Pendaftaran</strong> menggunakan Kode Registrasi Anda.
                        Info rekening resmi: <strong>{{ $bankInfo['bank'] }}</strong> No. Rek <strong>{{ $bankInfo['account_number'] }}</strong> a.n. <strong>{{ $bankInfo['account_name'] }}</strong>
                        (<a href="https://wa.me/{{ $bankInfo['whatsapp'] }}" target="_blank" style="color: #2563eb; font-weight: 600;">Konfirmasi WA {{ $bankInfo['whatsapp_display'] }}</a>).
                    </p>
                    <input type="file" name="payment_proof_file" accept=".jpg,.jpeg,.png,.webp,.pdf" class="bpr-file">
                </div>

                {{-- 5. Digital Statement & Persetujuan --}}
                <div class="bpr-card">
                    <h2 class="bpr-card-title">5. Digital Statement &amp; Persetujuan Syarat Ketentuan</h2>
                    <p class="bpr-card-sub">Baca 14 poin pernyataan persetujuan kemitraan berikut sebelum menandatangani secara digital.</p>

                    <div class="bpr-stmt-box">
                        <ol>
                            @foreach($statementPoints as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ol>
                    </div>

                    <label style="display: flex; align-items: flex-start; gap: 0.65rem; cursor: pointer; margin-bottom: 0.85rem; font-size: 0.88rem; font-weight: 600;" class="text-slate-800 dark:text-slate-200">
                        <input type="checkbox" name="conflict_of_interest_declared" value="1" required {{ old('conflict_of_interest_declared') ? 'checked' : '' }} style="margin-top: 0.2rem; width: 1.1rem; height: 1.1rem;">
                        <span><strong>Deklarasi Conflict of Interest &amp; Kode Etik:</strong> Saya menyatakan bersedia mematuhi Kode Etik Kemitraan dan mendeklarasikan secara jujur apabila terdapat potensi benturan kepentingan (Conflict of Interest) dengan instansi/pelanggan atau pihak terkait.</span>
                    </label>

                    <div style="margin-bottom: 1rem;">
                        <label class="bpr-label">Catatan Deklarasi Conflict of Interest (Opsional — isi jika ada potensi benturan kepentingan)</label>
                        <textarea name="conflict_of_interest_notes" rows="2" placeholder="Kosongkan atau tulis 'Tidak ada' apabila tidak terdapat potensi benturan kepentingan." class="bpr-textarea">{{ old('conflict_of_interest_notes') }}</textarea>
                    </div>

                    <label style="display: flex; align-items: flex-start; gap: 0.65rem; cursor: pointer; margin-bottom: 1rem; font-size: 0.88rem; font-weight: 600;" class="text-slate-800 dark:text-slate-200">
                        <input type="checkbox" name="agreed_statement" value="1" required {{ old('agreed_statement') ? 'checked' : '' }} style="margin-top: 0.2rem; width: 1.1rem; height: 1.1rem;">
                        <span>Saya telah membaca, memahami, dan menyetujui seluruh 14 poin Digital Statement Pernyataan Persetujuan Kemitraan PT Visi Yosindo Medikal.</span>
                    </label>

                    <div>
                        <label class="bpr-label">Tanda Tangan Digital (Ketik Nama Lengkap Anda) <span class="bpr-req">*</span></label>
                        <input type="text" name="digital_signature" required value="{{ old('digital_signature') }}" placeholder="Ketik nama lengkap sebagai tanda tangan elektronik sah" class="bpr-input">
                    </div>
                </div>

                <button id="bpSubmitBtn" type="submit" class="bpr-submit">
                    Kirim Pendaftaran Business Partner →
                </button>
            </form>
        </div>
    </section>

    <script>
        (function () {
            const form = document.getElementById('bpRegisterForm');
            const submitBtn = document.getElementById('bpSubmitBtn');
            if (!form) return;

            // Compress large images client-side before upload so multi-file POST stays well below shared-hosting limits (503)
            function compressImage(file, maxDim = 1500, quality = 0.8) {
                return new Promise((resolve) => {
                    if (!file || file.size <= 300 * 1024 || !file.type || !file.type.startsWith('image/')) {
                        return resolve(file);
                    }
                    const reader = new FileReader();
                    reader.onerror = () => resolve(file);
                    reader.onload = (e) => {
                        const img = new Image();
                        img.onerror = () => resolve(file);
                        img.onload = () => {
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

            let pendingCompresses = 0;

            form.addEventListener('change', async (e) => {
                const input = e.target;
                if (!input || input.type !== 'file' || !input.files || !input.files[0]) return;
                const original = input.files[0];
                if (original.size > 5 * 1024 * 1024 && !original.type.startsWith('image/')) {
                    alert('Ukuran file PDF melebihi 5MB. Mohon kompres PDF terlebih dahulu sebelum mengunggah.');
                    input.value = '';
                    return;
                }
                if (!original.type.startsWith('image/') || typeof DataTransfer === 'undefined') return;

                pendingCompresses++;
                try {
                    const compressed = await compressImage(original);
                    if (compressed !== original) {
                        const dt = new DataTransfer();
                        dt.items.add(compressed);
                        input.files = dt.files;
                    }
                } finally {
                    pendingCompresses = Math.max(0, pendingCompresses - 1);
                }
            });

            form.addEventListener('submit', (e) => {
                if (pendingCompresses > 0) {
                    e.preventDefault();
                    alert('Mohon tunggu sebentar, sistem sedang mengompresi gambar dokumen Anda lalu klik kirim kembali.');
                    return;
                }
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.style.opacity = '0.75';
                    submitBtn.textContent = 'Mengunggah Dokumen & Mengirim Pendaftaran...';
                }
            });
        })();
    </script>
</x-layouts.frontend>
