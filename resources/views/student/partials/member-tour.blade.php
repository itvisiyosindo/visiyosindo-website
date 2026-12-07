{{-- Interactive Game-Like Onboarding Tour for Visi Academy Member Portal (Detailed 14-Step Walkthrough) --}}
<style>
    .vm-tour-spotlight {
        position: fixed;
        z-index: 9998;
        border-radius: 16px;
        box-shadow: 0 0 0 9999px rgba(7, 22, 54, 0.72), 0 0 0 3px #f0be4a, 0 0 28px rgba(240, 190, 74, 0.55);
        transition: top 0.32s cubic-bezier(.22,1,.36,1), left 0.32s cubic-bezier(.22,1,.36,1), width 0.32s cubic-bezier(.22,1,.36,1), height 0.32s cubic-bezier(.22,1,.36,1);
        pointer-events: none;
    }
    .vm-tour-pulse {
        position: absolute;
        inset: -5px;
        border-radius: 20px;
        border: 2px solid #f0be4a;
        animation: vmTourPulse 1.6s ease-out infinite;
        pointer-events: none;
    }
    @keyframes vmTourPulse {
        0% { transform: scale(1); opacity: 0.9; }
        100% { transform: scale(1.06); opacity: 0; }
    }
    .vm-tour-badge-click {
        position: absolute;
        top: -14px;
        right: -8px;
        background: linear-gradient(135deg, #f0be4a, #d99b1e);
        color: #071636;
        font-size: 10px;
        font-weight: 800;
        padding: 3px 10px;
        border-radius: 999px;
        box-shadow: 0 4px 12px rgba(240, 190, 74, 0.45);
        white-space: nowrap;
        animation: vmTourBounce 1.1s ease-in-out infinite;
    }
    @keyframes vmTourBounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-4px); }
    }
    .vm-tour-card {
        position: fixed;
        z-index: 9999;
        width: min(390px, calc(100vw - 24px));
        transition: top 0.3s cubic-bezier(.22,1,.36,1), left 0.3s cubic-bezier(.22,1,.36,1);
    }
</style>

<div x-data="visiMemberTour()" x-init="initTour()" @start-member-tour.window="startTour(true)" @keydown.escape.window="if (tourActive || showWelcomePrompt) finishTour(false)">

    <!-- First-Time Welcome Prompt -->
    <div x-cloak x-show="showWelcomePrompt"
        x-transition.opacity
        class="fixed inset-0 z-[9997] flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm">
        <div class="bg-white dark:bg-slate-900 rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl border border-slate-200 dark:border-slate-700 space-y-5 text-center">
            <div class="w-16 h-16 mx-auto rounded-2xl flex items-center justify-center shadow-lg"
                style="background: linear-gradient(135deg, #071636, #1d4ed8);">
                <svg class="w-8 h-8 text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <div class="space-y-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300">
                    Panduan Interaktif Member
                </span>
                <h3 class="text-xl font-extrabold text-slate-900 dark:text-white">
                    Selamat Datang di Visi Academy!
                </h3>
                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                    Ikuti panduan interaktif langkah demi langkah — tinggal klik area yang disorot untuk mempelajari cara daftar kelas, upload bukti bayar, unduh sertifikat, hingga klaim komisi referral.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-2.5 pt-1">
                <button type="button" @click="dismissWelcome()"
                    class="flex-1 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 text-xs font-bold cursor-pointer transition-colors">
                    Nanti Saja
                </button>
                <button type="button" @click="startTour(true)"
                    style="background: linear-gradient(135deg, #071636, #1d4ed8); color: #ffffff;"
                    class="flex-1 px-4 py-2.5 rounded-xl text-xs font-extrabold shadow-md hover:opacity-95 cursor-pointer transition-opacity">
                    Mulai Tutorial →
                </button>
            </div>
        </div>
    </div>

    <!-- Active Interactive Spotlight Overlay -->
    <template x-if="tourActive">
        <div>
            <!-- Click-blocker outside highlighted element; forwards clicks inside spotlight -->
            <div class="fixed inset-0 z-[9997]" @click="handleOverlayClick($event)"></div>

            <!-- Spotlight Cutout Ring -->
            <div class="vm-tour-spotlight"
                :style="`top:${rect.top}px; left:${rect.left}px; width:${rect.width}px; height:${rect.height}px;`">
                <div class="vm-tour-pulse"></div>
                <div class="vm-tour-badge-click" x-show="currentStep().actionHint" x-text="currentStep().actionHint"></div>
            </div>

            <!-- Floating Instruction Card -->
            <div class="vm-tour-card bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 overflow-hidden"
                :style="cardStyle">
                <!-- Progress Bar -->
                <div class="h-1.5 w-full bg-slate-100 dark:bg-slate-800">
                    <div class="h-full transition-all duration-300"
                        style="background: linear-gradient(90deg, #071636, #f0be4a);"
                        :style="`width: ${((stepIndex + 1) / steps.length) * 100}%`"></div>
                </div>

                <div class="p-5 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-blue-50 text-blue-900 dark:bg-blue-950/60 dark:text-blue-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                <span x-text="`Langkah ${stepIndex + 1} / ${steps.length}`"></span>
                            </span>
                            <span x-show="currentStep().category"
                                class="text-[10px] font-bold uppercase tracking-wider text-slate-400"
                                x-text="currentStep().category"></span>
                        </div>
                        <button type="button" @click="finishTour(true)"
                            class="text-[11px] font-bold text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 cursor-pointer">
                            Lewati ✕
                        </button>
                    </div>

                    <div>
                        <h4 class="text-base font-extrabold text-slate-900 dark:text-white mb-1" x-text="currentStep().title"></h4>
                        <p class="text-xs sm:text-[13px] text-slate-600 dark:text-slate-300 leading-relaxed" x-text="currentStep().body"></p>
                    </div>

                    <!-- Detailed Action Checklist -->
                    <template x-if="currentStep().points && currentStep().points.length">
                        <ul class="space-y-1.5 pt-0.5">
                            <template x-for="(point, idx) in currentStep().points" :key="idx">
                                <li class="flex items-start gap-2 text-[11.5px] text-slate-700 dark:text-slate-300 leading-snug">
                                    <span class="shrink-0 mt-0.5 w-4 h-4 rounded-full bg-emerald-100 dark:bg-emerald-950/70 text-emerald-700 dark:text-emerald-300 flex items-center justify-center text-[10px] font-black">✓</span>
                                    <span x-text="point"></span>
                                </li>
                            </template>
                        </ul>
                    </template>

                    <div x-show="currentStep().tip"
                        class="flex items-start gap-2 p-2.5 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200/70 dark:border-amber-800/50 text-[11px] text-amber-900 dark:text-amber-200">
                        <span class="shrink-0 font-bold">💡</span>
                        <span x-text="currentStep().tip"></span>
                    </div>

                    <div class="flex items-center justify-between gap-2 pt-1">
                        <button type="button"
                            @click="prevStep()"
                            x-show="stepIndex > 0"
                            class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-bold cursor-pointer">
                            ← Kembali
                        </button>
                        <div x-show="stepIndex === 0"></div>

                        <button type="button"
                            @click="nextStep()"
                            style="background-color: #071636; color: #ffffff;"
                            class="px-4 py-2 rounded-xl text-xs font-extrabold shadow-sm hover:opacity-95 cursor-pointer flex items-center gap-1.5">
                            <span x-text="stepIndex === steps.length - 1 ? 'Selesai 🎉' : 'Lanjut →'"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>

<script>
function visiMemberTour() {
    const STORAGE_KEY = 'visi_member_tour_done_v1';

    return {
        tourActive: false,
        showWelcomePrompt: false,
        stepIndex: 0,
        rect: { top: 80, left: 24, width: 220, height: 48 },
        cardStyle: 'top: 140px; left: 280px;',
        activeEl: null,
        clickHandler: null,
        resizeHandler: null,

        steps: [
            {
                selector: '[data-tour="nav-overview"]',
                tab: 'overview',
                needsSidebar: true,
                clickAdvances: true,
                category: 'Beranda',
                actionHint: 'Klik menu ini',
                title: 'Beranda Member',
                body: 'Ini adalah halaman utama akun Anda setiap kali selesai login ke Portal Member Visi Academy.',
                points: [
                    'Melihat status keanggotaan & nomor ID Kartu Member Anda',
                    'Akses cepat ke Kartu Member Digital, Benefit, dan Promo aktif'
                ],
                tip: 'Klik tombol "Beranda Member" yang disorot atau tekan Lanjut.'
            },
            {
                selector: '[data-tour="overview-stats"]',
                tab: 'overview',
                needsSidebar: false,
                clickAdvances: false,
                category: 'Beranda',
                actionHint: 'Area Ringkasan',
                title: 'Status Kartu & Fasilitas Member',
                body: 'Bar ringkasan ini menampilkan masa berlaku kartu member, poin reward, dan jumlah fasilitas eksklusif yang aktif di akun Anda.',
                points: [
                    'Status "Aktif" menandakan seluruh diskon member siap digunakan',
                    'Klik "8 Fasilitas ›" kapan saja untuk langsung melihat semua benefit'
                ],
                tip: 'Klik tombol "Kartu Member" di kanan atas kartu ini untuk membuka Kartu Digital.'
            },
            {
                selector: '[data-tour="overview-banners"]',
                tab: 'overview',
                needsSidebar: false,
                clickAdvances: false,
                category: 'Beranda',
                actionHint: 'Bisa digeser',
                title: 'Sorotan Promo, Program & Berita',
                body: 'Bagian ini selalu diperbarui otomatis dengan jadwal pelatihan terbaru, promo diskon, dan pengumuman penting dari Visi Academy.',
                points: [
                    'Geser kartu ke kiri/kanan (atau klik panah) untuk melihat promo lain',
                    'Klik kartu mana saja untuk langsung membuka detail program atau promo'
                ],
                tip: 'Cek bagian ini secara berkala agar tidak ketinggalan kuota early bird!'
            },
            {
                selector: '[data-tour="nav-benefits"]',
                tab: 'benefits',
                needsSidebar: true,
                clickAdvances: true,
                category: 'Benefit',
                actionHint: 'Coba klik!',
                title: 'Menu Benefit & Promo Member',
                body: 'Sekarang kita buka menu Benefit & Promo untuk melihat seluruh hak istimewa anggota Visi Academy.',
                points: [
                    'Diskon Webinar SKP 10%, Pelatihan PPR 10%, dan Training Center 20%',
                    'Akses sesi konsultasi gratis & reward referral hingga 10%'
                ],
                tip: 'Klik menu "Benefit & Promo" yang disorot untuk melanjutkan.'
            },
            {
                selector: '[data-tour="benefits-filter"]',
                tab: 'benefits',
                needsSidebar: false,
                clickAdvances: false,
                category: 'Benefit',
                actionHint: 'Filter kategori',
                title: 'Cara Memilah & Klaim Benefit',
                body: 'Gunakan tombol filter ini untuk menyaring benefit sesuai kebutuhan: Diskon Program, Gratis & Akses Awal, atau Referal & Fee.',
                points: [
                    'Klik kartu benefit untuk melihat syarat atau langsung klaim via WhatsApp/katalog',
                    'Tunjukkan Nomor Kartu Member Anda saat mendaftar layanan offline/Training Center'
                ],
                tip: 'Semua diskon program online otomatis berlaku saat Anda mendaftar dari akun ini.'
            },
            {
                selector: '[data-tour="nav-browse"]',
                tab: 'browse',
                needsSidebar: true,
                clickAdvances: true,
                category: 'Pendaftaran',
                actionHint: 'Coba klik!',
                title: 'Katalog Pelatihan & Webinar',
                body: 'Ingin mendaftar pelatihan PPR atau webinar ber-SKP? Semua program yang sedang buka pendaftaran tersedia di menu ini.',
                points: [
                    'Menampilkan jadwal, biaya, narasumber, dan sisa kuota tiap program',
                    'Proses daftar cepat langsung dari akun tanpa isi ulang data diri'
                ],
                tip: 'Klik menu "Pelatihan & Webinar" untuk melihat cara mendaftar kelas.'
            },
            {
                selector: '[data-tour="browse-filter"]',
                tab: 'browse',
                needsSidebar: false,
                clickAdvances: false,
                category: 'Pendaftaran',
                actionHint: 'Pilih kategori',
                title: 'Alur Daftar Kelas & Kode Referral',
                body: 'Filter antara Pelatihan atau Webinar, lalu klik tombol Daftar pada kelas yang diinginkan.',
                points: [
                    'Di halaman checkout, masukkan Kode Referral rekan (jika ada) untuk potongan tambahan',
                    'Setelah klik konfirmasi daftar, tagihan otomatis masuk ke menu Tagihan & Invoice',
                    'Lakukan transfer & unggah bukti bayar agar akun Anda diverifikasi admin'
                ],
                tip: 'Anda bisa mendaftar lebih dari satu program sekaligus dari katalog ini.'
            },
            {
                selector: '[data-tour="nav-classes"]',
                tab: 'classes',
                needsSidebar: true,
                clickAdvances: true,
                category: 'Belajar',
                actionHint: 'Coba klik!',
                title: 'Program Diikuti & Ruang Kelas',
                body: 'Semua pelatihan dan webinar yang sudah Anda daftarkan akan terkumpul rapi di menu Program Diikuti.',
                points: [
                    'Pantau status pendaftaran: Menunggu Pembayaran → Verifikasi → Aktif',
                    'Setelah status Aktif, klik "Masuk Ruang Kelas" untuk akses link Zoom/materi',
                    'Unduh modul PDF, jadwal, dan rekaman langsung dari dalam Ruang Kelas'
                ],
                tip: 'Klik menu "Program Diikuti" untuk melihat daftar kelas Anda.'
            },
            {
                selector: '[data-tour="nav-history"]',
                tab: 'history',
                needsSidebar: true,
                clickAdvances: true,
                category: 'Sertifikat',
                actionHint: 'Coba klik!',
                title: 'E-Sertifikat & Riwayat Belajar',
                body: 'Seluruh arsip pelatihan yang telah selesai beserta e-Sertifikat PDF resmi tersimpan permanen di sini.',
                points: [
                    'Klik "Unduh Sertifikat PDF" atau "Lihat Sertifikat" untuk menyimpan file resmi',
                    'Setiap sertifikat memiliki kode QR/kode unik yang bisa diverifikasi secara publik',
                    'Arsip tidak akan hilang meskipun Anda ganti perangkat'
                ],
                tip: 'Sertifikat muncul otomatis begitu diterbitkan oleh Admin Visi Academy.'
            },
            {
                selector: '[data-tour="nav-invoices"]',
                tab: 'invoices',
                needsSidebar: true,
                clickAdvances: true,
                category: 'Pembayaran',
                actionHint: 'Coba klik!',
                title: 'Tagihan, Invoice & Upload Bukti Bayar',
                body: 'Menu ini menampilkan seluruh riwayat tagihan pendaftaran Anda beserta status lunas/belum bayar.',
                points: [
                    'Klik "Upload Bukti Pembayaran" pada tagihan yang belum dibayar',
                    'Nomor rekening resmi Visi Academy tampil langsung di popup upload',
                    'Unggah foto/PDF struk transfer (maks. 5 MB), lalu tunggu verifikasi admin',
                    'Invoice lunas bisa dilihat/dicetak kapan saja sebagai bukti administrasi instansi'
                ],
                tip: 'Badge angka kuning di menu ini menandakan jumlah tagihan yang masih perlu dibayar.'
            },
            {
                selector: '[data-tour="nav-affiliate"]',
                tab: 'affiliate',
                needsSidebar: true,
                clickAdvances: true,
                category: 'Komisi',
                actionHint: 'Coba klik!',
                title: 'Rekomendasi & Kemitraan (Referral)',
                body: 'Dapatkan penghasilan tambahan dengan mengajak rekan kerja, dokter, radiografer, atau instansi bergabung di Visi Academy.',
                points: [
                    'Akun Anda otomatis memiliki Kode Referral pribadi (format VISI-XXXXX)',
                    'Anda juga bisa membuat kode custom sendiri yang mudah diingat'
                ],
                tip: 'Klik menu "Rekomendasi & Kemitraan" untuk melihat saldo & cara tarik komisi.'
            },
            {
                selector: '[data-tour="affiliate-balance"]',
                tab: 'affiliate',
                needsSidebar: false,
                clickAdvances: false,
                category: 'Komisi',
                actionHint: 'Saldo & Pencairan',
                title: 'Cara Kerja Komisi & Tarik Saldo',
                body: 'Setiap kali rekan mendaftar memakai kode/link referral Anda dan pembayarannya terverifikasi, komisi otomatis masuk ke saldo ini.',
                points: [
                    'Salin Kode atau Link Referral di bagian bawah halaman ini lalu bagikan ke WA/medsos',
                    'Setelah saldo mencapai batas minimal pencairan, klik tombol "Tarik Komisi"',
                    'Isi nomor rekening/e-wallet tujuan — admin akan memproses transfer ke rekening Anda'
                ],
                tip: 'Rekan yang memakai kode Anda juga ikut mendapat potongan harga khusus!'
            },
            {
                selector: '[data-tour="nav-profile"]',
                tab: 'profile',
                needsSidebar: true,
                clickAdvances: true,
                category: 'Akun',
                actionHint: 'Coba klik!',
                title: 'Profil, Kartu Member & Ganti Password',
                body: 'Di menu Profil & Akun Anda bisa melihat Kartu Member Digital (depan/belakang) serta mengatur seluruh informasi pribadi dan keamanan akun.',
                points: [
                    'Pastikan nama lengkap & gelar sudah sesuai sebelum ikut kelas bersertifikat',
                    'Ubah password secara berkala melalui form Keamanan Akun di sisi kanan'
                ],
                tip: 'Klik menu "Profil & Akun" untuk melihat form data diri Anda.'
            },
            {
                selector: '[data-tour="profile-form"]',
                tab: 'profile',
                needsSidebar: false,
                clickAdvances: false,
                category: 'Selesai',
                actionHint: 'Lengkapi data',
                title: 'Lengkapi Data Diri & Selesai!',
                body: 'Lengkapi Nomor WhatsApp aktif, Asal Instansi/RS, Profesi, dan Alamat Domisili lalu klik Simpan. Jika butuh bantuan, klik tombol "Konsultasi Member (WhatsApp)" di kiri bawah.',
                points: [
                    'Nama lengkap di sini otomatis dipakai untuk cetak e-Sertifikat & Kartu Member',
                    'Klik tombol "Panduan" di pojok kanan atas kapan saja untuk mengulang tutorial ini'
                ],
                tip: 'Selamat! Anda sudah menguasai seluruh fitur Portal Member Visi Academy.'
            }
        ],

        initTour() {
            if (!localStorage.getItem(STORAGE_KEY)) {
                setTimeout(() => {
                    this.showWelcomePrompt = true;
                }, 650);
            }
        },

        dismissWelcome() {
            this.showWelcomePrompt = false;
            localStorage.setItem(STORAGE_KEY, 'dismissed');
        },

        currentStep() {
            return this.steps[this.stepIndex] || this.steps[0];
        },

        startTour(reset = true) {
            this.showWelcomePrompt = false;
            if (reset) this.stepIndex = 0;
            this.tourActive = true;

            this.resizeHandler = () => this.positionSpotlight();
            window.addEventListener('resize', this.resizeHandler);
            window.addEventListener('scroll', this.resizeHandler, true);

            this.applyStep();
        },

        applyStep() {
            this.clearTargetHighlight();
            const step = this.currentStep();
            const isMobile = window.innerWidth < 1024;
            const bodyData = Alpine.$data(document.body);

            // Switch tab first so target elements in main content are rendered
            if (step.tab && bodyData) {
                bodyData.currentTab = step.tab;
                window.location.hash = step.tab;
            }

            // On mobile, open sidebar drawer only when highlighting sidebar menus; close it for main content steps
            if (isMobile && bodyData) {
                bodyData.mobileSidebarOpen = !!step.needsSidebar;
            }

            setTimeout(() => {
                const el = document.querySelector(step.selector);
                if (!el) {
                    // Fallback gracefully if an optional block isn't present
                    this.positionFallback();
                    return;
                }

                el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                this.activeEl = el;

                if (step.clickAdvances) {
                    this.clickHandler = () => {
                        if (!this.tourActive) return;
                        setTimeout(() => this.nextStep(), 220);
                    };
                    el.addEventListener('click', this.clickHandler, { once: true });
                }

                setTimeout(() => this.positionSpotlight(), 160);
            }, isMobile ? 300 : 140);
        },

        positionFallback() {
            this.rect = { top: -100, left: -100, width: 0, height: 0 };
            this.cardStyle = 'top: 50%; left: 50%; transform: translate(-50%, -50%);';
        },

        positionSpotlight() {
            if (!this.tourActive || !this.activeEl) return;
            const r = this.activeEl.getBoundingClientRect();
            const pad = 6;
            const vw = window.innerWidth;
            const vh = window.innerHeight;

            // Clamp spotlight height so tall cards stay cleanly visible within viewport
            const top = Math.max(8, r.top - pad);
            const left = Math.max(8, r.left - pad);
            const width = Math.min(r.width + pad * 2, vw - left - 8);
            const height = Math.min(r.height + pad * 2, vh - top - 8);

            this.rect = { top, left, width, height };

            const cardW = Math.min(390, vw - 24);
            const cardH = 320;
            const step = this.currentStep();

            if (vw < 1024) {
                // On mobile: dock card at bottom (or top if spotlight is near bottom)
                if (top > vh * 0.52) {
                    this.cardStyle = 'top: 14px; left: 50%; transform: translateX(-50%);';
                } else {
                    this.cardStyle = 'bottom: 14px; left: 50%; transform: translateX(-50%);';
                }
                return;
            }

            // Desktop smart positioning: right of sidebar, or below/above/side for content targets
            if (step.needsSidebar) {
                let cLeft = left + width + 22;
                let cTop = Math.min(Math.max(16, top - 16), vh - cardH - 16);
                this.cardStyle = `top:${cTop}px; left:${cLeft}px;`;
            } else {
                const spaceBelow = vh - (top + height);
                const spaceAbove = top;
                const spaceRight = vw - (left + width);

                if (spaceBelow >= cardH + 24) {
                    const cLeft = Math.min(Math.max(16, left), vw - cardW - 16);
                    this.cardStyle = `top:${top + height + 16}px; left:${cLeft}px;`;
                } else if (spaceAbove >= cardH + 24) {
                    const cLeft = Math.min(Math.max(16, left), vw - cardW - 16);
                    this.cardStyle = `top:${Math.max(16, top - cardH - 16)}px; left:${cLeft}px;`;
                } else if (spaceRight >= cardW + 24) {
                    const cTop = Math.min(Math.max(16, top), vh - cardH - 16);
                    this.cardStyle = `top:${cTop}px; left:${left + width + 18}px;`;
                } else {
                    // Anchor neatly at bottom-right so user can still read highlighted block
                    this.cardStyle = `bottom: 20px; right: 20px;`;
                }
            }
        },

        handleOverlayClick(e) {
            const inSpotlight = e.clientX >= this.rect.left
                && e.clientX <= this.rect.left + this.rect.width
                && e.clientY >= this.rect.top
                && e.clientY <= this.rect.top + this.rect.height;

            if (inSpotlight && this.activeEl) {
                if (this.currentStep().clickAdvances) {
                    this.activeEl.click();
                } else {
                    this.nextStep();
                }
            } else {
                this.nudgeTarget();
            }
        },

        nudgeTarget() {
            if (!this.activeEl) return;
            this.activeEl.animate(
                [{ transform: 'scale(1)' }, { transform: 'scale(1.02)' }, { transform: 'scale(1)' }],
                { duration: 280 }
            );
        },

        nextStep() {
            if (this.stepIndex < this.steps.length - 1) {
                this.stepIndex++;
                this.applyStep();
            } else {
                this.finishTour(true);
            }
        },

        prevStep() {
            if (this.stepIndex > 0) {
                this.stepIndex--;
                this.applyStep();
            }
        },

        clearTargetHighlight() {
            if (this.activeEl) {
                if (this.clickHandler) {
                    this.activeEl.removeEventListener('click', this.clickHandler);
                }
                this.activeEl = null;
                this.clickHandler = null;
            }
        },

        finishTour(markDone = true) {
            this.clearTargetHighlight();
            this.tourActive = false;
            this.showWelcomePrompt = false;

            if (this.resizeHandler) {
                window.removeEventListener('resize', this.resizeHandler);
                window.removeEventListener('scroll', this.resizeHandler, true);
                this.resizeHandler = null;
            }

            if (Alpine.$data(document.body)) {
                Alpine.$data(document.body).mobileSidebarOpen = false;
            }

            if (markDone) {
                localStorage.setItem(STORAGE_KEY, 'completed');
            }
        }
    };
}
</script>
