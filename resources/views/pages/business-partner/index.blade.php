<x-layouts.frontend :title="'Business Partner Membership - ' . config('app.name')">
    {{-- Scoped Business Partner styles (prefix bp-, no Tailwind rebuild needed) --}}
    <style>
        .bp-wrap { max-width: 80rem; margin: 0 auto; padding: 0 1.25rem; position: relative; z-index: 2; }
        @media (min-width: 640px) { .bp-wrap { padding: 0 1.75rem; } }
        @media (min-width: 1024px) { .bp-wrap { padding: 0 2rem; } }

        .bp-hero {
            position: relative; overflow: hidden; padding: 8.5rem 0 5.5rem;
            background: linear-gradient(145deg, #0b1220 0%, #1e3a8a 52%, #0e7490 100%);
            color: #ffffff;
        }
        .bp-hero::before {
            content: ""; position: absolute; inset: 0; pointer-events: none; opacity: 0.24;
            background-image: radial-gradient(rgba(148, 163, 184, 0.35) 1px, transparent 1px);
            background-size: 28px 28px;
        }
        .bp-hero-inner { text-align: center; max-width: 54rem; margin: 0 auto; }
        .bp-pill {
            display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.42rem 1rem; border-radius: 999px;
            background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.24);
            font-size: 0.78rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; color: #bae6fd; margin-bottom: 1.4rem;
        }
        .bp-hero-title {
            margin: 0 0 1.15rem; font-weight: 800; letter-spacing: -0.025em; line-height: 1.12;
            font-size: clamp(2.1rem, 4.4vw, 3.45rem); color: #ffffff;
        }
        .bp-hero-title span {
            background: linear-gradient(90deg, #60a5fa, #22d3ee);
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        .bp-hero-sub { margin: 0 auto 2rem; max-width: 45rem; font-size: clamp(0.98rem, 1.45vw, 1.12rem); line-height: 1.7; color: #cbd5e1; }
        .bp-hero-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 0.85rem; margin-bottom: 2.25rem; }
        .bp-btn-primary {
            display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.9rem 1.75rem; border-radius: 999px;
            font-weight: 700; font-size: 0.94rem; text-decoration: none; color: #ffffff;
            background: linear-gradient(135deg, #2563eb, #06b6d4);
            box-shadow: 0 14px 30px -8px rgba(37, 99, 235, 0.55); transition: transform 0.2s ease;
        }
        .bp-btn-primary:hover { transform: translateY(-2px); }
        .bp-btn-glass {
            display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.9rem 1.6rem; border-radius: 999px;
            font-weight: 700; font-size: 0.92rem; text-decoration: none; color: #ffffff;
            background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.28);
            backdrop-filter: blur(8px); transition: background 0.2s ease;
        }
        .bp-btn-glass:hover { background: rgba(255, 255, 255, 0.2); }
        .bp-fee-strip {
            display: inline-flex; flex-wrap: wrap; justify-content: center; gap: 1.25rem;
            padding: 0.85rem 1.5rem; border-radius: 1.25rem;
            background: rgba(15, 23, 42, 0.55); border: 1px solid rgba(255, 255, 255, 0.14);
            font-size: 0.85rem; color: #e2e8f0;
        }
        .bp-fee-strip strong { color: #38bdf8; }

        .bp-sec-light { padding: 4.75rem 0; background: #ffffff; }
        .bp-sec-muted { padding: 4.75rem 0; background: #f8fafc; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; }
        html.dark .bp-sec-light { background: #0b1120; }
        html.dark .bp-sec-muted { background: #0f172a; border-color: rgba(255, 255, 255, 0.06); }

        .bp-head { text-align: center; max-width: 46rem; margin: 0 auto 3rem; }
        .bp-eyebrow {
            display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.32rem 0.9rem; border-radius: 999px;
            font-size: 0.74rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em;
            background: #eff6ff; color: #2563eb; border: 1px solid #dbeafe; margin-bottom: 0.85rem;
        }
        html.dark .bp-eyebrow { background: rgba(37, 99, 235, 0.16); color: #60a5fa; border-color: rgba(96, 165, 250, 0.28); }
        .bp-title { margin: 0 0 0.75rem; font-weight: 800; letter-spacing: -0.02em; line-height: 1.18; font-size: clamp(1.7rem, 3vw, 2.35rem); color: #0f172a; }
        html.dark .bp-title { color: #ffffff; }
        .bp-title span { background: linear-gradient(90deg, #2563eb, #06b6d4); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .bp-desc { margin: 0; font-size: 0.96rem; line-height: 1.65; color: #475569; }
        html.dark .bp-desc { color: #94a3b8; }

        /* 8 Benefits */
        .bp-grid-4 { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.25rem; }
        @media (min-width: 640px) { .bp-grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (min-width: 1024px) { .bp-grid-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
        .bp-card {
            padding: 1.45rem; border-radius: 1.35rem; background: #ffffff; border: 1px solid #e2e8f0;
            box-shadow: 0 10px 24px -18px rgba(15, 23, 42, 0.14); transition: transform 0.25s ease, border-color 0.25s ease;
        }
        html.dark .bp-card { background: #111c32; border-color: rgba(255, 255, 255, 0.08); box-shadow: none; }
        .bp-card:hover { transform: translateY(-4px); border-color: #60a5fa; }
        .bp-num {
            width: 2.35rem; height: 2.35rem; border-radius: 0.75rem; display: inline-flex; align-items: center; justify-content: center;
            font-size: 0.85rem; font-weight: 800; color: #2563eb; background: #eff6ff; margin-bottom: 0.9rem;
        }
        html.dark .bp-num { background: rgba(37, 99, 235, 0.18); color: #60a5fa; }
        .bp-card h3 { margin: 0 0 0.45rem; font-size: 1rem; font-weight: 700; color: #0f172a; }
        html.dark .bp-card h3 { color: #ffffff; }
        .bp-card p { margin: 0; font-size: 0.85rem; line-height: 1.6; color: #64748b; }
        html.dark .bp-card p { color: #94a3b8; }

        /* Categories 2 col */
        .bp-grid-2 { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.5rem; }
        @media (min-width: 1024px) { .bp-grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .bp-cat-card {
            padding: 2rem; border-radius: 1.5rem; background: #ffffff; border: 1px solid #e2e8f0;
            display: flex; flex-direction: column; justify-content: space-between;
            box-shadow: 0 16px 32px -22px rgba(15, 23, 42, 0.16);
        }
        html.dark .bp-cat-card { background: #111c32; border-color: rgba(255, 255, 255, 0.08); box-shadow: none; }
        .bp-cat-badge {
            display: inline-block; padding: 0.3rem 0.85rem; border-radius: 999px; font-size: 0.74rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 1rem;
        }
        .bp-cat-list { list-style: none; padding: 0; margin: 1.15rem 0 1.65rem; display: flex; flex-direction: column; gap: 0.65rem; }
        .bp-cat-list li { display: flex; gap: 0.6rem; font-size: 0.88rem; color: #334155; line-height: 1.5; }
        html.dark .bp-cat-list li { color: #cbd5e1; }
        .bp-cat-list li span.chk { color: #10b981; font-weight: 800; }

        /* Table */
        .bp-table-wrap { overflow-x: auto; border-radius: 1.25rem; border: 1px solid #e2e8f0; background: #ffffff; }
        html.dark .bp-table-wrap { background: #111c32; border-color: rgba(255, 255, 255, 0.08); }
        .bp-table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
        .bp-table th, .bp-table td { padding: 0.9rem 1.1rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
        html.dark .bp-table th, html.dark .bp-table td { border-bottom-color: rgba(255, 255, 255, 0.08); }
        .bp-table th { background: #f8fafc; font-weight: 700; color: #0f172a; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.05em; }
        html.dark .bp-table th { background: #0f172a; color: #e2e8f0; }
        .bp-table td { color: #334155; }
        html.dark .bp-table td { color: #cbd5e1; }

        /* Steps */
        .bp-steps { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.15rem; }
        @media (min-width: 768px) { .bp-steps { grid-template-columns: repeat(5, minmax(0, 1fr)); } }
        .bp-step {
            padding: 1.35rem; border-radius: 1.25rem; background: #ffffff; border: 1px solid #e2e8f0; text-align: center;
        }
        html.dark .bp-step { background: #111c32; border-color: rgba(255, 255, 255, 0.08); }
        .bp-step-idx {
            width: 2.25rem; height: 2.25rem; border-radius: 999px; margin: 0 auto 0.75rem;
            background: linear-gradient(135deg, #2563eb, #06b6d4); color: #ffffff;
            display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.85rem;
        }
        .bp-step h4 { margin: 0 0 0.35rem; font-size: 0.92rem; font-weight: 700; color: #0f172a; }
        html.dark .bp-step h4 { color: #ffffff; }
        .bp-step p { margin: 0; font-size: 0.8rem; color: #64748b; line-height: 1.5; }
        html.dark .bp-step p { color: #94a3b8; }

        /* Statement Box */
        .bp-statement {
            max-width: 56rem; margin: 0 auto; padding: 2rem; border-radius: 1.5rem;
            background: #ffffff; border: 1px solid #e2e8f0;
        }
        html.dark .bp-statement { background: #111c32; border-color: rgba(255, 255, 255, 0.08); }
        .bp-statement ol { margin: 0; padding-left: 1.25rem; display: flex; flex-direction: column; gap: 0.65rem; font-size: 0.88rem; line-height: 1.6; color: #334155; }
        html.dark .bp-statement ol { color: #cbd5e1; }

        /* Quick Section Nav */
        .bp-subnav {
            background: #ffffff; border-bottom: 1px solid #e2e8f0; padding: 0.85rem 0;
        }
        html.dark .bp-subnav { background: #0f172a; border-color: rgba(255, 255, 255, 0.08); }
        .bp-subnav-links { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 0.5rem; }
        .bp-subnav-link {
            padding: 0.45rem 1rem; border-radius: 999px; font-size: 0.82rem; font-weight: 700;
            color: #334155; background: #f1f5f9; text-decoration: none; transition: all 0.2s ease;
        }
        html.dark .bp-subnav-link { color: #cbd5e1; background: #1e293b; }
        .bp-subnav-link:hover { background: #2563eb; color: #ffffff; }
    </style>

    {{-- 1. Hero & Profil Program --}}
    <section class="bp-hero">
        <div class="bp-wrap">
            @if(session('info'))
                <div style="max-width: 48rem; margin: 0 auto 1.5rem; padding: 0.9rem 1.25rem; border-radius: 1rem; background: rgba(254, 243, 199, 0.95); color: #92400e; font-size: 0.88rem; font-weight: 700; text-align: center;">
                    {{ session('info') }}
                </div>
            @endif
            <div class="bp-hero-inner">
                <span class="bp-pill">VISILAB ACADEMY &bull; PT Visi Yosindo Medikal</span>
                <h1 class="bp-hero-title">
                    Business Partner <span>Membership</span>
                </h1>
                <p class="bp-hero-sub">
                    Platform resmi kemitraan bisnis PT Visi Yosindo Medikal untuk <strong>Reseller</strong> dan <strong>Sales Partner</strong> — memperluas jaringan pemasaran, akses katalog harga mitra, product knowledge, training, webinar, dan peluang proyek alat kesehatan di seluruh Indonesia.
                </p>

                <div class="bp-hero-actions">
                    <a href="{{ route('business-partner.register') }}" class="bp-btn-primary">
                        Daftar Membership Sekarang →
                    </a>
                    <a href="{{ route('business-partner.status') }}" class="bp-btn-glass">
                        Cek Status &amp; Upload Bukti Bayar
                    </a>
                    @auth
                        <a href="{{ route('partner.portal') }}" class="bp-btn-glass">
                            Buka Portal Partner
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="bp-btn-glass">
                            Login Member Partner
                        </a>
                    @endauth
                </div>

                <div class="bp-fee-strip">
                    <span>Biaya Membership: <strong>{{ $bankInfo['fee_formatted'] }}</strong></span>
                    <span>&bull;</span>
                    <span>Masa Berlaku: <strong>1 Tahun Sejak Aktivasi</strong></span>
                    <span>&bull;</span>
                    <span>Fasilitas: <strong>Partner ID &amp; Digital Card Resmi</strong></span>
                </div>
            </div>
        </div>
    </section>

    {{-- Quick Info Menu --}}
    <div class="bp-subnav">
        <div class="bp-wrap">
            <div class="bp-subnav-links">
                <a href="#manfaat" class="bp-subnav-link">Profil &amp; Manfaat</a>
                <a href="#kategori" class="bp-subnav-link">Reseller vs Sales Partner</a>
                <a href="#persyaratan" class="bp-subnav-link">Persyaratan &amp; Tata Cara</a>
                <a href="{{ route('business-partner.register') }}" class="bp-subnav-link">Formulir Registrasi</a>
                <a href="{{ route('business-partner.status') }}" class="bp-subnav-link">Cek Status &amp; Bukti Bayar</a>
            </div>
        </div>
    </div>

    {{-- 2. Tujuan & 8 Benefit Program --}}
    <section id="manfaat" class="bp-sec-light">
        <div class="bp-wrap">
            <div class="bp-head">
                <span class="bp-eyebrow">Tujuan &amp; Manfaat Bergabung</span>
                <h2 class="bp-title">8 Benefit <span>Business Partner</span></h2>
                <p class="bp-desc">
                    Membangun jaringan Business Partner untuk memperluas jangkauan pemasaran, meningkatkan peluang penjualan, dan mengembangkan jaringan pelanggan secara profesional, transparan, dan berkelanjutan.
                </p>
            </div>

            @php
                $benefits = [
                    ['title' => 'Product Knowledge & Update', 'desc' => 'Akses materi spesifikasi produk, pembaruan teknologi, dan keunggulan perangkat medis VYM.'],
                    ['title' => 'Sales & Product Training', 'desc' => 'Pembekalan penjualan dan pemahaman teknis produk oleh tim ahli Visilab Academy.'],
                    ['title' => 'Project Registration & Tracking', 'desc' => 'Sistem registrasi peluang proyek anti double-funnel dengan pemantauan status pipeline.'],
                    ['title' => 'Sales Support & Product Demo', 'desc' => 'Dukungan presentasi, konsultasi teknis, dan koordinasi demonstrasi unit ke instansi.'],
                    ['title' => 'Webinar & Networking', 'desc' => 'Akses webinar edukatif dan jaringan profesional tenaga medis & bisnis kesehatan.'],
                    ['title' => 'Business Consultation', 'desc' => 'Konsultasi strategi pengembangan peluang pasar dan pengadaan alat kesehatan.'],
                    ['title' => 'Sales Toolkit & Promosi', 'desc' => 'Katalog & harga produk khusus mitra, brosur resmi, serta konten promosi siap pakai.'],
                    ['title' => 'Partner ID & Digital Card', 'desc' => 'Nomor identitas mitra resmi dan Business Digital Membership Card berlaku 1 tahun.'],
                ];
            @endphp

            <div class="bp-grid-4">
                @foreach($benefits as $i => $b)
                    <div class="bp-card">
                        <span class="bp-num">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <h3>{{ $b['title'] }}</h3>
                        <p>{{ $b['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. Kategori Reseller vs Sales Partner --}}
    <section id="kategori" class="bp-sec-muted">
        <div class="bp-wrap">
            <div class="bp-head">
                <span class="bp-eyebrow">Kategori Kemitraan</span>
                <h2 class="bp-title">Pilih Skema <span>Kemitraan Anda</span></h2>
                <p class="bp-desc">Dua jalur kemitraan resmi yang dirancang sesuai model bisnis individu maupun badan usaha (PT/CV).</p>
            </div>

            <div class="bp-grid-2">
                {{-- Reseller --}}
                <div class="bp-cat-card">
                    <div>
                        <span class="bp-cat-badge" style="background: #eff6ff; color: #2563eb;">Kategori 01 &bull; Jual Beli Produk</span>
                        <h3 style="margin: 0 0 0.6rem; font-size: 1.5rem; font-weight: 800;" class="text-slate-900 dark:text-white">Reseller</h3>
                        <p class="bp-desc">Mitra yang membeli produk dari PT Visi Yosindo Medikal untuk dijual kembali kepada pelanggan dengan keuntungan berupa margin penjualan.</p>
                        <ul class="bp-cat-list">
                            <li><span class="chk">✓</span> <span>Fokus kerja: membeli dan menjual kembali produk VYM.</span></li>
                            <li><span class="chk">✓</span> <span>Akses Katalog &amp; Harga Khusus Reseller, brosur, dan sales toolkit.</span></li>
                            <li><span class="chk">✓</span> <span>Keuntungan diperoleh dari margin penjualan kembali sesuai ketentuan.</span></li>
                            <li><span class="chk">✓</span> <span>Pengalaman sales tidak wajib (menjadi nilai tambah), Project Registration opsional.</span></li>
                        </ul>
                    </div>
                    <a href="{{ route('business-partner.register', ['category' => 'reseller']) }}" class="bp-btn-primary" style="justify-content: center;">
                        Daftar Sebagai Reseller →
                    </a>
                </div>

                {{-- Sales Partner --}}
                <div class="bp-cat-card">
                    <div>
                        <span class="bp-cat-badge" style="background: #ecfeff; color: #0891b2;">Kategori 02 &bull; Kolaborasi Proyek</span>
                        <h3 style="margin: 0 0 0.6rem; font-size: 1.5rem; font-weight: 800;" class="text-slate-900 dark:text-white">Sales Partner</h3>
                        <p class="bp-desc" style="margin-top: 0.75rem;">
                            Sales Partner, mitra kami dalam kegiatan pemasaran, pengembangan pelanggan, identifikasi kebutuhan, serta pengembangan proyek penjualan berdasarkan ruang lingkup kerja sama yang disetujui PT Visi Yosindo Medikal.
                        </p>
                    </div>
                    <a href="{{ route('business-partner.register', ['category' => 'sales_partner']) }}" class="bp-btn-primary" style="justify-content: center; background: linear-gradient(135deg, #0891b2, #2563eb);">
                        Daftar Sebagai Sales Partner →
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Informasi Persyaratan & Tata Cara Pendaftaran --}}
    <section id="persyaratan" class="bp-sec-light">
        <div class="bp-wrap">
            <div class="bp-head">
                <span class="bp-eyebrow">Persyaratan &amp; Alur</span>
                <h2 class="bp-title">Persyaratan &amp; <span>Tata Cara Pendaftaran</span></h2>
                <p class="bp-desc">Siapkan dokumen persyaratan sesuai tipe pendaftar (Individu atau Badan Usaha PT/CV) sebelum mengisi formulir online.</p>
            </div>

            <div class="bp-table-wrap" style="margin-bottom: 3rem;">
                <table class="bp-table">
                    <thead>
                        <tr>
                            <th>Dokumen / Data Persyaratan</th>
                            <th>Individu</th>
                            <th>Badan Usaha (PT/CV)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>KTP Pemilik / PIC</td><td><strong>Wajib</strong></td><td><strong>Wajib</strong></td></tr>
                        <tr><td>Status Kerja / Jabatan</td><td><strong>Wajib</strong></td><td><strong>Wajib (PT/CV)</strong></td></tr>
                        <tr><td>NPWP</td><td><strong>Wajib</strong></td><td><strong>Wajib</strong></td></tr>
                        <tr><td>Company Profile</td><td>-</td><td><strong>Wajib</strong></td></tr>
                        <tr><td>Akta Perusahaan</td><td>-</td><td><strong>Wajib</strong></td></tr>
                        <tr><td>NIB &amp; Portofolio</td><td>-</td><td>Opsional (jika ada)</td></tr>
                        <tr><td>Alamat Usaha / Domisili &amp; Informasi Rekening</td><td><strong>Wajib</strong></td><td><strong>Wajib</strong></td></tr>
                        <tr><td>Persetujuan Digital Statement &amp; Kode Etik</td><td><strong>Wajib</strong></td><td><strong>Wajib</strong></td></tr>
                        <tr><td>Biaya Pendaftaran Membership</td><td><strong>Rp 100.000 / tahun</strong></td><td><strong>Rp 100.000 / tahun</strong></td></tr>
                        <tr><td>Rekening Pembayaran Resmi</td><td colspan="2"><strong>{{ $bankInfo['bank'] }}</strong> No. Rek <strong>{{ $bankInfo['account_number'] }}</strong> a.n. <strong>{{ $bankInfo['account_name'] }}</strong></td></tr>
                    </tbody>
                </table>
            </div>

            <div class="bp-steps">
                <div class="bp-step">
                    <div class="bp-step-idx">1</div>
                    <h4>Isi Formulir Online</h4>
                    <p>Lengkapi data diri/perusahaan, pilih Reseller atau Sales Partner, dan unggah dokumen wajib.</p>
                </div>
                <div class="bp-step">
                    <div class="bp-step-idx">2</div>
                    <h4>Digital Statement</h4>
                    <p>Baca &amp; setujui 14 poin pernyataan kemitraan beserta tanda tangan digital.</p>
                </div>
                <div class="bp-step">
                    <div class="bp-step-idx">3</div>
                    <h4>Upload Bukti Bayar</h4>
                    <p>Transfer biaya membership Rp100.000/tahun &amp; unggah bukti pembayaran.</p>
                </div>
                <div class="bp-step">
                    <div class="bp-step-idx">4</div>
                    <h4>Verifikasi Admin</h4>
                    <p>Tim VYM memeriksa kelengkapan dokumen, pembayaran, dan menerbitkan Partner ID.</p>
                </div>
                <div class="bp-step">
                    <div class="bp-step-idx">5</div>
                    <h4>Akses Portal Mitra</h4>
                    <p>Login untuk unduh Digital Card, Katalog Harga, Product Knowledge, Training &amp; Project Tracker.</p>
                </div>
            </div>

            <div style="text-align: center; margin-top: 2.5rem;">
                <a href="{{ route('business-partner.register') }}" class="bp-btn-primary">
                    Lanjut ke Formulir Pendaftaran Online →
                </a>
            </div>
        </div>
    </section>
</x-layouts.frontend>
