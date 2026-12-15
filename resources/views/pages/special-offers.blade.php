<x-layouts.frontend :title="($config['title'] ?? 'Special Offers') . ' - ' . config('app.name')">
    @php
        $servicePoints = array_values($config['service_points'] ?? []);
        $installations = array_values($config['installations'] ?? []);
    @endphp

    <style>
        .vso-wrap { max-width: 80rem; margin: 0 auto; padding: 0 1.25rem; position: relative; z-index: 2; }
        @media (min-width: 640px) { .vso-wrap { padding: 0 1.75rem; } }
        @media (min-width: 1024px) { .vso-wrap { padding: 0 2rem; } }

        .vso-hero {
            position: relative; overflow: hidden; padding: 8.5rem 0 4.5rem;
            background: linear-gradient(145deg, #1e1b4b 0%, #7f1d1d 55%, #0f172a 100%);
            color: #ffffff; text-align: center;
        }
        .vso-badge {
            display: inline-flex; align-items: center; padding: 0.4rem 0.95rem; border-radius: 999px;
            background: rgba(255, 255, 255, 0.14); border: 1px solid rgba(255, 255, 255, 0.25);
            font-size: 0.78rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase;
            color: #fecdd3; margin-bottom: 1.15rem;
        }
        .vso-title { margin: 0 0 0.65rem; font-weight: 800; font-size: clamp(2rem, 4.2vw, 3.25rem); line-height: 1.15; }
        .vso-tagline { margin: 0 0 1rem; font-size: 0.85rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #fda4af; }
        .vso-sub { margin: 0 auto 2rem; font-size: 1.02rem; line-height: 1.65; color: #e2e8f0; max-width: 40rem; }

        .vso-section { padding: 4.5rem 0; background: #ffffff; color: #0f172a; }
        html.dark .vso-section { background: #0b1220; color: #f8fafc; }
        .vso-section-muted { padding: 4.5rem 0; background: #f8fafc; color: #0f172a; border-top: 1px solid #e2e8f0; }
        html.dark .vso-section-muted { background: #0f172a; color: #f8fafc; border-top-color: rgba(255, 255, 255, 0.08); }

        .vso-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.5rem; }
        @media (min-width: 640px) { .vso-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (min-width: 1024px) { .vso-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); } }

        .vso-card {
            display: flex; flex-direction: column; overflow: hidden; border-radius: 1.35rem;
            background: #ffffff; border: 1px solid #e2e8f0; cursor: pointer; text-align: left; padding: 0;
            box-shadow: 0 12px 28px -18px rgba(15, 23, 42, 0.14);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }
        html.dark .vso-card { background: #111c32; border-color: rgba(255, 255, 255, 0.09); box-shadow: none; }
        .vso-card:hover { transform: translateY(-4px); border-color: #fda4af; box-shadow: 0 22px 42px -18px rgba(225, 29, 72, 0.22); }
        .vso-thumb { width: 100%; aspect-ratio: 1080 / 1350; overflow: hidden; background: #0f172a; position: relative; }
        .vso-thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.45s ease; }
        .vso-card:hover .vso-thumb img { transform: scale(1.04); }
        .vso-body { padding: 1.1rem; display: flex; flex-direction: column; gap: 0.35rem; flex: 1; }
        .vso-card-title { margin: 0; font-size: 0.95rem; font-weight: 700; line-height: 1.35; color: #0f172a; }
        html.dark .vso-card-title { color: #ffffff; }
        .vso-card-desc { margin: 0; font-size: 0.8rem; color: #64748b; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        html.dark .vso-card-desc { color: #94a3b8; }
        .vso-card-cta { margin-top: auto; padding-top: 0.65rem; font-size: 0.8rem; font-weight: 700; color: #e11d48; }
        html.dark .vso-card-cta { color: #fb7185; }

        .vso-lightbox {
            position: fixed; inset: 0; z-index: 9999; background: rgba(2, 6, 23, 0.92);
            backdrop-filter: blur(6px); display: flex; align-items: center; justify-content: center; padding: 1.5rem;
        }
        .vso-modal {
            position: relative; width: 100%; max-width: 56rem; border-radius: 1.5rem; overflow: hidden;
            background: #ffffff; color: #0f172a; display: grid; grid-template-columns: minmax(0, 1fr);
            max-height: 90vh; overflow-y: auto;
        }
        html.dark .vso-modal { background: #0f172a; color: #f8fafc; border: 1px solid rgba(255, 255, 255, 0.12); }
        @media (min-width: 768px) { .vso-modal { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); } }
        .vso-modal-img { background: #0b1220; aspect-ratio: 1080 / 1350; position: relative; }
        .vso-modal-img img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; display: block; }
        .vso-modal-info { padding: 1.75rem; display: flex; flex-direction: column; justify-content: center; gap: 1rem; text-align: left; }
        .vso-wa-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            padding: 0.85rem 1.35rem; border-radius: 0.9rem; background: #16a34a; color: #ffffff;
            font-size: 0.9rem; font-weight: 700; text-decoration: none;
        }
        .vso-wa-btn:hover { background: #15803d; }

        .vso-srv-list { max-width: 56rem; margin: 0 auto; padding: 0; list-style: none; display: grid; grid-template-columns: minmax(0, 1fr); gap: 0.85rem; }
        @media (min-width: 768px) { .vso-srv-list { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .vso-srv-item { display: flex; align-items: flex-start; gap: 0.75rem; padding: 1rem 1.2rem; border-radius: 1rem; background: #ffffff; border: 1px solid #e2e8f0; font-size: 0.92rem; color: #334155; font-weight: 500; }
        html.dark .vso-srv-item { background: #111c32; border-color: rgba(255, 255, 255, 0.09); color: #e2e8f0; }
    </style>

    <section class="vso-hero">
        <div class="vso-wrap">
            <span class="vso-badge">Special Offers</span>
            <h1 class="vso-title">{{ $config['title'] ?? 'Special Offers' }}</h1>
            @if(!empty($config['tagline']))
                <p class="vso-tagline">{{ $config['tagline'] }}</p>
            @endif
            <p class="vso-sub">{{ $config['subtitle'] ?? 'Flyer produk promo dan penawaran spesial dari PT Visi Yosindo Medikal.' }}</p>
        </div>
    </section>

    {{-- Flyer Produk Promo (1080x1350 / 4:5) --}}
    <section class="vso-section" x-data="{ activeFlyer: null }" @keydown.escape.window="activeFlyer = null">
        <div class="vso-wrap">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <h2 class="text-2xl sm:text-3xl font-extrabold mb-2">Flyer Produk Promo</h2>
                <p class="text-sm sm:text-base text-slate-500 dark:text-slate-400">Klik flyer promo untuk melihat detail lengkap dan klaim penawaran via WhatsApp CRO.</p>
            </div>

            <div class="vso-grid">
                @foreach($flyers as $flyer)
                    <button type="button" class="vso-card" @click="activeFlyer = @js($flyer)">
                        <div class="vso-thumb">
                            <img src="{{ $flyer['image'] }}" alt="{{ $flyer['title'] ?? 'Special Offer' }}" loading="lazy" decoding="async">
                        </div>
                        <div class="vso-body">
                            <h3 class="vso-card-title">{{ $flyer['title'] ?? 'Promo Spesial' }}</h3>
                            @if(!empty($flyer['description']))
                                <p class="vso-card-desc">{{ $flyer['description'] }}</p>
                            @endif
                            <span class="vso-card-cta">Lihat Promo →</span>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>

        <div x-show="activeFlyer" x-cloak x-transition.opacity @click.self="activeFlyer = null" class="vso-lightbox">
            <div class="vso-modal" x-show="activeFlyer">
                <button type="button" @click="activeFlyer = null"
                    style="position: absolute; top: 0.75rem; right: 0.75rem; z-index: 10; width: 2.25rem; height: 2.25rem; border-radius: 999px; background: rgba(15, 23, 42, 0.7); color: #fff; border: 0; cursor: pointer;"
                    aria-label="Tutup">✕</button>
                <div class="vso-modal-img">
                    <img :src="activeFlyer?.image" :alt="activeFlyer?.title">
                </div>
                <div class="vso-modal-info">
                    <span class="inline-flex self-start px-3 py-1 rounded-full text-xs font-bold uppercase bg-rose-100 text-rose-600 dark:bg-rose-900/40 dark:text-rose-300">Special Offer</span>
                    <h3 class="text-xl font-extrabold m-0" x-text="activeFlyer?.title"></h3>
                    <p x-show="activeFlyer?.description" x-text="activeFlyer?.description" class="text-sm text-slate-600 dark:text-slate-300 whitespace-pre-line"></p>
                    <a :href="'https://wa.me/6281261457547?text=' + encodeURIComponent('Halo CRO PT Visi Yosindo Medikal, saya tertarik dengan Special Offer: ' + (activeFlyer?.title || ''))"
                        target="_blank" rel="noopener noreferrer" class="vso-wa-btn">
                        Klaim Promo via WhatsApp CRO →
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Produk Bertanda Promo --}}
    @if(isset($promoProducts) && $promoProducts->count() > 0)
    <section class="vso-section-muted">
        <div class="vso-wrap">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <h2 class="text-2xl sm:text-3xl font-extrabold mb-2">Produk Promo Lainnya</h2>
                <p class="text-sm sm:text-base text-slate-500 dark:text-slate-400">Produk alat kesehatan dengan penawaran harga spesial.</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($promoProducts as $product)
                    <a href="{{ route('product.detail', $product->slug) }}"
                        class="block rounded-2xl overflow-hidden bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:shadow-xl transition-all">
                        <div class="aspect-square overflow-hidden bg-slate-100 dark:bg-slate-900 relative">
                            <img src="{{ $product->thumbnail ? asset('storage/' . $product->thumbnail) : 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=400&h=400&fit=crop' }}"
                                alt="{{ $product->name }}" class="w-full h-full object-cover" loading="lazy">
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-600 text-white">Promo</span>
                        </div>
                        <div class="p-4">
                            <div class="text-xs font-semibold text-blue-600 dark:text-blue-400 uppercase mb-1">{{ $product->brand ?: ($product->category->name ?? '') }}</div>
                            <h3 class="font-bold text-slate-900 dark:text-white line-clamp-2 mb-2">{{ $product->name }}</h3>
                            <span class="text-xs font-bold text-blue-600 dark:text-blue-400">Lihat Detail →</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @if(count($servicePoints) > 0)
    <section class="vso-section">
        <div class="vso-wrap">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-center mb-8">{{ $config['service_title'] ?? 'Service & Dukungan' }}</h2>
            <ul class="vso-srv-list">
                @foreach($servicePoints as $point)
                    <li class="vso-srv-item">
                        <span class="text-blue-600 font-bold">✓</span>
                        <span>{{ $point }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
    @endif
</x-layouts.frontend>
