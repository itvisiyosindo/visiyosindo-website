{{-- Navbar Component --}}
<style>
    .vn-nav-inner {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 12px !important;
        min-height: 60px !important;
        padding-top: 6px !important;
        padding-bottom: 6px !important;
    }
    .vn-nav-brand {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        flex-shrink: 0 !important;
        min-width: 0 !important;
    }
    .vn-nav-brand-title {
        font-size: 14px !important;
        line-height: 1.2 !important;
        white-space: nowrap !important;
    }
    .vn-nav-brand-sub {
        font-size: 10.5px !important;
        line-height: 1.2 !important;
        white-space: nowrap !important;
        margin-top: 1px !important;
    }
    .vn-nav-desktop {
        display: none !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 2px !important;
        min-width: 0 !important;
    }
    .vn-nav-link {
        white-space: nowrap !important;
        padding: 7px 10px !important;
        font-size: 13px !important;
        line-height: 1.2 !important;
        flex-shrink: 0 !important;
    }
    .vn-nav-actions {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        flex-shrink: 0 !important;
    }
    .vn-nav-cta {
        white-space: nowrap !important;
        padding: 7px 14px !important;
        font-size: 12.5px !important;
        line-height: 1.2 !important;
        flex-shrink: 0 !important;
    }
    .vn-nav-mobile-toggle {
        display: flex !important;
    }
    .vn-nav-pill {
        padding-left: 16px !important;
        padding-right: 16px !important;
    }
    @media (min-width: 640px) {
        .vn-nav-pill {
            padding-left: 20px !important;
            padding-right: 20px !important;
        }
    }
    @media (min-width: 1200px) {
        .vn-nav-desktop {
            display: flex !important;
        }
        .vn-nav-mobile-toggle,
        .vn-nav-mobile-menu {
            display: none !important;
        }
    }
    @media (min-width: 1280px) {
        .vn-nav-brand-title {
            font-size: 15px !important;
        }
        .vn-nav-link {
            padding: 7px 12px !important;
            font-size: 13.5px !important;
        }
    }

    /* Self-contained solid vs hero navbar states (zero Tailwind rebuild dependency on cPanel) */
    .vn-nav-shell.is-solid {
        background: rgba(255, 255, 255, 0.94) !important;
        -webkit-backdrop-filter: blur(18px) !important;
        backdrop-filter: blur(18px) !important;
        border: 1px solid rgba(226, 232, 240, 0.85) !important;
        box-shadow: 0 12px 30px -14px rgba(15, 23, 42, 0.16) !important;
    }
    html.dark .vn-nav-shell.is-solid {
        background: rgba(15, 23, 42, 0.92) !important;
        border-color: rgba(51, 65, 85, 0.7) !important;
        box-shadow: 0 12px 30px -14px rgba(2, 6, 23, 0.55) !important;
    }
    .vn-nav-shell.is-hero {
        background: transparent !important;
        border: 1px solid transparent !important;
        box-shadow: none !important;
    }

    .vn-nav-shell.is-hero .vn-nav-brand-title { color: #ffffff !important; }
    .vn-nav-shell.is-hero .vn-nav-brand-sub { color: rgba(255, 255, 255, 0.82) !important; }
    .vn-nav-shell.is-hero .vn-nav-link { color: rgba(255, 255, 255, 0.92) !important; }
    .vn-nav-shell.is-hero .vn-nav-link:hover { color: #ffffff !important; background: rgba(255, 255, 255, 0.12) !important; }
    .vn-nav-shell.is-hero .vn-nav-icon-btn { color: rgba(255, 255, 255, 0.88) !important; }
    .vn-nav-shell.is-hero .vn-nav-icon-btn:hover { color: #ffffff !important; background: rgba(255, 255, 255, 0.12) !important; }
    .vn-nav-shell.is-hero .vn-nav-lang {
        background: rgba(255, 255, 255, 0.16) !important;
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        backdrop-filter: blur(10px);
    }
    .vn-nav-shell.is-hero .vn-nav-lang-item { color: rgba(255, 255, 255, 0.85) !important; }
    .vn-nav-shell.is-hero .vn-nav-lang-item:hover { color: #ffffff !important; }
    .vn-nav-shell.is-hero .vn-nav-cta {
        background: rgba(255, 255, 255, 0.2) !important;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.28) !important;
        backdrop-filter: blur(10px);
    }
    .vn-nav-shell.is-hero .vn-nav-cta:hover { background: rgba(255, 255, 255, 0.3) !important; }

    .vn-nav-shell.is-solid .vn-nav-brand-title { color: #0f172a !important; }
    html.dark .vn-nav-shell.is-solid .vn-nav-brand-title { color: #ffffff !important; }
    .vn-nav-shell.is-solid .vn-nav-brand-sub { color: #64748b !important; }
    html.dark .vn-nav-shell.is-solid .vn-nav-brand-sub { color: #94a3b8 !important; }
    .vn-nav-shell.is-solid .vn-nav-link { color: #334155 !important; }
    html.dark .vn-nav-shell.is-solid .vn-nav-link { color: #cbd5e1 !important; }
    .vn-nav-shell.is-solid .vn-nav-link:hover { background: #f1f5f9 !important; color: #0f172a !important; }
    html.dark .vn-nav-shell.is-solid .vn-nav-link:hover { background: #1e293b !important; color: #ffffff !important; }
    .vn-nav-shell.is-solid .vn-nav-icon-btn { color: #475569 !important; }
    html.dark .vn-nav-shell.is-solid .vn-nav-icon-btn { color: #94a3b8 !important; }
    .vn-nav-shell.is-solid .vn-nav-icon-btn:hover { background: #f1f5f9 !important; color: #0f172a !important; }
    html.dark .vn-nav-shell.is-solid .vn-nav-icon-btn:hover { background: #1e293b !important; color: #ffffff !important; }
    .vn-nav-shell.is-solid .vn-nav-lang {
        background: #f1f5f9 !important;
        border: 1px solid #e2e8f0 !important;
    }
    html.dark .vn-nav-shell.is-solid .vn-nav-lang {
        background: #1e293b !important;
        border-color: #334155 !important;
    }
    .vn-nav-shell.is-solid .vn-nav-lang-item { color: #475569 !important; }
    html.dark .vn-nav-shell.is-solid .vn-nav-lang-item { color: #94a3b8 !important; }
    .vn-nav-shell .vn-nav-lang-item.is-active {
        background: #2563eb !important;
        color: #ffffff !important;
        font-weight: 700 !important;
    }
    .vn-nav-shell.is-solid .vn-nav-cta {
        background: #2563eb !important;
        color: #ffffff !important;
        border: 1px solid transparent !important;
    }
    .vn-nav-shell.is-solid .vn-nav-cta:hover { background: #1d4ed8 !important; }

    .vn-dd-nowrap { white-space: nowrap !important; }
</style>
<nav x-data="{
    mobileOpen: false,
    aboutDropdown: false,
    productsDropdown: false,
    visilabDropdown: false,
    navScrolled: window.scrollY > 40,
    solidPage: document.documentElement.dataset.navbarSolid === 'true',
    get isSolid() { return this.navScrolled || this.solidPage; },
    init() { this.navScrolled = window.scrollY > 40; }
}" @scroll.window="navScrolled = window.scrollY > 40" @click.away="aboutDropdown = false; productsDropdown = false; visilabDropdown = false"
    class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 py-3 px-3 sm:px-4" :class="isSolid && 'py-2'">
    <div class="vn-nav-shell navbar-bg-scrolled max-w-7xl mx-auto transition-all duration-500"
        :class="isSolid ?
            ('is-solid vn-nav-pill ' + (mobileOpen ? 'rounded-3xl pb-3' : 'rounded-full')) :
            'is-hero px-2'">
        <div class="vn-nav-inner">
            <!-- Logo -->
            <a href="/" class="vn-nav-brand group">
                <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 transition-all duration-300 group-hover:scale-105"
                    :class="isSolid ? 'bg-gradient-to-br from-blue-500 to-blue-600 shadow-md shadow-blue-500/25' :
                        'bg-white/20 backdrop-blur-sm'">
                    <img src="{{ URL::asset('assets/logo/visiyosindo.png') }}" alt="{{ config('app.name') }}"
                        class="w-9 h-9 object-contain">
                </div>
                <div class="hidden sm:block">
                    <span class="vn-nav-brand-title font-bold block transition-colors duration-300"
                        :class="isSolid ? 'text-slate-900 dark:text-white' : 'text-white'">{{ config('app.name') }}</span>
                    <span class="vn-nav-brand-sub block transition-colors duration-300 italic"
                        :class="isSolid ? 'text-slate-500 dark:text-slate-400' : 'text-white/80'">{{ __('Affordable Healthcare Solutions') }}</span>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <div class="vn-nav-desktop">
                <!-- Home -->
                <a href="/" class="vn-nav-link font-medium rounded-full transition-all duration-300"
                    :class="isSolid ? 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' :
                        'text-white/90 hover:text-white hover:bg-white/10'">
                    {{ __('Home') }}
                </a>

                <!-- About Us Dropdown -->
                <div class="relative shrink-0" @mouseenter="aboutDropdown = true" @mouseleave="aboutDropdown = false">
                    <button
                        class="vn-nav-link inline-flex items-center gap-1 font-medium rounded-full transition-all duration-300 cursor-pointer"
                        :class="isSolid ? 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' :
                            'text-white/90 hover:text-white hover:bg-white/10'">
                        <span>{{ __('About Us') }}</span>
                        <svg class="w-3.5 h-3.5 shrink-0 transition-transform duration-200"
                            :class="aboutDropdown ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <!-- Dropdown Menu -->
                    <div x-show="aboutDropdown" x-cloak x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-2"
                        class="absolute top-full left-0 mt-2 w-48 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden py-2">
                        <a href="{{ route('our-team') }}"
                            class="flex items-center gap-3 px-4 py-3 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                            <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{ __('Team') }}
                        </a>
                        <a href="{{ route('our-partners') }}"
                            class="flex items-center gap-3 px-4 py-3 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                            <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            {{ __('Partners') }}
                        </a>
                        <a href="{{ route('gallery') }}"
                            class="flex items-center gap-3 px-4 py-3 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                            <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            {{ __('Gallery') }}
                        </a>
                        <a href="{{ route('certificates') }}"
                            class="flex items-center gap-3 px-4 py-3 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                            <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                            </svg>
                            {{ __('Certificates') }}
                        </a>
                        <a href="{{ route('our-offices') }}"
                            class="flex items-center gap-3 px-4 py-3 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                            <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{ __('Alamat Kantor') }}
                        </a>
                    </div>
                </div>

                <!-- Products Dropdown -->
                <div class="relative shrink-0" @mouseenter="productsDropdown = true" @mouseleave="productsDropdown = false">
                    <button type="button" @click="productsDropdown = !productsDropdown"
                        class="vn-nav-link inline-flex items-center gap-1 font-medium rounded-full transition-all duration-300 cursor-pointer"
                        :class="isSolid ? 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' :
                            'text-white/90 hover:text-white hover:bg-white/10'">
                        <span>{{ __('Products') }}</span>
                        <svg class="w-3.5 h-3.5 shrink-0 transition-transform duration-200"
                            :class="productsDropdown ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="productsDropdown" x-cloak x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-2"
                        class="absolute top-full left-0 mt-2 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden py-2"
                        style="width: 17.5rem;">
                        {{-- 1. All Product (berdasarkan brand) --}}
                        <a href="{{ route('products') }}"
                            class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-700 transition-colors">
                            <span class="w-2 h-2 rounded-full bg-blue-600 shrink-0"></span>
                            <span>All Product</span>
                        </a>

                        {{-- 2. Kategori Package (drop down) --}}
                        <div x-data="{ pkgOpen: true }" class="border-t border-slate-100 dark:border-slate-700/70 mt-1 pt-1">
                            <button type="button" @click.stop="pkgOpen = !pkgOpen"
                                class="w-full flex items-center justify-between gap-2 px-4 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer">
                                <span class="flex items-center gap-3">
                                    <span class="w-2 h-2 rounded-full bg-indigo-500 shrink-0"></span>
                                    <span>Kategori Package</span>
                                </span>
                                <svg class="w-3.5 h-3.5 shrink-0 transition-transform duration-200" :class="pkgOpen ? 'rotate-180' : ''"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="pkgOpen" x-cloak class="bg-slate-50/80 dark:bg-slate-900/50 py-1">
                                <a href="{{ route('products.segment', 'rsia') }}"
                                    class="flex flex-col pl-9 pr-4 py-2 text-xs text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                                    <span class="font-semibold flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500 shrink-0"></span>
                                        RS Package
                                    </span>
                                    <span class="text-[10px] text-slate-500 dark:text-slate-400 pl-3.5 mt-0.5 leading-tight">Government / RSIA / Public Hospital</span>
                                </a>
                                <a href="{{ route('products.segment', 'klinik') }}"
                                    class="flex flex-col pl-9 pr-4 py-2 text-xs text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                                    <span class="font-semibold flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                                        Klinik Package
                                    </span>
                                    <span class="text-[10px] text-slate-500 dark:text-slate-400 pl-3.5 mt-0.5 leading-tight">MCU, Mobile Station MCU</span>
                                </a>
                                <a href="{{ route('products.segment', 'vet') }}"
                                    class="flex items-center gap-2 pl-9 pr-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span>
                                    VET Package
                                </a>
                                <a href="{{ route('products.segment', 'dental') }}"
                                    class="flex items-center gap-2 pl-9 pr-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-500 shrink-0"></span>
                                    Dental Package
                                </a>
                            </div>
                        </div>

                        {{-- 3. Search by name --}}
                        <form action="{{ route('products') }}" method="GET" class="border-t border-slate-100 dark:border-slate-700/70 mt-1 px-3 py-2.5" @click.stop>
                            <div class="relative flex items-center">
                                <input type="text" name="search" placeholder="Search by name..."
                                    class="w-full pl-3 pr-8 py-1.5 text-xs rounded-xl border border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <button type="submit" aria-label="Cari produk"
                                    class="absolute right-2 text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </button>
                            </div>
                        </form>

                        {{-- 4. Special Offers --}}
                        <div class="border-t border-slate-100 dark:border-slate-700/70 pt-1">
                            <a href="{{ route('products.special-offers') }}"
                                class="flex items-center justify-between gap-2 px-4 py-2.5 text-sm font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-slate-700 transition-colors">
                                <span class="flex items-center gap-3">
                                    <span class="w-2 h-2 rounded-full bg-rose-500 shrink-0"></span>
                                    <span>Special Offers</span>
                                </span>
                                <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-rose-100 dark:bg-rose-900/40 text-rose-600 dark:text-rose-300">Promo</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Service -->
                <a href="{{ route('after-sales') }}"
                    class="vn-nav-link font-medium rounded-full transition-all duration-300"
                    :class="isSolid ? 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' :
                        'text-white/90 hover:text-white hover:bg-white/10'">
                    {{ __('Service') }}
                </a>

                <!-- News & Event -->
                <a href="{{ route('news') }}"
                    class="vn-nav-link font-medium rounded-full transition-all duration-300"
                    :class="isSolid ? 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' :
                        'text-white/90 hover:text-white hover:bg-white/10'">
                    {{ __('News & Event') }}
                </a>

                <!-- Contact -->
                <a href="{{ route('contact') }}"
                    class="vn-nav-link font-medium rounded-full transition-all duration-300"
                    :class="isSolid ? 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' :
                        'text-white/90 hover:text-white hover:bg-white/10'">
                    {{ __('Contact') }}
                </a>

                <!-- Visilab Dropdown -->
                <div class="relative shrink-0" @mouseenter="visilabDropdown = true" @mouseleave="visilabDropdown = false">
                    <button
                        class="vn-nav-link inline-flex items-center gap-1 font-medium rounded-full transition-all duration-300 cursor-pointer"
                        :class="isSolid ? 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' :
                            'text-white/90 hover:text-white hover:bg-white/10'">
                        <span>{{ __('Visilab') }}</span>
                        <svg class="w-3.5 h-3.5 shrink-0 transition-transform duration-200"
                            :class="visilabDropdown ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <!-- Dropdown Menu -->
                    <div x-show="visilabDropdown" x-cloak x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-2"
                        class="absolute top-full right-0 mt-2 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden py-2"
                        style="min-width: 17.5rem;">
                        <a href="{{ route('visilab.team') }}"
                            class="vn-dd-nowrap flex items-center gap-3 px-4 py-3 text-sm font-semibold text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-700 border-b border-slate-100 dark:border-slate-700/70 mb-1 transition-colors">
                            <svg class="w-4 h-4 shrink-0 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>{{ __('Team Visilab') }}</span>
                        </a>
                        <a href="{{ route('visilab.uji-kesesuaian') }}"
                            class="vn-dd-nowrap flex items-center gap-3 px-4 py-3 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                            <svg class="w-4 h-4 shrink-0 text-green-500" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ __('Quality Assurance X-Ray') }}</span>
                        </a>
                        <a href="{{ route('visilab.uji-paparan') }}"
                            class="flex items-center gap-3 px-4 py-3 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                            <svg class="w-4 h-4 text-orange-500" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            {{ __('Uji Paparan') }}
                        </a>
                        <a href="{{ route('visilab.uji-kalibrasi') }}"
                            class="flex items-center gap-3 px-4 py-3 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                            <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            {{ __('Uji Kalibrasi') }}
                        </a>
                        <a href="{{ route('visilab.evaluasi-tld') }}"
                            class="flex items-center gap-3 px-4 py-3 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                            <svg class="w-4 h-4 text-cyan-500" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            {{ __('Evaluasi TLD') }}
                        </a>
                        <div x-data="{ academyOpen: false }" class="border-t border-slate-100 dark:border-slate-700/70 mt-1 pt-1">
                            <button type="button" @click.stop="academyOpen = !academyOpen"
                                class="w-full flex items-center justify-between gap-2 px-4 py-3 text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer">
                                <span class="flex items-center gap-3">
                                    <svg class="w-4 h-4 shrink-0 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                    </svg>
                                    <span class="notranslate" translate="no">Visi Academy</span>
                                </span>
                                <svg class="w-3.5 h-3.5 shrink-0 transition-transform duration-200" :class="academyOpen ? 'rotate-180' : ''"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="academyOpen" x-cloak class="bg-slate-50/80 dark:bg-slate-900/50 py-1">
                                <a href="{{ route('visilab.ppr') }}"
                                    class="flex items-center gap-2.5 pl-9 pr-4 py-2.5 text-xs font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                                    <span class="w-1.5 h-1.5 rounded-full bg-purple-500 shrink-0"></span>
                                    {{ __('PPR TK. 2 Medik') }}
                                </a>
                                <a href="{{ route('visilab.penyegaran-ppr') }}"
                                    class="flex items-center gap-2.5 pl-9 pr-4 py-2.5 text-xs font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span>
                                    {{ __('Penyegaran TK. 2 Medik') }}
                                </a>
                                <a href="{{ route('visilab.webinar-edukasi') }}"
                                    class="flex items-center gap-2.5 pl-9 pr-4 py-2.5 text-xs font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                                    {{ __('Webinar Edukasi') }}
                                </a>
                                <a href="{{ route('visilab.lab-xray') }}"
                                    class="flex items-center gap-2.5 pl-9 pr-4 py-2.5 text-xs font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-500 shrink-0"></span>
                                    {{ __('Lab X-Ray') }}
                                </a>
                                <a href="{{ route('visilab.membership') }}"
                                    class="flex items-center gap-2.5 pl-9 pr-4 py-2.5 text-xs font-semibold text-purple-600 dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-slate-700 transition-colors">
                                    <span class="w-1.5 h-1.5 rounded-full bg-pink-500 shrink-0"></span>
                                    {{ __('Membership Visilab') }}
                                </a>
                            </div>
                        </div>
                        <a href="{{ route('business-partner.index') }}"
                            class="flex items-center gap-3 px-4 py-3 text-sm font-semibold text-emerald-700 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-slate-700 border-t border-slate-100 dark:border-slate-700/70 mt-1 transition-colors">
                            <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            {{ __('Business Partner') }}
                        </a>
                    </div>
                </div>

                <!-- SGM -->
                <a href="{{ route('sgm') }}"
                    class="vn-nav-link font-medium rounded-full transition-all duration-300"
                    :class="isSolid ? 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' :
                        'text-white/90 hover:text-white hover:bg-white/10'">
                    {{ __('SGM') }}
                </a>

                <!-- Karir -->
                <a href="{{ route('karir') }}"
                    class="vn-nav-link font-medium rounded-full transition-all duration-300"
                    :class="isSolid ? 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' :
                        'text-white/90 hover:text-white hover:bg-white/10'">
                    {{ __('Careers') }}
                </a>
            </div>

            <!-- Right Actions -->
            <div class="vn-nav-actions">
                @php
                    $currentLocale = app()->getLocale();
                @endphp

                <!-- Language Toggle Switch (ID / EN) -->
                <div class="vn-nav-lang flex items-center p-0.5 rounded-full text-xs font-semibold transition-all duration-300 shadow-2xs shrink-0">
                    <a href="{{ route('set-locale', 'id') }}"
                        @click.prevent="window.changeWebsiteLanguage ? window.changeWebsiteLanguage('id') : (window.location.href='{{ route('set-locale', 'id') }}')"
                        class="vn-nav-lang-item px-2.5 py-1 rounded-full transition-all duration-200 flex items-center gap-1 cursor-pointer select-none whitespace-nowrap {{ $currentLocale === 'id' ? 'is-active' : '' }}"
                        title="Bahasa Indonesia">
                        <span class="text-xs">ID</span>
                    </a>
                    <a href="{{ route('set-locale', 'en') }}"
                        @click.prevent="window.changeWebsiteLanguage ? window.changeWebsiteLanguage('en') : (window.location.href='{{ route('set-locale', 'en') }}')"
                        class="vn-nav-lang-item px-2.5 py-1 rounded-full transition-all duration-200 flex items-center gap-1 cursor-pointer select-none whitespace-nowrap {{ $currentLocale === 'en' ? 'is-active' : '' }}"
                        title="English">
                        <span class="text-xs">EN</span>
                    </a>
                </div>

                <!-- Theme Toggle -->
                <button @click="toggleDarkMode()"
                    class="vn-nav-icon-btn w-9 h-9 rounded-full flex items-center justify-center shrink-0 transition-all duration-300 cursor-pointer"
                    title="{{ __('Toggle Mode Tampilan') }}">
                    <svg x-show="!darkMode" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                    <svg x-show="darkMode" x-cloak class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </button>

                <!-- Login / Portal Button -->
                @auth
                    <a href="{{ Auth::user()->isStudent() ? route('student.dashboard') : route('dashboard') }}"
                        class="vn-nav-cta hidden sm:inline-flex items-center gap-1.5 rounded-full font-semibold transition-all duration-300">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        @if(Auth::user()->isStudent())
                            <span class="notranslate" translate="no">Visi Academy</span>
                        @else
                            <span>Dashboard</span>
                        @endif
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="vn-nav-cta hidden sm:inline-flex items-center gap-1.5 rounded-full font-semibold transition-all duration-300">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        <span>Masuk</span>
                    </a>
                @endauth

                <!-- Mobile Menu Button -->
                <button @click="mobileOpen = !mobileOpen"
                    class="vn-nav-icon-btn vn-nav-mobile-toggle w-9 h-9 rounded-full items-center justify-center shrink-0 transition-all duration-300 cursor-pointer">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-4" x-cloak class="vn-nav-mobile-menu mt-3"
            :class="isSolid ? 'bg-white dark:bg-slate-800 rounded-2xl shadow-lg p-4' :
                'bg-white/10 backdrop-blur-xl rounded-2xl p-4'">
            <div class="flex flex-col gap-1">
                <a href="/" @click="mobileOpen = false"
                    class="px-4 py-3 text-sm font-medium rounded-xl transition-all duration-300"
                    :class="isSolid ? 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' :
                        'text-white hover:bg-white/10'">
                    {{ __('Home') }}
                </a>

                <!-- Mobile About Us Accordion -->
                <div x-data="{ open: false }">
                    <button @click="open = !open"
                        class="w-full flex items-center justify-between px-4 py-3 text-sm font-medium rounded-xl transition-all duration-300"
                        :class="isSolid ? 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' :
                            'text-white hover:bg-white/10'">
                        <span>{{ __('About Us') }}</span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 -translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-2" class="pl-4 overflow-hidden">
                        <a href="{{ route('our-team') }}" @click="mobileOpen = false"
                            class="block px-4 py-2 text-sm"
                            :class="isSolid ? 'text-slate-600 dark:text-slate-400' : 'text-white/80'">{{ __('Team') }}</a>
                        <a href="{{ route('our-partners') }}" @click="mobileOpen = false"
                            class="block px-4 py-2 text-sm"
                            :class="isSolid ? 'text-slate-600 dark:text-slate-400' : 'text-white/80'">{{ __('Partners') }}</a>
                        <a href="{{ route('gallery') }}" @click="mobileOpen = false" class="block px-4 py-2 text-sm"
                            :class="isSolid ? 'text-slate-600 dark:text-slate-400' : 'text-white/80'">{{ __('Gallery') }}</a>
                        <a href="{{ route('certificates') }}" @click="mobileOpen = false"
                            class="block px-4 py-2 text-sm"
                            :class="isSolid ? 'text-slate-600 dark:text-slate-400' : 'text-white/80'">{{ __('Certificates') }}</a>
                        <a href="{{ route('our-offices') }}" @click="mobileOpen = false"
                            class="block px-4 py-2 text-sm"
                            :class="isSolid ? 'text-slate-600 dark:text-slate-400' : 'text-white/80'">{{ __('Alamat Kantor') }}</a>
                    </div>
                </div>

                <!-- Mobile Products Accordion -->
                <div x-data="{ open: false }">
                    <button type="button" @click="open = !open"
                        class="w-full flex items-center justify-between px-4 py-3 text-sm font-medium rounded-xl transition-all duration-300"
                        :class="isSolid ? 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' :
                            'text-white hover:bg-white/10'">
                        <span>{{ __('Products') }}</span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="pl-4 mt-1 space-y-1">
                        <a href="{{ route('products') }}" @click="mobileOpen = false"
                            class="block px-4 py-2 text-sm font-semibold"
                            :class="isSolid ? 'text-blue-600 dark:text-blue-400' : 'text-white'">All Product</a>
                        <div x-data="{ pkgOpen: false }">
                            <button type="button" @click="pkgOpen = !pkgOpen"
                                class="w-full flex items-center justify-between px-4 py-2 text-sm font-medium"
                                :class="isSolid ? 'text-slate-600 dark:text-slate-400' : 'text-white/80'">
                                <span>Kategori Package</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="pkgOpen ? 'rotate-180' : ''"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="pkgOpen" x-cloak class="pl-4">
                                <a href="{{ route('products.segment', 'rsia') }}" @click="mobileOpen = false"
                                    class="block px-4 py-1.5 text-xs"
                                    :class="isSolid ? 'text-slate-600 dark:text-slate-400' : 'text-white/80'">RS Package</a>
                                <a href="{{ route('products.segment', 'klinik') }}" @click="mobileOpen = false"
                                    class="block px-4 py-1.5 text-xs"
                                    :class="isSolid ? 'text-slate-600 dark:text-slate-400' : 'text-white/80'">Klinik Package (MCU, Mobile Station MCU)</a>
                                <a href="{{ route('products.segment', 'vet') }}" @click="mobileOpen = false"
                                    class="block px-4 py-1.5 text-xs"
                                    :class="isSolid ? 'text-slate-600 dark:text-slate-400' : 'text-white/80'">VET Package</a>
                                <a href="{{ route('products.segment', 'dental') }}" @click="mobileOpen = false"
                                    class="block px-4 py-1.5 text-xs"
                                    :class="isSolid ? 'text-slate-600 dark:text-slate-400' : 'text-white/80'">Dental Package</a>
                            </div>
                        </div>
                        <form action="{{ route('products') }}" method="GET" class="px-4 py-1.5">
                            <input type="text" name="search" placeholder="Search by name..."
                                class="w-full px-3 py-1.5 text-xs rounded-lg border border-slate-300 dark:border-slate-600 bg-white/90 dark:bg-slate-900 text-slate-800 dark:text-white">
                        </form>
                        <a href="{{ route('products.special-offers') }}" @click="mobileOpen = false"
                            class="block px-4 py-2 text-sm font-semibold"
                            :class="isSolid ? 'text-rose-600 dark:text-rose-400' : 'text-rose-300'">Special Offers</a>
                    </div>
                </div>

                <a href="{{ route('after-sales') }}" @click="mobileOpen = false"
                    class="px-4 py-3 text-sm font-medium rounded-xl transition-all duration-300"
                    :class="isSolid ? 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' :
                        'text-white hover:bg-white/10'">
                    {{ __('Service') }}
                </a>

                <a href="{{ route('news') }}" @click="mobileOpen = false"
                    class="px-4 py-3 text-sm font-medium rounded-xl transition-all duration-300"
                    :class="isSolid ? 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' :
                        'text-white hover:bg-white/10'">
                    {{ __('News & Event') }}
                </a>

                <a href="{{ route('contact') }}" @click="mobileOpen = false"
                    class="px-4 py-3 text-sm font-medium rounded-xl transition-all duration-300"
                    :class="isSolid ? 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' :
                        'text-white hover:bg-white/10'">
                    {{ __('Contact') }}
                </a>

                <!-- Mobile Visilab Accordion -->
                <div x-data="{ open: false }">
                    <button @click="open = !open"
                        class="w-full flex items-center justify-between px-4 py-3 text-sm font-medium rounded-xl transition-all duration-300"
                        :class="isSolid ? 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' :
                            'text-white hover:bg-white/10'">
                        <span>{{ __('Visilab') }}</span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 -translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-2" class="pl-4 overflow-hidden">
                        <a href="{{ route('visilab.team') }}" @click="mobileOpen = false"
                            class="block px-4 py-2 text-sm font-semibold"
                            :class="isSolid ? 'text-blue-600 dark:text-blue-400' : 'text-cyan-300'">{{ __('Team Visilab') }}</a>
                        <a href="{{ route('visilab.uji-kesesuaian') }}" @click="mobileOpen = false"
                            class="block px-4 py-2 text-sm"
                            :class="isSolid ? 'text-slate-600 dark:text-slate-400' : 'text-white/80'">{{ __('Quality Assurance X-Ray') }}</a>
                        <a href="{{ route('visilab.uji-paparan') }}" @click="mobileOpen = false"
                            class="block px-4 py-2 text-sm"
                            :class="isSolid ? 'text-slate-600 dark:text-slate-400' : 'text-white/80'">{{ __('Uji Paparan') }}</a>
                        <a href="{{ route('visilab.uji-kalibrasi') }}" @click="mobileOpen = false"
                            class="block px-4 py-2 text-sm"
                            :class="isSolid ? 'text-slate-600 dark:text-slate-400' : 'text-white/80'">{{ __('Uji Kalibrasi') }}</a>
                        <a href="{{ route('visilab.evaluasi-tld') }}" @click="mobileOpen = false"
                            class="block px-4 py-2 text-sm"
                            :class="isSolid ? 'text-slate-600 dark:text-slate-400' : 'text-white/80'">{{ __('Evaluasi TLD') }}</a>
                        <div x-data="{ academyOpen: false }">
                            <button type="button" @click="academyOpen = !academyOpen"
                                class="w-full flex items-center justify-between px-4 py-2 text-sm font-medium"
                                :class="isSolid ? 'text-slate-600 dark:text-slate-400' : 'text-white/80'">
                                <span class="notranslate" translate="no">Visi Academy</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="academyOpen ? 'rotate-180' : ''"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="academyOpen" x-cloak class="pl-4">
                                <a href="{{ route('visilab.ppr') }}" @click="mobileOpen = false"
                                    class="block px-4 py-1.5 text-xs"
                                    :class="isSolid ? 'text-slate-600 dark:text-slate-400' : 'text-white/80'">{{ __('PPR TK. 2 Medik') }}</a>
                                <a href="{{ route('visilab.penyegaran-ppr') }}" @click="mobileOpen = false"
                                    class="block px-4 py-1.5 text-xs"
                                    :class="isSolid ? 'text-slate-600 dark:text-slate-400' : 'text-white/80'">{{ __('Penyegaran TK. 2 Medik') }}</a>
                                <a href="{{ route('visilab.webinar-edukasi') }}" @click="mobileOpen = false"
                                    class="block px-4 py-1.5 text-xs"
                                    :class="isSolid ? 'text-slate-600 dark:text-slate-400' : 'text-white/80'">{{ __('Webinar Edukasi') }}</a>
                                <a href="{{ route('visilab.lab-xray') }}" @click="mobileOpen = false"
                                    class="block px-4 py-1.5 text-xs"
                                    :class="isSolid ? 'text-slate-600 dark:text-slate-400' : 'text-white/80'">{{ __('Lab X-Ray') }}</a>
                                <a href="{{ route('visilab.membership') }}" @click="mobileOpen = false"
                                    class="block px-4 py-1.5 text-xs font-semibold"
                                    :class="isSolid ? 'text-purple-600 dark:text-purple-400' : 'text-purple-300'">{{ __('Membership Visilab') }}</a>
                            </div>
                        </div>
                        <a href="{{ route('business-partner.index') }}" @click="mobileOpen = false"
                            class="block px-4 py-2 text-sm font-semibold"
                            :class="isSolid ? 'text-emerald-600 dark:text-emerald-400' : 'text-emerald-300'">{{ __('Business Partner') }}</a>
                    </div>
                </div>

                <a href="{{ route('sgm') }}" @click="mobileOpen = false"
                    class="px-4 py-3 text-sm font-medium rounded-xl transition-all duration-300"
                    :class="isSolid ? 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' :
                        'text-white hover:bg-white/10'">
                    {{ __('SGM') }}
                </a>

                <a href="{{ route('karir') }}" @click="mobileOpen = false"
                    class="px-4 py-3 text-sm font-medium rounded-xl transition-all duration-300"
                    :class="isSolid ? 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' :
                        'text-white hover:bg-white/10'">
                    {{ __('Careers') }}
                </a>

                @auth
                    <a href="{{ Auth::user()->isStudent() ? route('student.dashboard') : route('dashboard') }}" @click="mobileOpen = false"
                        class="px-4 py-3 text-sm font-bold rounded-xl bg-blue-600 text-white flex items-center justify-between shadow-xs">
                        @if(Auth::user()->isStudent())
                            <span>Portal Member (<span class="notranslate" translate="no">Visi Academy</span>)</span>
                        @else
                            <span>Dashboard</span>
                        @endif
                        <span>&rarr;</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" @click="mobileOpen = false"
                        class="px-4 py-3 text-sm font-bold rounded-xl bg-blue-600 text-white flex items-center justify-between shadow-xs">
                        <span>Masuk ke Akun</span>
                        <span>&rarr;</span>
                    </a>
                @endauth

                <!-- Mobile Language Selector -->
                <div class="pt-3 mt-2 border-t border-slate-200/50 dark:border-slate-700/50 flex items-center justify-between px-2">
                    <span class="text-xs font-semibold uppercase tracking-wider"
                        :class="isSolid ? 'text-slate-500 dark:text-slate-400' : 'text-white/70'">
                        {{ __('Language') }}
                    </span>
                    <div class="inline-flex p-1 rounded-full text-xs font-semibold"
                        :class="isSolid ? 'bg-slate-100 dark:bg-slate-700' : 'bg-white/20'">
                        <a href="{{ route('set-locale', 'id') }}"
                            @click.prevent="window.changeWebsiteLanguage ? window.changeWebsiteLanguage('id') : (window.location.href='{{ route('set-locale', 'id') }}')"
                            class="px-3 py-1 rounded-full transition-all duration-200 {{ $currentLocale === 'id' ? 'bg-blue-600 text-white shadow-xs font-bold' : '' }}"
                            :class="'{{ $currentLocale }}' === 'id' ? 'bg-blue-600 text-white shadow-xs font-bold' : (isSolid ? 'text-slate-600 dark:text-slate-300' : 'text-white')">
                            🇮🇩 ID
                        </a>
                        <a href="{{ route('set-locale', 'en') }}"
                            @click.prevent="window.changeWebsiteLanguage ? window.changeWebsiteLanguage('en') : (window.location.href='{{ route('set-locale', 'en') }}')"
                            class="px-3 py-1 rounded-full transition-all duration-200 {{ $currentLocale === 'en' ? 'bg-blue-600 text-white shadow-xs font-bold' : '' }}"
                            :class="'{{ $currentLocale }}' === 'en' ? 'bg-blue-600 text-white shadow-xs font-bold' : (isSolid ? 'text-slate-600 dark:text-slate-300' : 'text-white')">
                            🇬🇧 EN
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
