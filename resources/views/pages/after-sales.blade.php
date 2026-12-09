<x-layouts.frontend :title="($config['hero_title'] ?? 'After Sales Service') . ' - ' . config('app.name')">
    <div
        x-data="{
            nama: '',
            telp: '',
            instansi: '',
            alamat: '',
            modality: '',
            serialNo: '',
            problem: @js($config['services'][0]['title'] ?? 'Garansi Resmi'),
            waNumber: @js($waNumber),
            selectService(title) {
                this.problem = title;
                const el = document.getElementById('form-pelayanan');
                if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            },
            submitToWhatsapp() {
                const lines = [
                    'Halo Tim After Sales Service PT Visi Yosindo Medikal,',
                    'Saya ingin mengajukan laporan layanan:',
                    '',
                    '• Nama Pelapor: ' + this.nama,
                    '• No. Telp/WA: ' + this.telp,
                    '• Instansi: ' + this.instansi,
                    '• Alamat: ' + this.alamat,
                    '• Modality/Alat: ' + this.modality,
                    '• Serial No (SN): ' + this.serialNo,
                    '• Problem / Layanan: ' + this.problem,
                ];
                const url = 'https://wa.me/' + this.waNumber + '?text=' + encodeURIComponent(lines.join('\n'));
                window.open(url, '_blank', 'noopener,noreferrer');
            }
        }"
    >
        {{-- Hero Section --}}
        <section class="relative pt-32 pb-20 bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 overflow-hidden">
            <div class="absolute top-16 left-16 w-72 h-72 bg-blue-500/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-10 right-16 w-96 h-96 bg-cyan-500/15 rounded-full blur-3xl"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white/90 text-sm mb-6">
                    <svg class="w-4 h-4 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>PT Visi Yosindo Medikal</span>
                </span>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-6">
                    {{ $config['hero_title'] ?? 'After Sales Service' }}
                </h1>
                <p class="text-lg sm:text-xl text-slate-300 max-w-3xl mx-auto mb-8">
                    {{ $config['hero_subtitle'] ?? 'Layanan purna jual profesional untuk menjamin keandalan, keamanan, dan keberlangsungan operasional alat kesehatan Anda.' }}
                </p>
                <div class="flex flex-wrap gap-4 justify-center">
                    <a href="#form-pelayanan" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-semibold shadow-lg transition-all">
                        Ajukan Layanan
                    </a>
                    <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/25 text-white font-semibold transition-all">
                        Hubungi WhatsApp ASS
                    </a>
                </div>
            </div>
        </section>

        {{-- Jenis Layanan (6 Cards) --}}
        <section class="py-20 bg-white dark:bg-slate-900">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-14">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 text-sm font-semibold mb-4">
                        Jenis Layanan
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white mb-3">
                        Layanan <span class="text-blue-600 dark:text-blue-400">After Sales Service</span>
                    </h2>
                    <p class="text-slate-600 dark:text-slate-400">
                        Pilih layanan yang Anda butuhkan — tim teknisi berpengalaman kami siap membantu di seluruh Indonesia.
                    </p>
                </div>

                <div class="ass-services-grid">
                    @foreach(($config['services'] ?? []) as $index => $service)
                        <div class="ass-service-card bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 rounded-3xl p-7 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-5">
                                    <span class="ass-num-badge">{{ $index + 1 }}</span>
                                    <button
                                        type="button"
                                        @click="selectService(@js($service['title']))"
                                        class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline cursor-pointer"
                                    >
                                        Pilih Layanan →
                                    </button>
                                </div>
                                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">
                                    {{ $service['title'] }}
                                </h3>
                                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                    {{ $service['description'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Form Pelayanan & Info Kontak --}}
        <section id="form-pelayanan" class="py-20 bg-slate-50 dark:bg-slate-800/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="ass-contact-grid">
                    {{-- Form Pelayanan --}}
                    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-3xl p-8 shadow-xl">
                        <span class="inline-block px-3.5 py-1 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 text-xs font-semibold uppercase tracking-wider mb-3">
                            Form Pelayanan
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white mb-2">
                            Ajukan Permintaan Layanan
                        </h2>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mb-6">
                            Lengkapi data berikut, laporan Anda akan langsung diteruskan ke WhatsApp tim After Sales Service kami.
                        </p>

                        <form @submit.prevent="submitToWhatsapp()" class="space-y-4">
                            <div class="ass-form-row">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Nama Pelapor <span class="text-red-500">*</span></label>
                                    <input type="text" x-model="nama" required placeholder="Nama lengkap Anda"
                                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">No. Telp / WA <span class="text-red-500">*</span></label>
                                    <input type="text" x-model="telp" required placeholder="08xxxxxxxxxx"
                                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Instansi <span class="text-red-500">*</span></label>
                                <input type="text" x-model="instansi" required placeholder="Nama Rumah Sakit / Klinik / Instansi"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Alamat <span class="text-red-500">*</span></label>
                                <textarea x-model="alamat" required rows="2" placeholder="Alamat lengkap lokasi alat"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500"></textarea>
                            </div>

                            <div class="ass-form-row">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Modality / Alat <span class="text-red-500">*</span></label>
                                    <input type="text" x-model="modality" required placeholder="Contoh: Mobile X-Ray, DR Panel, CR"
                                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Serial No (SN) <span class="text-red-500">*</span></label>
                                    <input type="text" x-model="serialNo" required placeholder="Nomor seri pada unit alat"
                                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Problem / Jenis Layanan <span class="text-red-500">*</span></label>
                                <select x-model="problem" required
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500">
                                    @foreach(($config['services'] ?? []) as $service)
                                        <option value="{{ $service['title'] }}">{{ $service['title'] }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit"
                                class="w-full py-3.5 px-6 rounded-2xl bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white font-bold shadow-lg transition-all cursor-pointer">
                                Kirim Laporan via WhatsApp
                            </button>
                        </form>
                    </div>

                    {{-- Info Kontak --}}
                    <div class="space-y-6">
                        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-3xl p-8 shadow-xl">
                            <span class="inline-block px-3.5 py-1 rounded-full bg-cyan-100 dark:bg-cyan-900/30 text-cyan-700 dark:text-cyan-300 text-xs font-semibold uppercase tracking-wider mb-3">
                                Info Kontak
                            </span>
                            <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-6">
                                Hubungi Tim After Sales
                            </h2>

                            <div class="space-y-5">
                                <div class="flex items-start gap-4">
                                    <div class="w-11 h-11 rounded-xl bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Email</div>
                                        <a href="mailto:{{ $config['contact_email'] ?? 'admin@visiyosindo.com' }}" class="text-base font-semibold text-slate-900 dark:text-white hover:text-blue-600">
                                            {{ $config['contact_email'] ?? 'admin@visiyosindo.com' }}
                                        </a>
                                    </div>
                                </div>

                                <div class="flex items-start gap-4">
                                    <div class="w-11 h-11 rounded-xl bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">WhatsApp &amp; Telepon</div>
                                        <div class="space-y-1">
                                            <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="block text-base font-semibold text-emerald-600 dark:text-emerald-400 hover:underline">
                                                WA: {{ $config['contact_whatsapp'] ?? '081261457547' }}
                                            </a>
                                            @if(!empty($config['contact_phone']))
                                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $config['contact_phone']) }}" class="block text-sm font-medium text-slate-700 dark:text-slate-300 hover:text-blue-600">
                                                    Telp: {{ $config['contact_phone'] }}
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-start gap-4">
                                    <div class="w-11 h-11 rounded-xl bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>
                                    <div class="space-y-2.5 flex-1">
                                        <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Alamat</div>
                                        @foreach(($config['addresses'] ?? []) as $addr)
                                            <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/80 border border-slate-200/70 dark:border-slate-700">
                                                <div class="text-sm font-bold text-slate-900 dark:text-white">{{ $addr['label'] }}</div>
                                                @if(!empty($addr['detail']))
                                                    <div class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">{{ $addr['detail'] }}</div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Galeri Foto (Slide) --}}
        @php
            $gallerySlides = array_values($config['gallery'] ?? []);
        @endphp
        @if(count($gallerySlides) > 0)
        <section class="py-20 bg-white dark:bg-slate-900">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-12">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 text-sm font-semibold mb-4">
                        Dokumentasi
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white mb-3">
                        Galeri <span class="text-blue-600 dark:text-blue-400">After Sales Service</span>
                    </h2>
                    <p class="text-slate-600 dark:text-slate-400">
                        Dokumentasi instalasi, maintenance, dan kunjungan teknisi kami di berbagai rumah sakit &amp; klinik.
                    </p>
                </div>

                <div
                    x-data="{
                        activeSlide: 0,
                        slides: @js($gallerySlides),
                        lightboxOpen: false,
                        interval: null,
                        init() {
                            if (this.slides.length > 1) {
                                this.startAuto();
                            }
                        },
                        startAuto() {
                            clearInterval(this.interval);
                            this.interval = setInterval(() => {
                                this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                            }, 5000);
                        },
                        goTo(i) {
                            this.activeSlide = i;
                            this.startAuto();
                        },
                        prev() {
                            this.activeSlide = this.activeSlide === 0 ? this.slides.length - 1 : this.activeSlide - 1;
                            this.startAuto();
                        },
                        next() {
                            this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                            this.startAuto();
                        }
                    }"
                    @keydown.escape.window="lightboxOpen = false"
                >
                    <div class="ass-carousel-stage relative rounded-3xl overflow-hidden shadow-2xl bg-slate-900">
                        <template x-for="(slide, index) in slides" :key="index">
                            <div
                                x-show="activeSlide === index"
                                x-transition.opacity.duration.500ms
                                class="absolute inset-0 cursor-pointer"
                                @click="lightboxOpen = true"
                            >
                                <img :src="slide.image" :alt="slide.caption || 'Dokumentasi ASS'" class="w-full h-full object-contain bg-slate-900">
                                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/85 via-slate-950/30 to-transparent p-6">
                                    <p class="text-white font-semibold text-base sm:text-lg" x-text="slide.caption || 'Dokumentasi After Sales Service'"></p>
                                </div>
                            </div>
                        </template>

                        <button type="button" @click="prev()" aria-label="Slide sebelumnya"
                            class="absolute left-4 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/20 hover:bg-white/35 backdrop-blur-sm text-white flex items-center justify-center transition-all cursor-pointer z-10">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <button type="button" @click="next()" aria-label="Slide berikutnya"
                            class="absolute right-4 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/20 hover:bg-white/35 backdrop-blur-sm text-white flex items-center justify-center transition-all cursor-pointer z-10">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>

                    {{-- Thumbnails --}}
                    <div class="ass-thumbs-row mt-5">
                        <template x-for="(slide, index) in slides" :key="'thumb-' + index">
                            <button type="button" @click="goTo(index)"
                                class="ass-thumb-btn rounded-xl overflow-hidden transition-all cursor-pointer"
                                :class="activeSlide === index ? 'ring-2 ring-blue-600 scale-105 opacity-100' : 'opacity-60 hover:opacity-100'">
                                <img :src="slide.image" :alt="slide.caption || 'Thumb'" class="w-full h-full object-cover">
                            </button>
                        </template>
                    </div>

                    {{-- Lightbox --}}
                    <div x-show="lightboxOpen" x-cloak x-transition.opacity @click.self="lightboxOpen = false"
                        class="fixed inset-0 z-50 bg-slate-950/90 flex items-center justify-center p-4">
                        <div class="relative max-w-4xl w-full text-center">
                            <button type="button" @click="lightboxOpen = false" aria-label="Tutup"
                                class="absolute -top-12 right-0 text-white/80 hover:text-white p-2 cursor-pointer">
                                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                            <img :src="slides[activeSlide]?.image" :alt="slides[activeSlide]?.caption" class="max-h-[82vh] mx-auto rounded-2xl shadow-2xl object-contain">
                            <p x-text="slides[activeSlide]?.caption" class="text-white text-sm font-medium mt-3"></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif
    </div>

    <style>
        .ass-services-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        @media (min-width: 768px) {
            .ass-services-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (min-width: 1024px) {
            .ass-services-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
        .ass-num-badge {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.75rem;
            background: linear-gradient(135deg, #2563eb, #0891b2);
            color: #ffffff;
            font-weight: 800;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.45);
        }
        .ass-contact-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            align-items: start;
        }
        @media (min-width: 1024px) {
            .ass-contact-grid {
                grid-template-columns: minmax(0, 1.35fr) minmax(0, 0.85fr);
            }
        }
        .ass-form-row {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        @media (min-width: 640px) {
            .ass-form-row {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        .ass-carousel-stage {
            height: 22rem;
            max-width: 56rem;
            margin-left: auto;
            margin-right: auto;
        }
        @media (min-width: 640px) {
            .ass-carousel-stage {
                height: 30rem;
            }
        }
        .ass-thumbs-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.65rem;
        }
        .ass-thumb-btn {
            width: 4.5rem;
            height: 3.5rem;
            flex-shrink: 0;
        }
    </style>
</x-layouts.frontend>
