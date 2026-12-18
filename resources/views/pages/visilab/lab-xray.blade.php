<x-layouts.frontend :title="($page->hero_title ?? 'Lab X-Ray') . ' - Visi Academy'">
    {{-- Scoped styles (prefix vlx-, no Tailwind rebuild needed on cPanel) --}}
    <style>
        .vlx-wrap { max-width: 78rem; margin: 0 auto; padding: 0 1.25rem; position: relative; z-index: 2; }
        @media (min-width: 640px) { .vlx-wrap { padding: 0 1.75rem; } }
        @media (min-width: 1024px) { .vlx-wrap { padding: 0 2rem; } }

        .vlx-hero {
            position: relative; overflow: hidden; padding: 8.5rem 0 4.75rem; text-align: center; color: #ffffff;
            background: linear-gradient(145deg, #0b1220 0%, #164e63 52%, #0f172a 100%);
        }
        .vlx-hero::before {
            content: ""; position: absolute; inset: 0; opacity: 0.22; pointer-events: none;
            background-image: radial-gradient(rgba(103, 232, 249, 0.35) 1px, transparent 1px);
            background-size: 28px 28px;
        }
        .vlx-badge {
            display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.4rem 1rem; border-radius: 999px;
            background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.24);
            font-size: 0.78rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase;
            color: #a5f3fc; margin-bottom: 1.15rem;
        }
        .vlx-title { margin: 0 0 1rem; font-size: clamp(2.1rem, 4.4vw, 3.5rem); font-weight: 800; letter-spacing: -0.025em; line-height: 1.15; }
        .vlx-sub { margin: 0 auto; max-width: 46rem; font-size: 1.05rem; line-height: 1.7; color: #cbd5e1; }

        .vlx-section-light { padding: 4.5rem 0; background: #ffffff; color: #0f172a; }
        html.dark .vlx-section-light { background: #0b1220; color: #f8fafc; }
        .vlx-section-muted { padding: 4.5rem 0; background: #f8fafc; color: #0f172a; border-top: 1px solid #e2e8f0; }
        html.dark .vlx-section-muted { background: #0f172a; color: #f8fafc; border-top-color: rgba(255, 255, 255, 0.08); }

        .vlx-head { text-align: center; max-width: 42rem; margin: 0 auto 3rem; }
        .vlx-eyebrow {
            display: inline-flex; padding: 0.35rem 0.9rem; border-radius: 999px; margin-bottom: 0.85rem;
            font-size: 0.74rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase;
            color: #0e7490; background: #ecfeff; border: 1px solid #cffafe;
        }
        html.dark .vlx-eyebrow { color: #67e8f9; background: rgba(6, 182, 212, 0.16); border-color: rgba(34, 211, 238, 0.28); }
        .vlx-h2 { margin: 0 0 0.6rem; font-size: clamp(1.6rem, 3vw, 2.3rem); font-weight: 800; letter-spacing: -0.02em; }
        .vlx-desc { margin: 0; font-size: 0.96rem; line-height: 1.65; color: #64748b; }
        html.dark .vlx-desc { color: #94a3b8; }

        /* Keunggulan Cards */
        .vlx-adv-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.5rem; }
        @media (min-width: 768px) { .vlx-adv-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        .vlx-adv-card {
            padding: 1.75rem; border-radius: 1.35rem; background: #f8fafc; border: 1px solid #e2e8f0;
            display: flex; flex-direction: column; gap: 0.9rem;
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }
        html.dark .vlx-adv-card { background: #111c32; border-color: rgba(255, 255, 255, 0.09); }
        .vlx-adv-card:hover { transform: translateY(-4px); border-color: #67e8f9; box-shadow: 0 18px 36px -20px rgba(8, 145, 178, 0.28); }
        .vlx-adv-num {
            width: 2.6rem; height: 2.6rem; border-radius: 0.85rem;
            background: linear-gradient(135deg, #06b6d4, #2563eb); color: #ffffff;
            display: inline-flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.95rem;
        }
        .vlx-adv-text { margin: 0; font-size: 0.96rem; line-height: 1.6; font-weight: 600; color: #1e293b; }
        html.dark .vlx-adv-text { color: #e2e8f0; }

        /* Photo Galleries */
        .vlx-photo-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.5rem; }
        @media (min-width: 640px) { .vlx-photo-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (min-width: 1024px) { .vlx-photo-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        .vlx-photo-card {
            padding: 0; text-align: left; overflow: hidden; border-radius: 1.35rem; cursor: zoom-in;
            background: #ffffff; border: 1px solid #e2e8f0;
            box-shadow: 0 12px 26px -18px rgba(15, 23, 42, 0.14);
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }
        html.dark .vlx-photo-card { background: #111c32; border-color: rgba(255, 255, 255, 0.09); box-shadow: none; }
        .vlx-photo-card:hover { transform: translateY(-4px); border-color: #67e8f9; box-shadow: 0 20px 38px -18px rgba(8, 145, 178, 0.25); }
        .vlx-photo-thumb { width: 100%; aspect-ratio: 4 / 3; overflow: hidden; background: #0f172a; position: relative; }
        .vlx-photo-thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.45s ease; }
        .vlx-photo-card:hover .vlx-photo-thumb img { transform: scale(1.05); }
        .vlx-photo-cap { padding: 1rem 1.15rem; font-size: 0.9rem; font-weight: 700; color: #0f172a; line-height: 1.4; }
        html.dark .vlx-photo-cap { color: #f1f5f9; }

        .vlx-empty {
            max-width: 36rem; margin: 0 auto; text-align: center; padding: 2.75rem 1.5rem;
            border-radius: 1.5rem; border: 1.5px dashed #cbd5e1; background: rgba(248, 250, 252, 0.7);
        }
        html.dark .vlx-empty { background: rgba(15, 23, 42, 0.55); border-color: #334155; }

        /* CTA */
        .vlx-cta {
            padding: 4.5rem 0; text-align: center; color: #ffffff;
            background: linear-gradient(135deg, #0e7490 0%, #1d4ed8 100%);
        }
        .vlx-cta-btn {
            display: inline-flex; align-items: center; gap: 0.55rem; padding: 0.95rem 1.85rem; border-radius: 999px;
            background: #ffffff; color: #0f172a; font-weight: 800; font-size: 0.94rem; text-decoration: none;
            box-shadow: 0 14px 30px -12px rgba(2, 6, 23, 0.45); transition: transform 0.2s ease;
        }
        .vlx-cta-btn:hover { transform: translateY(-2px); }

        /* Lightbox */
        .vlx-lightbox {
            position: fixed; inset: 0; z-index: 9999; background: rgba(2, 6, 23, 0.92);
            backdrop-filter: blur(6px); display: flex; align-items: center; justify-content: center; padding: 1.5rem;
        }
    </style>

    <div x-data="{ lbImg: null, lbCap: '' }" @keydown.escape.window="lbImg = null">
        {{-- Hero Section --}}
        <section class="vlx-hero">
            <x-frontend.hero-banner-bg :image="asset('assets/images/hero-banners/hero-visi-academy.jpg')" tint="rgba(23, 37, 84, 0.68)" />
            <div class="vlx-wrap">
                <span class="vlx-badge"><span class="notranslate" translate="no">Visi Academy</span> &bull; VISILAB</span>
                <h1 class="vlx-title">{{ $page->hero_title ?? 'Lab X-Ray' }}</h1>
                <p class="vlx-sub">
                    {{ $page->hero_description ?? 'Lab X-Ray sebagai ruang pemeriksaan pencitraan medis/diagnostik berbasis sinar-X yang mengutamakan akurasi hasil, kenyamanan pasien/pengguna, serta kepatuhan terhadap standar keselamatan radiasi dan regulasi berlaku.' }}
                </p>
            </div>
        </section>

        {{-- Keunggulan --}}
        <section class="vlx-section-light">
            <div class="vlx-wrap">
                <div class="vlx-head">
                    <span class="vlx-eyebrow">Keunggulan</span>
                    <h2 class="vlx-h2">{{ $page->intro_title ?? 'Keunggulan Lab X-Ray' }}</h2>
                    <p class="vlx-desc">Standar fasilitas dan dukungan teknis untuk memastikan keselamatan radiasi serta kualitas pencitraan optimal.</p>
                </div>

                <div class="vlx-adv-grid">
                    @foreach($advantages as $idx => $adv)
                        <div class="vlx-adv-card">
                            <span class="vlx-adv-num">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <p class="vlx-adv-text">{{ $adv }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Alat Lab X-Ray --}}
        <section class="vlx-section-muted">
            <div class="vlx-wrap">
                <div class="vlx-head">
                    <span class="vlx-eyebrow">Fasilitas Peralatan</span>
                    <h2 class="vlx-h2">{{ $page->services_title ?? 'Alat Lab X-Ray' }}</h2>
                    <p class="vlx-desc">Perangkat pencitraan sinar-X dan perlengkapan uji yang tersedia di fasilitas Lab X-Ray kami.</p>
                </div>

                @if(count($equipmentImages) > 0)
                    <div class="vlx-photo-grid">
                        @foreach($equipmentImages as $item)
                            <button type="button" class="vlx-photo-card"
                                @click="lbImg = @js($item['image']); lbCap = @js($item['caption'] ?? 'Alat Lab X-Ray')">
                                <div class="vlx-photo-thumb">
                                    <img src="{{ $item['image'] }}" alt="{{ $item['caption'] ?? 'Alat Lab X-Ray' }}" loading="lazy" decoding="async">
                                </div>
                                @if(!empty($item['caption']))
                                    <div class="vlx-photo-cap">{{ $item['caption'] }}</div>
                                @endif
                            </button>
                        @endforeach
                    </div>
                @else
                    <div class="vlx-empty">
                        <h3 style="margin: 0 0 0.45rem; font-size: 1.08rem; font-weight: 700;">Foto Alat Lab X-Ray Segera Hadir</h3>
                        <p class="vlx-desc">Foto peralatan Lab X-Ray dapat diunggah melalui Dashboard → Halaman Visilab → Lab X-Ray.</p>
                    </div>
                @endif
            </div>
        </section>

        {{-- Dokumentasi Lab X-Ray --}}
        <section class="vlx-section-light" style="border-top: 1px solid rgba(148, 163, 184, 0.2);">
            <div class="vlx-wrap">
                <div class="vlx-head">
                    <span class="vlx-eyebrow">Dokumentasi</span>
                    <h2 class="vlx-h2">{{ $page->process_title ?? 'Dokumentasi Lab X-Ray' }}</h2>
                    <p class="vlx-desc">Dokumentasi keseluruhan ruang, fasilitas, dan aktivitas di Lab X-Ray VISILAB.</p>
                </div>

                @if(count($documentationImages) > 0)
                    <div class="vlx-photo-grid">
                        @foreach($documentationImages as $item)
                            <button type="button" class="vlx-photo-card"
                                @click="lbImg = @js($item['image']); lbCap = @js($item['caption'] ?? 'Dokumentasi Lab X-Ray')">
                                <div class="vlx-photo-thumb">
                                    <img src="{{ $item['image'] }}" alt="{{ $item['caption'] ?? 'Dokumentasi Lab X-Ray' }}" loading="lazy" decoding="async">
                                </div>
                                @if(!empty($item['caption']))
                                    <div class="vlx-photo-cap">{{ $item['caption'] }}</div>
                                @endif
                            </button>
                        @endforeach
                    </div>
                @else
                    <div class="vlx-empty">
                        <h3 style="margin: 0 0 0.45rem; font-size: 1.08rem; font-weight: 700;">Dokumentasi Lab X-Ray Segera Hadir</h3>
                        <p class="vlx-desc">Foto dokumentasi keseluruhan Lab X-Ray dapat diunggah melalui Dashboard → Halaman Visilab → Lab X-Ray.</p>
                    </div>
                @endif
            </div>
        </section>

        {{-- CTA --}}
        <section class="vlx-cta">
            <div class="vlx-wrap">
                <h2 class="vlx-h2" style="color: #ffffff; margin-bottom: 0.75rem;">
                    {{ $page->cta_title ?? 'Ingin Mengunjungi atau Menggunakan Fasilitas Lab X-Ray?' }}
                </h2>
                <p style="margin: 0 auto 1.75rem; max-width: 38rem; color: #e0f2fe; font-size: 1rem; line-height: 1.65;">
                    {{ $page->cta_description ?? 'Hubungi tim Visi Academy & VISILAB untuk informasi jadwal pelatihan, praktik, dan layanan Lab X-Ray.' }}
                </p>
                <a href="https://wa.me/6289507240145?text={{ rawurlencode('Halo Admin VISILAB / Visi Academy, saya ingin bertanya tentang fasilitas Lab X-Ray.') }}"
                    target="_blank" rel="noopener noreferrer" class="vlx-cta-btn">
                    Hubungi Admin VISILAB →
                </a>
                <div style="max-width: 26rem; margin: 2rem auto 0; text-align: left;">
                    <x-frontend.contact-barcode-card slot-key="visilab_admin" />
                </div>
            </div>
        </section>

        {{-- Lightbox --}}
        <div x-show="lbImg" x-cloak x-transition.opacity @click.self="lbImg = null" class="vlx-lightbox">
            <div style="position: relative; max-width: 58rem; width: 100%; text-align: center;">
                <button type="button" @click="lbImg = null" aria-label="Tutup"
                    style="position: absolute; top: -2.75rem; right: 0; width: 2.35rem; height: 2.35rem; border-radius: 999px; background: rgba(255,255,255,0.16); color: #fff; border: 1px solid rgba(255,255,255,0.22); cursor: pointer;">✕</button>
                <img :src="lbImg" :alt="lbCap" style="max-height: 80vh; max-width: 100%; margin: 0 auto; border-radius: 1rem; object-fit: contain;">
                <p x-show="lbCap" x-text="lbCap" style="color: #e2e8f0; font-size: 0.92rem; font-weight: 500; margin-top: 0.85rem;"></p>
            </div>
        </div>
    </div>
</x-layouts.frontend>
