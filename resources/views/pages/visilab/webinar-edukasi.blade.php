<x-layouts.frontend :title="__('Webinar Edukasi - Visi Academy')">
    {{-- Hero Section --}}
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 overflow-hidden">
        <x-frontend.hero-banner-bg :image="asset('assets/images/hero-banners/hero-visi-academy.jpg')" tint="rgba(59, 7, 100, 0.66)" />
        <div class="absolute inset-0 opacity-30">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="hexagons-webinar" width="50" height="43.4" patternUnits="userSpaceOnUse" patternTransform="scale(2)">
                        <polygon points="24.8,22 37.3,29.2 37.3,43.7 24.8,50.9 12.3,43.7 12.3,29.2" fill="none" stroke="rgba(168,85,247,0.3)" stroke-width="0.5"/>
                        <polygon points="24.8,-0.9 37.3,6.3 37.3,20.8 24.8,28 12.3,20.8 12.3,6.3" fill="none" stroke="rgba(168,85,247,0.3)" stroke-width="0.5"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#hexagons-webinar)"/>
            </svg>
        </div>
        <div class="absolute top-20 left-20 w-64 h-64 bg-purple-500/20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-10 right-20 w-96 h-96 bg-violet-600/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 2s;"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white/90 text-sm mb-6">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
                <span>Visi Academy</span>
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-6">
                {{ $page->hero_title ?? 'Webinar Edukasi' }}
            </h1>
            <p class="text-lg sm:text-xl text-slate-300 max-w-3xl mx-auto">
                {{ $page->hero_description ?? 'Rangkaian webinar edukasi kesehatan, radiologi, dan keselamatan radiasi yang diselenggarakan oleh Visi Academy.' }}
            </p>
        </div>
    </section>

    {{-- Agenda Webinar yang Sudah Berjalan --}}
    <section
        class="py-20 lg:py-28 bg-white dark:bg-slate-900 relative"
        x-data="{
            lightboxOpen: false,
            lightboxImg: '',
            lightboxCaption: '',
            openLightbox(img, caption) {
                this.lightboxImg = img;
                this.lightboxCaption = caption || '';
                this.lightboxOpen = true;
            }
        }"
        @keydown.escape.window="lightboxOpen = false"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-14" data-gsap="fade-up">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 text-sm font-medium mb-4">
                    Dokumentasi &amp; Agenda
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 dark:text-white mb-4">
                    Agenda Webinar <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-violet-600">yang Sudah Berjalan</span>
                </h2>
                <p class="text-lg text-slate-600 dark:text-slate-400">
                    {{ $page->intro_description ?? 'Dokumentasi dan poster kegiatan webinar edukasi Visi Academy bersama para praktisi dan tenaga kesehatan.' }}
                </p>
            </div>

            @if(!empty($webinarItems))
                <div class="va-webinar-grid">
                    @foreach($webinarItems as $item)
                        <button
                            type="button"
                            @click="openLightbox(@js($item['image']), @js($item['caption'] ?? 'Webinar Edukasi Visi Academy'))"
                            class="va-webinar-card group text-left bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300"
                        >
                            <div class="va-webinar-thumb overflow-hidden bg-slate-100 dark:bg-slate-800">
                                <img
                                    src="{{ $item['image'] }}"
                                    alt="{{ $item['caption'] ?? 'Webinar Edukasi Visi Academy' }}"
                                    loading="lazy"
                                    decoding="async"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                >
                            </div>
                            <div class="p-5">
                                <p class="font-semibold text-slate-900 dark:text-white text-base leading-snug">
                                    {{ $item['caption'] ?? 'Webinar Edukasi Visi Academy' }}
                                </p>
                            </div>
                        </button>
                    @endforeach
                </div>
            @else
                <div class="max-w-2xl mx-auto text-center bg-slate-50 dark:bg-slate-800/60 border border-dashed border-slate-300 dark:border-slate-700 rounded-3xl p-12">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-purple-100 dark:bg-purple-900/40 flex items-center justify-center text-purple-600 dark:text-purple-400">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">Dokumentasi Webinar Segera Hadir</h3>
                    <p class="text-slate-600 dark:text-slate-400">
                        Daftar dokumentasi agenda webinar edukasi Visi Academy sedang disiapkan dan akan segera ditampilkan di sini.
                    </p>
                </div>
            @endif
        </div>

        {{-- Lightbox Modal --}}
        <div
            x-show="lightboxOpen"
            x-transition.opacity
            x-cloak
            @click.self="lightboxOpen = false"
            class="fixed inset-0 z-50 bg-slate-950/90 flex items-center justify-center p-4"
        >
            <div class="relative max-w-4xl w-full text-center">
                <button
                    type="button"
                    @click="lightboxOpen = false"
                    class="absolute -top-12 right-0 text-white/80 hover:text-white p-2"
                    aria-label="Tutup"
                >
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <img :src="lightboxImg" :alt="lightboxCaption" class="max-h-[80vh] mx-auto rounded-2xl shadow-2xl object-contain">
                <p x-show="lightboxCaption" x-text="lightboxCaption" class="text-white text-base font-medium mt-4"></p>
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="py-20 bg-gradient-to-br from-purple-900 via-violet-900 to-slate-900 relative overflow-hidden">
        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">
                {{ $page->cta_title ?? 'Ingin Mengikuti Webinar Edukasi Berikutnya?' }}
            </h2>
            <p class="text-lg text-slate-300 mb-8 max-w-2xl mx-auto">
                {{ $page->cta_description ?? 'Hubungi tim Visi Academy untuk info jadwal webinar terbaru atau kerja sama penyelenggaraan edukasi bersama instansi Anda.' }}
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a
                    href="https://wa.me/6289507240145?text={{ urlencode('Halo Admin Visi Academy, saya ingin menanyakan jadwal Webinar Edukasi berikutnya.') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-3 px-8 py-4 bg-white text-purple-900 font-bold rounded-2xl shadow-lg hover:bg-purple-50 transition-all duration-300"
                >
                    Hubungi Admin Visi Academy
                </a>
                <a
                    href="{{ route('student.classes') }}"
                    class="inline-flex items-center justify-center gap-3 px-8 py-4 bg-transparent border-2 border-white/30 text-white font-bold rounded-2xl hover:bg-white/10 transition-all duration-300"
                >
                    Lihat Program Pelatihan Lainnya
                </a>
            </div>
        </div>
    </section>

    <style>
        .va-webinar-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.75rem;
        }
        @media (min-width: 640px) {
            .va-webinar-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (min-width: 1024px) {
            .va-webinar-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
        .va-webinar-thumb {
            aspect-ratio: 4 / 3;
            width: 100%;
        }
    </style>
</x-layouts.frontend>
