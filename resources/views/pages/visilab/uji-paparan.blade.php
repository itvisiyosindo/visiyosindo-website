<x-layouts.frontend :title="__('Uji Paparan - Visilab')">
    {{-- Hero Section - Matching Our Team & Gallery Style --}}
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-slate-900 via-orange-900/50 to-slate-900 overflow-hidden">
        <x-frontend.hero-banner-bg :image="asset('assets/images/hero-banners/hero-visilab.jpg')" tint="rgba(67, 20, 7, 0.66)" />
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-20">
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%239C92AC&quot; fill-opacity=&quot;0.4&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        </div>
        
        <!-- Floating Orbs -->
        <div class="absolute top-20 left-20 w-64 h-64 bg-orange-500/20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-10 right-20 w-96 h-96 bg-amber-600/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 2s;"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white/90 text-sm mb-6">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                </svg>
                <span>Visilab Service</span>
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-6">
                {!! str_replace(['Uji Paparan', 'Paparan'], [__('Uji') . ' <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-amber-400">' . __('Paparan') . '</span>', '<span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-amber-400">' . __('Paparan') . '</span>'], $page->hero_title ?? __('Uji Paparan')) !!}
            </h1>
            <p class="text-lg sm:text-xl text-slate-300 max-w-3xl mx-auto">
                {{ $page->hero_description ?? __('Layanan pengujian paparan radiasi untuk memastikan keamanan peralatan radiologi dan perlindungan bagi pasien serta tenaga medis.') }}
            </p>
        </div>
    </section>

    {{-- Introduction Section --}}
    <section class="py-20 lg:py-32 bg-white dark:bg-slate-900 relative overflow-hidden">
        <!-- Background Decoration -->
        <div class="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-l from-orange-50 to-transparent dark:from-orange-950/20 dark:to-transparent"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-orange-100/50 dark:bg-orange-900/20 rounded-full blur-3xl -translate-x-1/2 translate-y-1/2"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                <!-- Image Grid - 4 Images -->
                <div class="relative order-2 lg:order-1" x-data="{ activeImage: null }">
                    <div class="grid grid-cols-2 gap-4">
                        @php
                            $colorVariants = [
                                ['gradient' => 'from-orange-900/90 via-orange-900/40', 'badge' => 'bg-orange-500/80', 'mt' => ''],
                                ['gradient' => 'from-amber-900/90 via-amber-900/40', 'badge' => 'bg-amber-500/80', 'mt' => 'mt-8'],
                                ['gradient' => 'from-yellow-900/90 via-yellow-900/40', 'badge' => 'bg-yellow-500/80', 'mt' => '-mt-8'],
                                ['gradient' => 'from-red-900/90 via-red-900/40', 'badge' => 'bg-red-500/80', 'mt' => ''],
                            ];
                        @endphp
                        
                        @foreach(($page->intro_images ?? []) as $index => $image)
                        <!-- Image {{ $index + 1 }} -->
                        <div 
                            class="group relative rounded-2xl overflow-hidden cursor-pointer aspect-[4/5] {{ $colorVariants[$index]['mt'] ?? '' }}"
                            @mouseenter="activeImage = {{ $index }}"
                            @mouseleave="activeImage = null"
                        >
                            <img 
                                src="{{ $image['url'] ?? '' }}" 
                                alt="{{ $image['label'] ?? '' }}"
                                loading="lazy"
                                decoding="async"
                                fetchpriority="low"
                                class="w-full h-full object-cover transition-all duration-500 group-hover:scale-110"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t {{ $colorVariants[$index]['gradient'] ?? 'from-orange-900/90 via-orange-900/40' }} to-transparent opacity-70 group-hover:opacity-90 transition-opacity duration-300"></div>
                            <div class="absolute bottom-4 left-4 right-4 transform translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                <span class="inline-block px-3 py-1 {{ $colorVariants[$index]['badge'] ?? 'bg-orange-500/80' }} backdrop-blur-sm rounded-full text-white text-xs font-semibold mb-2">{{ $image['badge'] ?? '' }}</span>
                                <p class="text-white font-semibold">{{ $image['label'] ?? '' }}</p>
                                <p class="text-white/80 text-xs mt-1 opacity-0 group-hover:opacity-100 transition-opacity duration-300">{{ __('Kualitas terjamin') }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Stats Badge -->
                    <div class="absolute -top-4 -left-4 lg:left-0 z-20 bg-white dark:bg-slate-800 rounded-2xl shadow-xl p-4 border border-slate-100 dark:border-slate-700 transform -rotate-3 hover:rotate-0 transition-transform duration-300">
                        <div class="text-3xl font-bold text-orange-600 dark:text-orange-400">Safe</div>
                        <div class="text-xs text-slate-500 dark:text-slate-400 font-medium">{{ __('Proteksi Radiasi') }}</div>
                    </div>

                    <!-- Decorative Elements -->
                    <div class="absolute -bottom-6 -right-6 w-32 h-32 bg-gradient-to-br from-orange-500 to-amber-500 rounded-2xl -z-10 opacity-50"></div>
                </div>

                <!-- Content -->
                <div class="order-1 lg:order-2 lg:pr-8">
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 text-sm font-semibold mb-6">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ __('Tentang Layanan') }}
                    </span>

                    <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 dark:text-white mb-6 leading-tight">
                        {{ $page->intro_title ?? __('Apa itu Uji Paparan?') }}
                    </h2>

                    <div class="space-y-5 text-slate-600 dark:text-slate-400 leading-relaxed">
                        <p>
                            {{ $page->intro_description ?? __('Uji Paparan adalah proses pengujian untuk mengukur dan memverifikasi tingkat paparan radiasi yang dihasilkan oleh peralatan radiologi seperti X-Ray, CT Scan, Fluoroscopy, dan peralatan radiodiagnostik lainnya. Pengujian ini sangat penting untuk memastikan bahwa paparan radiasi berada dalam batas aman sesuai standar keselamatan radiasi, melindungi pasien dan petugas dari risiko radiasi berlebih.') }}
                        </p>
                    </div>

                    <!-- Key Points -->
                    <div class="mt-8 grid sm:grid-cols-2 gap-4">
                        <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 dark:bg-slate-800/50">
                            <div class="w-10 h-10 rounded-lg bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-orange-600 dark:text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-900 dark:text-white text-sm">{{ __('Standar BAPETEN') }}</h4>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ __('Sesuai regulasi Badan Pengawas Tenaga Nuklir') }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 dark:bg-slate-800/50">
                            <div class="w-10 h-10 rounded-lg bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-orange-600 dark:text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-900 dark:text-white text-sm">{{ __('Alat Ukur Terkalibrasi') }}</h4>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ __('Dosimeter dan surveymeter tersertifikasi') }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 dark:bg-slate-800/50">
                            <div class="w-10 h-10 rounded-lg bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-orange-600 dark:text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-900 dark:text-white text-sm">{{ __('PPR Bersertifikat') }}</h4>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ __('Petugas Proteksi Radiasi tersertifikasi BAPETEN') }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 dark:bg-slate-800/50">
                            <div class="w-10 h-10 rounded-lg bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-orange-600 dark:text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-900 dark:text-white text-sm">{{ __('Laporan Lengkap') }}</h4>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ __('Data dosis dan rekomendasi proteksi') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Types of Testing Section --}}
    <section class="py-20 lg:py-32 bg-slate-50 dark:bg-slate-800/50 relative overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-30 dark:opacity-10">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="exposure-grid" width="40" height="40" patternUnits="userSpaceOnUse">
                        <circle cx="2" cy="2" r="1" fill="currentColor" class="text-slate-300 dark:text-slate-600"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#exposure-grid)"/>
            </svg>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16" data-gsap="fade-up">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 text-sm font-semibold mb-4">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                    </svg>
                    {{ __('Jenis Pengujian') }}
                </span>
                <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 dark:text-white mb-4">
                    {{ $page->services_title ?? __('Layanan Uji Paparan Kami') }}
                </h2>
                <p class="text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                    {{ __('Pengujian komprehensif untuk berbagai jenis peralatan penghasil radiasi pengion') }}
                </p>
            </div>

            <!-- Services Grid -->
            <div 
                x-data='{
                    tests: @json($page->services_content ?? [], JSON_UNESCAPED_SLASHES)
                }'
                class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8"
            >
                <template x-for="(test, index) in tests" :key="index">
                    <div class="group relative bg-white dark:bg-slate-800 rounded-3xl overflow-hidden shadow-lg shadow-slate-200/50 dark:shadow-slate-900/50 border border-slate-100 dark:border-slate-700 transition-all duration-500 hover:shadow-2xl hover:-translate-y-2">
                        <!-- Top Color Bar -->
                        <div class="h-1 w-full" :class="{
                            'bg-orange-500': test.color === 'orange',
                            'bg-amber-500': test.color === 'amber',
                            'bg-yellow-500': test.color === 'yellow',
                            'bg-rose-500': test.color === 'rose',
                            'bg-pink-500': test.color === 'pink',
                            'bg-red-500': test.color === 'red'
                        }"></div>
                        
                        <div class="p-6 lg:p-8">
                            <!-- Icon -->
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-5 transition-transform duration-300 group-hover:scale-110" :class="{
                                'bg-orange-100 dark:bg-orange-900/30': test.color === 'orange',
                                'bg-amber-100 dark:bg-amber-900/30': test.color === 'amber',
                                'bg-yellow-100 dark:bg-yellow-900/30': test.color === 'yellow',
                                'bg-rose-100 dark:bg-rose-900/30': test.color === 'rose',
                                'bg-pink-100 dark:bg-pink-900/30': test.color === 'pink',
                                'bg-red-100 dark:bg-red-900/30': test.color === 'red'
                            }">
                                <svg class="w-7 h-7" :class="{
                                    'text-orange-600 dark:text-orange-400': test.color === 'orange',
                                    'text-amber-600 dark:text-amber-400': test.color === 'amber',
                                    'text-yellow-600 dark:text-yellow-400': test.color === 'yellow',
                                    'text-rose-600 dark:text-rose-400': test.color === 'rose',
                                    'text-pink-600 dark:text-pink-400': test.color === 'pink',
                                    'text-red-600 dark:text-red-400': test.color === 'red'
                                }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                </svg>
                            </div>
                            
                            <!-- Title -->
                            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3" x-text="test.title"></h3>
                            
                            <!-- Description -->
                            <p class="text-slate-600 dark:text-slate-400 text-sm mb-5" x-text="test.description"></p>
                            
                            <!-- Features -->
                            <ul class="space-y-2">
                                <template x-for="(feature, fIndex) in test.features" :key="fIndex">
                                    <li class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400">
                                        <svg class="w-4 h-4 text-orange-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span x-text="feature"></span>
                                    </li>
                                </template>
                            </ul>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>

    {{-- Standards Section --}}
    <section class="py-20 lg:py-32 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16" data-gsap="fade-up">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 text-sm font-semibold mb-4">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ __('Standar Acuan') }}
                </span>
                <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 dark:text-white mb-4">
                    {{ __('Standar yang Kami Gunakan') }}
                </h2>
                <p class="text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                    {{ __('Pengujian dilakukan berdasarkan standar nasional dan internasional yang diakui') }}
                </p>
            </div>

            <!-- Standards Grid -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6" data-gsap-stagger="scale">
                <!-- Standard 1 -->
                <div class="p-6 bg-slate-50 dark:bg-slate-800/50 rounded-2xl border border-slate-100 dark:border-slate-700 text-center hover:shadow-lg transition-all duration-300" data-gsap-item>
                    <div class="w-16 h-16 mx-auto mb-4 bg-orange-100 dark:bg-orange-900/30 rounded-2xl flex items-center justify-center">
                        <span class="text-2xl font-bold text-orange-600 dark:text-orange-400">PP</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">PP No. 33/2007</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">{{ __('Peraturan Pemerintah tentang Keselamatan Radiasi Pengion') }}</p>
                </div>

                <!-- Standard 2 -->
                <div class="p-6 bg-slate-50 dark:bg-slate-800/50 rounded-2xl border border-slate-100 dark:border-slate-700 text-center hover:shadow-lg transition-all duration-300" data-gsap-item>
                    <div class="w-16 h-16 mx-auto mb-4 bg-orange-100 dark:bg-orange-900/30 rounded-2xl flex items-center justify-center">
                        <span class="text-xl font-bold text-orange-600 dark:text-orange-400">IAEA</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">IAEA BSS</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">International Basic Safety Standards for Radiation Protection</p>
                </div>

                <!-- Standard 3 -->
                <div class="p-6 bg-slate-50 dark:bg-slate-800/50 rounded-2xl border border-slate-100 dark:border-slate-700 text-center hover:shadow-lg transition-all duration-300" data-gsap-item>
                    <div class="w-16 h-16 mx-auto mb-4 bg-orange-100 dark:bg-orange-900/30 rounded-2xl flex items-center justify-center">
                        <span class="text-xl font-bold text-orange-600 dark:text-orange-400">IEC</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">IEC 60601</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Standard for Medical Electrical Equipment Safety</p>
                </div>

                <!-- Standard 4 -->
                <div class="p-6 bg-slate-50 dark:bg-slate-800/50 rounded-2xl border border-slate-100 dark:border-slate-700 text-center hover:shadow-lg transition-all duration-300" data-gsap-item>
                    <div class="w-16 h-16 mx-auto mb-4 bg-orange-100 dark:bg-orange-900/30 rounded-2xl flex items-center justify-center">
                        <span class="text-xl font-bold text-orange-600 dark:text-orange-400">ACR</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">ACR Guidelines</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">American College of Radiology Technical Standards</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Process Section --}}
    <section class="py-20 lg:py-32 bg-slate-50 dark:bg-slate-800/50 relative overflow-hidden">
        <!-- Background Effects -->
        <div class="absolute inset-0">
            <div class="absolute top-20 left-10 w-72 h-72 bg-orange-100/50 dark:bg-orange-900/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-amber-100/50 dark:bg-amber-900/20 rounded-full blur-3xl"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-20" data-gsap="fade-up">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 text-sm font-semibold mb-4">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    {{ __('Proses Kerja') }}
                </span>
                <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 dark:text-white mb-4">
                    {{ $page->process_title ?? __('Alur Layanan Uji Paparan') }}
                </h2>
                <p class="text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                    {{ __('Proses pengujian yang sistematis untuk memastikan keamanan radiasi yang optimal') }}
                </p>
            </div>

            <!-- Interactive Timeline -->
            <div 
                x-data='{ 
                    activeStep: 1,
                    steps: @json($page->process_steps ?? [], JSON_UNESCAPED_SLASHES)
                }'
                class="relative"
            >
                <!-- Desktop Timeline -->
                <div class="hidden lg:block">
                    <!-- Progress Line Background -->
                    <div class="absolute top-16 left-0 right-0 h-1 bg-slate-200 dark:bg-slate-700 rounded-full"></div>
                    
                    <!-- Animated Progress Line -->
                    <div 
                        class="absolute top-16 left-0 h-1 bg-gradient-to-r from-orange-500 via-amber-500 to-emerald-500 rounded-full transition-all duration-700 ease-out"
                        :style="'width: ' + ((activeStep - 1) / 3 * 100) + '%'"
                    ></div>

                    <!-- Steps -->
                    <div class="grid grid-cols-4 gap-8">
                        <template x-for="step in steps" :key="step.id">
                            <div 
                                class="relative cursor-pointer group"
                                @click="activeStep = step.id"
                                @mouseenter="activeStep = step.id"
                            >
                                <!-- Step Circle -->
                                <div 
                                    class="relative z-10 mx-auto w-32 h-32 rounded-full flex items-center justify-center transition-all duration-500 transform"
                                    :class="activeStep >= step.id 
                                        ? 'bg-gradient-to-br from-orange-500 to-amber-500 shadow-2xl shadow-orange-500/40 scale-100' 
                                        : 'bg-slate-100 dark:bg-slate-800 scale-90 group-hover:scale-95'"
                                >
                                    <!-- Inner Circle -->
                                    <div 
                                        class="w-24 h-24 rounded-full flex items-center justify-center transition-all duration-500"
                                        :class="activeStep >= step.id 
                                            ? 'bg-white/20' 
                                            : 'bg-white dark:bg-slate-700'"
                                    >
                                        <!-- Icon -->
                                        <div class="text-center">
                                            <span 
                                                class="text-3xl font-bold transition-colors duration-300"
                                                :class="activeStep >= step.id ? 'text-white' : 'text-slate-400 dark:text-slate-500'"
                                                x-text="step.id"
                                            ></span>
                                        </div>
                                    </div>

                                    <!-- Pulse Animation for Active -->
                                    <div 
                                        x-show="activeStep === step.id"
                                        class="absolute inset-0 rounded-full bg-orange-500/30 animate-ping"
                                    ></div>
                                </div>

                                <!-- Content -->
                                <div class="mt-8 text-center">
                                    <h3 
                                        class="text-lg font-bold mb-2 transition-colors duration-300"
                                        :class="activeStep >= step.id ? 'text-slate-900 dark:text-white' : 'text-slate-500 dark:text-slate-400'"
                                        x-text="step.title"
                                    ></h3>
                                    <p 
                                        class="text-sm transition-colors duration-300"
                                        :class="activeStep >= step.id ? 'text-slate-600 dark:text-slate-400' : 'text-slate-400 dark:text-slate-500'"
                                        x-text="step.description"
                                    ></p>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Detail Card -->
                    <div class="mt-16">
                        <template x-for="step in steps" :key="step.id">
                            <div 
                                x-show="activeStep === step.id"
                                x-transition:enter="transition ease-out duration-500"
                                x-transition:enter-start="opacity-0 transform translate-y-8"
                                x-transition:enter-end="opacity-100 transform translate-y-0"
                                x-transition:leave="transition ease-in duration-300"
                                x-transition:leave-start="opacity-100 transform translate-y-0"
                                x-transition:leave-end="opacity-0 transform -translate-y-8"
                                class="bg-gradient-to-br from-white to-orange-50/50 dark:from-slate-800 dark:to-orange-900/20 rounded-3xl p-8 border border-slate-200/50 dark:border-slate-700/50 shadow-lg"
                            >
                                <div class="flex items-start gap-6">
                                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-orange-500 to-amber-500 flex items-center justify-center flex-shrink-0 shadow-lg shadow-orange-500/30">
                                        <span class="text-2xl font-bold text-white" x-text="step.id"></span>
                                    </div>
                                    <div>
                                        <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-2" x-text="step.title"></h4>
                                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed" x-text="step.detail"></p>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Mobile Timeline -->
                <div class="lg:hidden space-y-6">
                    <template x-for="step in steps" :key="step.id">
                        <div 
                            class="relative pl-8 border-l-2 transition-colors duration-300"
                            :class="activeStep >= step.id ? 'border-orange-500' : 'border-slate-200 dark:border-slate-700'"
                            @click="activeStep = step.id"
                        >
                            <!-- Step Dot -->
                            <div 
                                class="absolute -left-4 top-0 w-8 h-8 rounded-full flex items-center justify-center transition-all duration-500"
                                :class="activeStep >= step.id 
                                    ? 'bg-gradient-to-br from-orange-500 to-amber-500 shadow-lg shadow-orange-500/30' 
                                    : 'bg-slate-200 dark:bg-slate-700'"
                            >
                                <span 
                                    class="text-sm font-bold"
                                    :class="activeStep >= step.id ? 'text-white' : 'text-slate-500 dark:text-slate-400'"
                                    x-text="step.id"
                                ></span>
                            </div>

                            <!-- Content Card -->
                            <div 
                                class="ml-4 p-5 rounded-2xl transition-all duration-300 cursor-pointer"
                                :class="activeStep === step.id 
                                    ? 'bg-gradient-to-br from-orange-50 to-amber-50 dark:from-orange-900/20 dark:to-amber-900/20 shadow-lg' 
                                    : 'bg-white dark:bg-slate-800/50'"
                            >
                                <h3 
                                    class="font-bold mb-2 transition-colors duration-300"
                                    :class="activeStep >= step.id ? 'text-slate-900 dark:text-white' : 'text-slate-500 dark:text-slate-400'"
                                    x-text="step.title"
                                ></h3>
                                <p 
                                    class="text-sm mb-3"
                                    :class="activeStep >= step.id ? 'text-slate-600 dark:text-slate-400' : 'text-slate-400 dark:text-slate-500'"
                                    x-text="step.description"
                                ></p>
                                <div 
                                    x-show="activeStep === step.id"
                                    x-transition
                                    class="pt-3 border-t border-slate-200 dark:border-slate-700"
                                >
                                    <p class="text-sm text-slate-600 dark:text-slate-400" x-text="step.detail"></p>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="py-20 bg-gradient-to-br from-orange-600 via-orange-700 to-amber-800 relative overflow-hidden">
        <!-- Background Effects -->
        <div class="absolute inset-0">
            <div class="absolute top-0 left-1/4 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-amber-400/20 rounded-full blur-3xl"></div>
        </div>

        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-gsap="fade-up">
            <h2 class="text-3xl lg:text-4xl font-bold text-white mb-6">
                {{ $page->cta_title ?? __('Butuh Layanan Uji Paparan?') }}
            </h2>
            <p class="text-lg text-orange-100 mb-8 max-w-2xl mx-auto">
                {{ $page->cta_description ?? __('Hubungi tim kami untuk konsultasi gratis dan dapatkan penawaran terbaik untuk kebutuhan pengujian paparan radiasi fasilitas Anda.') }}
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a 
                    href="https://wa.me/6281234567890?text=Halo,%20saya%20tertarik%20dengan%20layanan%20Uji%20Paparan" 
                    target="_blank"
                    class="inline-flex items-center gap-2 px-8 py-4 bg-white text-orange-600 font-semibold rounded-full shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105"
                >
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    <span>{{ __('Hubungi Kami') }}</span>
                </a>
                <a 
                    href="{{ route('contact') }}" 
                    class="inline-flex items-center gap-2 px-8 py-4 bg-white/10 text-white font-semibold rounded-full border border-white/30 hover:bg-white/20 transition-all duration-300 hover:scale-105"
                >
                    <span>{{ __('Lihat Kontak Lainnya') }}</span>
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>
            <div style="max-width: 26rem; margin: 2rem auto 0; text-align: left;">
                <x-frontend.contact-barcode-card slot-key="visilab_admin" />
            </div>
        </div>
    </section>
</x-layouts.frontend>
