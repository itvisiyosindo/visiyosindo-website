<x-layouts.frontend :title="'Portal Business Partner - ' . config('app.name')">
    @php
        $initialTab = request()->query('tab', 'card');
    @endphp
    <style>
        .bpp-hero {
            padding: 7.5rem 0 2.75rem;
            background: linear-gradient(145deg, #0b1220 0%, #1e3a8a 55%, #0e7490 100%);
            color: #ffffff;
        }
        .bpp-wrap { max-width: 80rem; margin: 0 auto; padding: 0 1.25rem; }
        .bpp-body { padding: 2.25rem 0 5rem; background: #f8fafc; min-height: 60vh; }
        html.dark .bpp-body { background: #0b1120; }
        .bpp-tabs { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1.75rem; }
        .bpp-tab {
            padding: 0.62rem 1.15rem; border-radius: 999px; border: 1px solid #cbd5e1;
            background: #ffffff; color: #334155; font-size: 0.84rem; font-weight: 700; cursor: pointer;
            transition: all 0.2s ease;
        }
        html.dark .bpp-tab { background: #111c32; border-color: #334155; color: #cbd5e1; }
        .bpp-tab.is-active {
            background: linear-gradient(135deg, #2563eb, #06b6d4); color: #ffffff; border-color: transparent;
            box-shadow: 0 8px 20px -8px rgba(37, 99, 235, 0.55);
        }
        .bpp-card {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1.35rem; padding: 1.5rem;
            box-shadow: 0 12px 24px -18px rgba(15, 23, 42, 0.12);
        }
        html.dark .bpp-card { background: #111c32; border-color: rgba(255, 255, 255, 0.08); box-shadow: none; }

        /* Digital Membership Card */
        .bpp-id-card {
            position: relative; width: 100%; max-width: 28rem; aspect-ratio: 1.586 / 1;
            border-radius: 1.25rem; overflow: hidden; color: #ffffff; padding: 1.4rem 1.55rem;
            display: flex; flex-direction: column; justify-content: space-between;
            background: linear-gradient(135deg, #0b1220 0%, #1d4ed8 55%, #0891b2 100%);
            box-shadow: 0 24px 48px -18px rgba(15, 23, 42, 0.55);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .bpp-id-card::before {
            content: ""; position: absolute; inset: 0; opacity: 0.18; pointer-events: none;
            background-image: url('/assets/images/member-card/front.jpg');
            background-size: cover; background-position: center;
        }
        .bpp-id-card > * { position: relative; z-index: 2; }
        .bpp-grid-3 { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.25rem; }
        @media (min-width: 640px) { .bpp-grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (min-width: 1024px) { .bpp-grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        .bpp-res-card {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1.2rem; padding: 1.25rem;
            display: flex; flex-direction: column; justify-content: space-between; gap: 0.85rem;
        }
        html.dark .bpp-res-card { background: #111c32; border-color: rgba(255, 255, 255, 0.08); }
        .bpp-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.4rem;
            padding: 0.6rem 1.1rem; border-radius: 0.75rem; border: 0; cursor: pointer;
            font-size: 0.82rem; font-weight: 700; color: #ffffff; text-decoration: none;
            background: linear-gradient(135deg, #2563eb, #06b6d4);
        }
        .bpp-input, .bpp-select, .bpp-textarea {
            width: 100%; padding: 0.62rem 0.85rem; border-radius: 0.7rem;
            border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; font-size: 0.86rem;
        }
        html.dark .bpp-input, html.dark .bpp-select, html.dark .bpp-textarea {
            background: #0f172a; border-color: #334155; color: #f8fafc;
        }
        @media print {
            nav, footer, .bpp-hero, .bpp-tabs, .no-print { display: none !important; }
            .bpp-body { padding: 0; background: #ffffff; }
        }
    </style>

    <section class="bpp-hero">
        <div class="bpp-wrap" style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
            <div>
                <div style="font-size: 0.76rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #bae6fd;">
                    VISILAB ACADEMY &bull; {{ $application->category_label }}
                </div>
                <h1 style="margin: 0.35rem 0 0.25rem; font-size: clamp(1.5rem, 3vw, 2.15rem); font-weight: 800;">
                    Selamat Datang, {{ $application->full_name }}
                </h1>
                <p style="margin: 0; font-size: 0.88rem; color: #cbd5e1;">
                    Partner ID: <strong style="color: #38bdf8;">{{ $application->partner_id }}</strong>
                    @if($application->expires_at)
                        &bull; Berlaku s/d <strong>{{ $application->expires_at->format('d M Y') }}</strong>
                    @endif
                </p>
            </div>
            <div style="display: flex; flex-wrap: wrap; gap: 0.6rem;">
                <a href="{{ route('student.dashboard') }}" class="bpp-btn" style="background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.28);">
                    Portal Visi Academy →
                </a>
                <a href="{{ route('products') }}" class="bpp-btn" style="background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.28);">
                    Katalog Publik VYM
                </a>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="bpp-btn" style="background: rgba(239,68,68,0.22); border: 1px solid rgba(252,165,165,0.4);">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </section>

    <section class="bpp-body" x-data="{ tab: @js($initialTab), catalogSearch: '' }">
        <div class="bpp-wrap">
            @if(session('success'))
                <div class="no-print" style="margin-bottom: 1.25rem; padding: 0.95rem 1.2rem; border-radius: 0.95rem; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.88rem; font-weight: 600;">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="no-print" style="margin-bottom: 1.25rem; padding: 0.95rem 1.2rem; border-radius: 0.95rem; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; font-size: 0.86rem;">
                    @foreach($errors->all() as $err)<div>{{ $err }}</div>@endforeach
                </div>
            @endif

            {{-- Navigation Tabs --}}
            <div class="bpp-tabs">
                <button type="button" class="bpp-tab" :class="tab === 'card' && 'is-active'" @click="tab = 'card'">Digital Card &amp; Info</button>
                <button type="button" class="bpp-tab" :class="tab === 'catalog' && 'is-active'" @click="tab = 'catalog'">Katalog &amp; Harga ({{ $catalogItems->count() }})</button>
                <button type="button" class="bpp-tab" :class="tab === 'toolkit' && 'is-active'" @click="tab = 'toolkit'">Brosur, Promosi &amp; Knowledge ({{ $brochureItems->count() + $promoItems->count() + $knowledgeItems->count() }})</button>
                <button type="button" class="bpp-tab" :class="tab === 'training' && 'is-active'" @click="tab = 'training'">Training &amp; Webinar</button>
                <button type="button" class="bpp-tab" :class="tab === 'projects' && 'is-active'" @click="tab = 'projects'">Project Funnel &amp; Credit ({{ $projects->count() }})</button>
                <button type="button" class="bpp-tab" :class="tab === 'terms' && 'is-active'" @click="tab = 'terms'">Ketentuan &amp; Statement</button>
            </div>

            {{-- TAB 1: Digital Card & Info --}}
            <div x-show="tab === 'card'" x-cloak>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 1.5rem; align-items: start;">
                    <div class="bpp-card">
                        <h2 style="margin: 0 0 1rem; font-size: 1.1rem; font-weight: 800;" class="text-slate-900 dark:text-white">Business Digital Membership Card</h2>
                        <div class="bpp-id-card">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 0.75rem;">
                                <div>
                                    <div style="font-size: 0.68rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: #bae6fd;">PT VISI YOSINDO MEDIKAL</div>
                                    <div style="font-size: 1.02rem; font-weight: 900; letter-spacing: 0.03em;">VISILAB ACADEMY</div>
                                </div>
                                <span style="padding: 0.25rem 0.7rem; border-radius: 999px; background: rgba(255,255,255,0.2); font-size: 0.68rem; font-weight: 800; text-transform: uppercase;">
                                    {{ $application->category_label }}
                                </span>
                            </div>

                            <div>
                                <div style="font-size: 0.66rem; text-transform: uppercase; letter-spacing: 0.08em; color: #cbd5e1;">Partner ID</div>
                                <div style="font-size: 1.25rem; font-weight: 900; letter-spacing: 0.08em; color: #38bdf8;">{{ $application->partner_id }}</div>
                            </div>

                            <div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 0.75rem;">
                                <div>
                                    <div style="font-size: 1rem; font-weight: 800; line-height: 1.2;">{{ $application->full_name }}</div>
                                    <div style="font-size: 0.74rem; color: #e2e8f0;">{{ $application->company_name ?: $application->job_status }}</div>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-size: 0.62rem; text-transform: uppercase; color: #cbd5e1;">Valid Thru</div>
                                    <div style="font-size: 0.8rem; font-weight: 800;">{{ $application->expires_at?->format('m/Y') ?? '-' }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="no-print" style="margin-top: 1.15rem; display: flex; gap: 0.65rem;">
                            <button type="button" onclick="window.print()" class="bpp-btn">Cetak / Simpan PDF Kartu</button>
                        </div>
                    </div>

                    <div class="bpp-card no-print">
                        <h2 style="margin: 0 0 1rem; font-size: 1.1rem; font-weight: 800;" class="text-slate-900 dark:text-white">Ringkasan Keanggotaan</h2>
                        <div style="display: grid; gap: 0.7rem; font-size: 0.88rem;" class="text-slate-700 dark:text-slate-300">
                            <div><strong>Status:</strong> <span style="color: #059669; font-weight: 700;">Aktif ({{ $application->category_label }})</span></div>
                            <div><strong>Tipe Entitas:</strong> {{ $application->entity_type_label }}</div>
                            <div><strong>Email:</strong> {{ $application->email }}</div>
                            <div><strong>Telepon/WA:</strong> {{ $application->phone }}</div>
                            <div><strong>Rekening:</strong> {{ $application->bank_name }} - {{ $application->bank_account_number }} (a.n. {{ $application->bank_account_name }})</div>
                            <div><strong>Aktif Sejak:</strong> {{ $application->approved_at?->format('d M Y') ?? '-' }}</div>
                            <div><strong>Masa Berlaku:</strong> {{ $application->expires_at?->format('d M Y') ?? '-' }}</div>
                            <div><strong>Saldo Credit Komisi Tersedia:</strong> <strong style="color: #2563eb;">Rp {{ number_format($availableCredit, 0, ',', '.') }}</strong></div>
                        </div>

                        <hr style="margin: 1.25rem 0; border: 0; border-top: 1px solid rgba(148,163,184,0.25);">
                        <h3 style="margin: 0 0 0.65rem; font-size: 0.95rem; font-weight: 800;" class="text-slate-900 dark:text-white">Ganti Password Akun</h3>
                        <form action="{{ route('partner.password.update') }}" method="POST" style="display: grid; gap: 0.6rem;">
                            @csrf
                            <input type="password" name="current_password" required placeholder="Password saat ini" class="bpp-input">
                            <input type="password" name="password" required minlength="8" placeholder="Password baru (min. 8 karakter)" class="bpp-input">
                            <input type="password" name="password_confirmation" required minlength="8" placeholder="Konfirmasi password baru" class="bpp-input">
                            <div>
                                <button type="submit" class="bpp-btn" style="background: #334155;">Simpan Password Baru</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- TAB 2: Katalog & Harga Produk --}}
            <div x-show="tab === 'catalog'" x-cloak>
                <div class="bpp-card" style="margin-bottom: 1.25rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
                    <div>
                        <h2 style="margin: 0 0 0.35rem; font-size: 1.15rem; font-weight: 800;" class="text-slate-900 dark:text-white">Katalog &amp; Harga Produk Khusus Partner</h2>
                        <p style="margin: 0; font-size: 0.86rem;" class="text-slate-600 dark:text-slate-400">Daftar harga mitra, pricelist, dan spesifikasi resmi PT Visi Yosindo Medikal. Untuk kebutuhan negosiasi harga proyek, ajukan melalui tab <strong>Project Funnel &amp; Credit</strong>.</p>
                    </div>
                    <input type="text" x-model="catalogSearch" placeholder="Cari produk atau kategori..." class="bpp-input" style="max-width: 18rem;">
                </div>

                @if($catalogItems->count() > 0)
                    <div class="bpp-grid-3" style="margin-bottom: 2rem;">
                        @foreach($catalogItems as $item)
                            @php $searchHay = strtolower($item->title . ' ' . $item->category_label . ' ' . $item->description); @endphp
                            <div class="bpp-res-card" x-show="!catalogSearch || @js($searchHay).includes(catalogSearch.toLowerCase())">
                                <div>
                                    @if($item->category_label)
                                        <span style="display: inline-block; padding: 0.2rem 0.6rem; border-radius: 999px; font-size: 0.7rem; font-weight: 700; background: #eff6ff; color: #2563eb; margin-bottom: 0.5rem;">{{ $item->category_label }}</span>
                                    @endif
                                    <h3 style="margin: 0 0 0.4rem; font-size: 1rem; font-weight: 800;" class="text-slate-900 dark:text-white">{{ $item->title }}</h3>
                                    @if($item->description)
                                        <p style="margin: 0 0 0.75rem; font-size: 0.84rem;" class="text-slate-600 dark:text-slate-400">{{ $item->description }}</p>
                                    @endif
                                    @if($item->partner_price)
                                        <div style="font-size: 0.92rem; font-weight: 800; color: #059669;">Harga Partner: {{ $item->partner_price }}</div>
                                    @endif
                                    @if($item->retail_price)
                                        <div style="font-size: 0.78rem; color: #64748b;">Harga Acuan / Retail: {{ $item->retail_price }}</div>
                                    @endif
                                </div>
                                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                    @if($item->file_url)
                                        <a href="{{ $item->file_url }}" target="_blank" class="bpp-btn">Unduh Pricelist / File</a>
                                    @endif
                                    @if($item->external_url)
                                        <a href="{{ $item->external_url }}" target="_blank" class="bpp-btn" style="background: #334155;">Buka Link →</a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bpp-card" style="text-align: center; padding: 2rem; margin-bottom: 1.75rem;">
                        <p style="margin: 0 0 0.75rem; font-weight: 700;" class="text-slate-700 dark:text-slate-300">Pricelist khusus partner sedang diperbarui oleh tim Product/Accounting.</p>
                        <a href="{{ route('products') }}" class="bpp-btn">Lihat Katalog Produk VYM →</a>
                    </div>
                @endif

                @if(isset($companyProducts) && $companyProducts->count() > 0)
                    <h3 style="margin: 0 0 0.9rem; font-size: 1.05rem; font-weight: 800;" class="text-slate-900 dark:text-white">Referensi Katalog Produk PT Visi Yosindo Medikal</h3>
                    <div class="bpp-grid-3">
                        @foreach($companyProducts as $prod)
                            @php $prodHay = strtolower($prod->name . ' ' . $prod->brand . ' ' . ($prod->category?->name ?? '')); @endphp
                            <div class="bpp-res-card" x-show="!catalogSearch || @js($prodHay).includes(catalogSearch.toLowerCase())">
                                <div>
                                    @if($prod->category?->name)
                                        <span style="display: inline-block; padding: 0.2rem 0.6rem; border-radius: 999px; font-size: 0.7rem; font-weight: 700; background: #ecfeff; color: #0891b2; margin-bottom: 0.5rem;">{{ $prod->category->name }}</span>
                                    @endif
                                    <h4 style="margin: 0 0 0.35rem; font-size: 0.96rem; font-weight: 800;" class="text-slate-900 dark:text-white">{{ $prod->name }}</h4>
                                    @if($prod->brand || $prod->sku)
                                        <div style="font-size: 0.76rem; color: #64748b; margin-bottom: 0.45rem;">{{ $prod->brand }}{{ $prod->sku ? ' • SKU: ' . $prod->sku : '' }}</div>
                                    @endif
                                    @if($prod->short_description)
                                        <p style="margin: 0; font-size: 0.82rem;" class="text-slate-600 dark:text-slate-400">{{ \Illuminate\Support\Str::limit(strip_tags($prod->short_description), 120) }}</p>
                                    @endif
                                </div>
                                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                    <a href="{{ route('product.detail', $prod->slug) }}" target="_blank" class="bpp-btn">Spesifikasi Produk →</a>
                                    @if($prod->brochure_link)
                                        <a href="{{ $prod->brochure_link }}" target="_blank" class="bpp-btn" style="background: #334155;">Brosur</a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- TAB 3: Brosur, Konten Promosi & Product Knowledge --}}
            <div x-show="tab === 'toolkit'" x-cloak>
                @foreach([
                    ['title' => 'Materi Product Knowledge', 'items' => $knowledgeItems],
                    ['title' => 'Brosur Resmi Produk', 'items' => $brochureItems],
                    ['title' => 'Konten Promosi & Sales Toolkit', 'items' => $promoItems],
                ] as $group)
                    <div style="margin-bottom: 2rem;">
                        <h3 style="margin: 0 0 0.9rem; font-size: 1.1rem; font-weight: 800;" class="text-slate-900 dark:text-white">{{ $group['title'] }}</h3>
                        @if($group['items']->count() > 0)
                            <div class="bpp-grid-3">
                                @foreach($group['items'] as $item)
                                    <div class="bpp-res-card">
                                        <div>
                                            @if($item->category_label)
                                                <span style="display: inline-block; padding: 0.2rem 0.6rem; border-radius: 999px; font-size: 0.7rem; font-weight: 700; background: #ecfeff; color: #0891b2; margin-bottom: 0.5rem;">{{ $item->category_label }}</span>
                                            @endif
                                            <h4 style="margin: 0 0 0.35rem; font-size: 0.98rem; font-weight: 800;" class="text-slate-900 dark:text-white">{{ $item->title }}</h4>
                                            @if($item->description)
                                                <p style="margin: 0; font-size: 0.83rem;" class="text-slate-600 dark:text-slate-400">{{ $item->description }}</p>
                                            @endif
                                        </div>
                                        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                            @if($item->file_url)
                                                <a href="{{ $item->file_url }}" target="_blank" class="bpp-btn">Unduh Materi</a>
                                            @endif
                                            @if($item->external_url)
                                                <a href="{{ $item->external_url }}" target="_blank" class="bpp-btn" style="background: #334155;">Buka Tautan →</a>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="bpp-card text-slate-500" style="padding: 1.25rem; font-size: 0.86rem;">Belum ada materi {{ strtolower($group['title']) }} yang diunggah admin.</div>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- TAB 4: Training & Webinar --}}
            <div x-show="tab === 'training'" x-cloak>
                <div class="bpp-card" style="margin-bottom: 1.25rem; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem;">
                    <div>
                        <h2 style="margin: 0 0 0.3rem; font-size: 1.15rem; font-weight: 800;" class="text-slate-900 dark:text-white">Training, Sales Pembekalan &amp; Webinar</h2>
                        <p style="margin: 0; font-size: 0.86rem;" class="text-slate-600 dark:text-slate-400">Ikuti sesi product training, sales coaching, dan webinar resmi Visi Academy.</p>
                    </div>
                    <div style="display: flex; gap: 0.6rem; flex-wrap: wrap;">
                        <a href="{{ route('student.classes') }}" class="bpp-btn">Katalog Kelas Visi Academy →</a>
                        <a href="{{ route('visilab.webinar-edukasi') }}" class="bpp-btn" style="background: #059669;">Webinar Edukasi</a>
                    </div>
                </div>

                @if($trainingItems->count() > 0)
                    <h3 style="margin: 0 0 0.85rem; font-size: 1.05rem; font-weight: 800;" class="text-slate-900 dark:text-white">Sesi Khusus Business Partner</h3>
                    <div class="bpp-grid-3" style="margin-bottom: 1.75rem;">
                        @foreach($trainingItems as $item)
                            <div class="bpp-res-card">
                                <div>
                                    @if($item->event_date)
                                        <span style="display: inline-block; padding: 0.2rem 0.6rem; border-radius: 999px; font-size: 0.7rem; font-weight: 700; background: #f5f3ff; color: #7c3aed; margin-bottom: 0.5rem;">{{ $item->event_date }}</span>
                                    @endif
                                    <h3 style="margin: 0 0 0.35rem; font-size: 0.98rem; font-weight: 800;" class="text-slate-900 dark:text-white">{{ $item->title }}</h3>
                                    @if($item->description)
                                        <p style="margin: 0; font-size: 0.83rem;" class="text-slate-600 dark:text-slate-400">{{ $item->description }}</p>
                                    @endif
                                </div>
                                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                    @if($item->external_url)
                                        <a href="{{ $item->external_url }}" target="_blank" class="bpp-btn">Daftar / Gabung Sesi →</a>
                                    @endif
                                    @if($item->file_url)
                                        <a href="{{ $item->file_url }}" target="_blank" class="bpp-btn" style="background: #334155;">Unduh Modul</a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if(isset($academyPrograms) && $academyPrograms->count() > 0)
                    <h3 style="margin: 0 0 0.85rem; font-size: 1.05rem; font-weight: 800;" class="text-slate-900 dark:text-white">Jadwal Pelatihan &amp; Webinar Visi Academy</h3>
                    <div class="bpp-grid-3">
                        @foreach($academyPrograms as $prog)
                            <div class="bpp-res-card">
                                <div>
                                    <span style="display: inline-block; padding: 0.2rem 0.6rem; border-radius: 999px; font-size: 0.7rem; font-weight: 700; background: {{ $prog->is_webinar ? '#ecfdf5; color: #059669;' : '#eff6ff; color: #2563eb;' }} margin-bottom: 0.5rem;">
                                        {{ $prog->program_type_label }} &bull; {{ $prog->display_schedule }}
                                    </span>
                                    <h4 style="margin: 0 0 0.35rem; font-size: 0.96rem; font-weight: 800;" class="text-slate-900 dark:text-white">{{ $prog->title }}</h4>
                                    @if($prog->description)
                                        <p style="margin: 0 0 0.5rem; font-size: 0.82rem;" class="text-slate-600 dark:text-slate-400">{{ \Illuminate\Support\Str::limit(strip_tags($prog->description), 115) }}</p>
                                    @endif
                                    <div style="font-size: 0.8rem; font-weight: 700; color: #2563eb;">{{ $prog->formatted_price }}</div>
                                </div>
                                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                    <a href="{{ route('student.classes.show', $prog->slug) }}" class="bpp-btn">Detail &amp; Daftar →</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @elseif($trainingItems->count() === 0)
                    <div class="bpp-card text-slate-500" style="text-align: center; padding: 2rem; font-size: 0.86rem;">
                        Jadwal training &amp; webinar terbaru akan segera diumumkan.
                    </div>
                @endif
            </div>

            {{-- TAB 5: Project Registration (Anti Double-Funnel), Negosiasi & Credit --}}
            <div x-show="tab === 'projects'" x-cloak>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
                    <div class="bpp-card">
                        <div style="font-size: 0.74rem; font-weight: 700; text-transform: uppercase; color: #64748b;">Total Proyek Terdaftar</div>
                        <div style="font-size: 1.65rem; font-weight: 900; color: #2563eb; margin-top: 0.25rem;">{{ $projects->count() }}</div>
                    </div>
                    <div class="bpp-card">
                        <div style="font-size: 0.74rem; font-weight: 700; text-transform: uppercase; color: #64748b;">Total Credit Komisi (Closing)</div>
                        <div style="font-size: 1.65rem; font-weight: 900; color: #059669; margin-top: 0.25rem;">Rp {{ number_format($totalCredit, 0, ',', '.') }}</div>
                    </div>
                    <div class="bpp-card">
                        <div style="font-size: 0.74rem; font-weight: 700; text-transform: uppercase; color: #64748b;">Saldo Siap Withdraw</div>
                        <div style="font-size: 1.65rem; font-weight: 900; color: #0891b2; margin-top: 0.25rem;">Rp {{ number_format($availableCredit, 0, ',', '.') }}</div>
                    </div>
                </div>

                {{-- Form Registrasi Proyek --}}
                <div class="bpp-card" style="margin-bottom: 1.5rem;">
                    <h3 style="margin: 0 0 0.35rem; font-size: 1.08rem; font-weight: 800;" class="text-slate-900 dark:text-white">Daftarkan Peluang Proyek (Anti Double-Funnel)</h3>
                    <p style="margin: 0 0 1rem; font-size: 0.84rem;" class="text-slate-600 dark:text-slate-400">Sistem otomatis memeriksa duplikasi instansi &amp; produk sebelum divalidasi oleh Tim Sales/GM VYM.</p>

                    <form action="{{ route('partner.projects.store') }}" method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 0.85rem;">
                        @csrf
                        <input type="text" name="institution_name" required placeholder="Nama RS / Klinik / Instansi *" class="bpp-input">
                        <input type="text" name="product_needed" required placeholder="Produk yang Dibutuhkan (mis: Mobile X-Ray) *" class="bpp-input">
                        <input type="text" name="pic_name" placeholder="Nama PIC Instansi" class="bpp-input">
                        <input type="text" name="pic_contact" placeholder="No. Kontak PIC" class="bpp-input">
                        <input type="number" name="estimated_value" min="0" placeholder="Estimasi Nilai Proyek (Rp)" class="bpp-input">
                        <select name="contribution_type" required class="bpp-select">
                            <option value="information_lead">Information Lead (0,5%)</option>
                            <option value="active_sales_collaboration">Active Sales Collaboration (Maks. 15%)</option>
                        </select>
                        <textarea name="notes" rows="2" placeholder="Catatan kebutuhan, jadwal, atau sumber informasi..." class="bpp-textarea" style="grid-column: 1 / -1;"></textarea>
                        <div style="grid-column: 1 / -1;">
                            <button type="submit" class="bpp-btn">Kirim Registrasi Proyek →</button>
                        </div>
                    </form>
                </div>

                {{-- Daftar Proyek Partner --}}
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    @forelse($projects as $prj)
                        <div class="bpp-card">
                            <div style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 0.75rem; margin-bottom: 0.65rem;">
                                <div>
                                    <span style="font-size: 0.75rem; font-weight: 800; color: #2563eb;">{{ $prj->project_code }}</span>
                                    <h4 style="margin: 0.15rem 0 0; font-size: 1rem; font-weight: 800;" class="text-slate-900 dark:text-white">{{ $prj->institution_name }} — {{ $prj->product_needed }}</h4>
                                </div>
                                <span style="padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.74rem; font-weight: 700; background: #eff6ff; color: #1d4ed8; align-self: flex-start;">
                                    {{ $prj->status_label }}
                                </span>
                            </div>

                            <div style="font-size: 0.83rem; display: flex; flex-wrap: wrap; gap: 1rem; margin-bottom: 0.75rem;" class="text-slate-600 dark:text-slate-400">
                                <span>Skema: <strong>{{ $prj->contribution_label }}</strong></span>
                                @if($prj->estimated_value > 0)
                                    <span>Estimasi: <strong>Rp {{ number_format($prj->estimated_value, 0, ',', '.') }}</strong></span>
                                @endif
                                @if($prj->commission_rate > 0)
                                    <span>Rate Komisi: <strong>{{ rtrim(rtrim(number_format($prj->commission_rate, 2, ',', '.'), '0'), ',') }}%</strong></span>
                                @endif
                                @if($prj->total_credit > 0)
                                    <span style="color: #059669;">Credit Komisi: <strong>Rp {{ number_format($prj->total_credit, 0, ',', '.') }}</strong> (Withdraw: {{ strtoupper($prj->withdraw_status) }})</span>
                                @endif
                            </div>

                            @if($prj->admin_notes)
                                <div style="padding: 0.65rem 0.85rem; border-radius: 0.7rem; background: #fffbeb; border: 1px solid #fde68a; color: #92400e; font-size: 0.8rem; margin-bottom: 0.75rem;">
                                    <strong>Catatan Tim VYM:</strong> {{ $prj->admin_notes }}
                                </div>
                            @endif

                            <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center;">
                                {{-- Pengajuan Negosiasi Harga --}}
                                @if($prj->negotiation_status === 'none' && in_array($prj->status, ['submitted', 'verified', 'in_progress'], true))
                                    <form action="{{ route('partner.projects.negotiation', $prj->id) }}" method="POST" style="display: flex; flex-wrap: wrap; gap: 0.5rem; flex: 1;">
                                        @csrf
                                        <input type="text" name="negotiation_notes" required placeholder="Ajukan negosiasi harga (target harga / alasan)..." class="bpp-input" style="flex: 1; min-width: 14rem;">
                                        <button type="submit" class="bpp-btn" style="background: #d97706;">Ajukan Negosiasi</button>
                                    </form>
                                @elseif($prj->negotiation_status !== 'none')
                                    <span style="font-size: 0.78rem; font-weight: 700; color: #d97706;">
                                        Status Negosiasi Harga: {{ strtoupper($prj->negotiation_status) }}
                                    </span>
                                @endif

                                {{-- Pengajuan Withdraw --}}
                                @if($prj->status === 'won' && $prj->total_credit > 0 && $prj->withdraw_status === 'none')
                                    <form action="{{ route('partner.projects.withdraw', $prj->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bpp-btn" style="background: #059669;">Ajukan Withdraw Credit</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="bpp-card text-slate-500" style="text-align: center; padding: 2rem; font-size: 0.88rem;">
                            Belum ada proyek yang didaftarkan. Gunakan formulir di atas untuk mendaftarkan peluang proyek baru.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- TAB 6: Ketentuan & 14 Poin Digital Statement --}}
            <div x-show="tab === 'terms'" x-cloak>
                <div class="bpp-card">
                    <h2 style="margin: 0 0 0.4rem; font-size: 1.15rem; font-weight: 800;" class="text-slate-900 dark:text-white">Ketentuan &amp; Digital Statement Kemitraan</h2>
                    <p style="margin: 0 0 1.25rem; font-size: 0.84rem;" class="text-slate-600 dark:text-slate-400">
                        Ditandatangani secara elektronik oleh <strong>{{ $application->digital_signature ?: $application->full_name }}</strong>
                        pada {{ $application->agreed_at?->format('d M Y H:i') ?? '-' }}.
                    </p>
                    <ol style="margin: 0; padding-left: 1.25rem; display: flex; flex-direction: column; gap: 0.55rem; font-size: 0.86rem; line-height: 1.6;" class="text-slate-700 dark:text-slate-300">
                        @foreach($statementPoints as $point)
                            <li>{{ $point }}</li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>
</x-layouts.frontend>
