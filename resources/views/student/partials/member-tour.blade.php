{{-- Interactive Game-Like Onboarding Tour for Visi Academy Member Portal --}}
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
        100% { transform: scale(1.08); opacity: 0; }
    }
    .vm-tour-badge-click {
        position: absolute;
        top: -14px;
        right: -8px;
        background: linear-gradient(135deg, #f0be4a, #d99b1e);
        color: #071636;
        font-size: 10px;
        font-weight: 800;
        padding: 3px 9px;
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
        width: min(360px, calc(100vw - 24px));
        transition: top 0.3s cubic-bezier(.22,1,.36,1), left 0.3s cubic-bezier(.22,1,.36,1);
    }
    .vm-tour-target-active {
        position: relative !important;
        z-index: 9999 !important;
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
                    Baru pertama kali masuk? Yuk ikuti tur singkat 1 menit — tinggal klik menu yang disorot untuk mengenal semua fitur akun member Anda.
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

                <div class="p-5 space-y-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-blue-50 text-blue-900 dark:bg-blue-950/60 dark:text-blue-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                            <span x-text="`Langkah ${stepIndex + 1} dari ${steps.length}`"></span>
                        </span>
                        <button type="button" @click="finishTour(true)"
                            class="text-[11px] font-bold text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 cursor-pointer">
                            Lewati Tur ✕
                        </button>
                    </div>

                    <div>
                        <h4 class="text-base font-extrabold text-slate-900 dark:text-white mb-1" x-text="currentStep().title"></h4>
                        <p class="text-xs sm:text-[13px] text-slate-600 dark:text-slate-300 leading-relaxed" x-text="currentStep().body"></p>
                    </div>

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
                actionHint: 'Klik menu ini',
                title: '1. Beranda & Kartu Member Digital',
                body: 'Di sini Anda bisa melihat ringkasan status keanggotaan aktif serta Kartu Member Digital resmi Visi Academy (bisa diklik untuk melihat sisi depan & belakang).',
                tip: 'Klik tombol "Beranda Member" yang disorot atau tekan Lanjut.'
            },
            {
                selector: '[data-tour="nav-benefits"]',
                tab: 'benefits',
                needsSidebar: true,
                actionHint: 'Coba klik!',
                title: '2. Benefit & Promo Member',
                body: 'Temukan seluruh keuntungan eksklusif member di sini: diskon webinar SKP, potongan pelatihan PPR, diskon Training Center, hingga program referral.',
                tip: 'Klik menu "Benefit & Promo" untuk melihat daftar benefit Anda.'
            },
            {
                selector: '[data-tour="nav-browse"]',
                tab: 'browse',
                needsSidebar: true,
                actionHint: 'Coba klik!',
                title: '3. Katalog Pelatihan & Webinar',
                body: 'Jelajahi jadwal pelatihan dan webinar terbaru Visi Academy. Klik "Daftar" pada kelas pilihan Anda, masukkan kode referral jika ada, lalu lanjut ke pembayaran.',
                tip: 'Klik menu "Pelatihan & Webinar" untuk membuka katalog program.'
            },
            {
                selector: '[data-tour="nav-classes"]',
                tab: 'classes',
                needsSidebar: true,
                actionHint: 'Coba klik!',
                title: '4. Program Diikuti (Ruang Kelas)',
                body: 'Semua pelatihan & webinar yang sudah Anda daftarkan muncul di sini. Setelah pembayaran terverifikasi, Anda bisa masuk Ruang Kelas dan mengunduh materi.',
                tip: 'Klik menu "Program Diikuti" untuk melihat kelas Anda.'
            },
            {
                selector: '[data-tour="nav-history"]',
                tab: 'history',
                needsSidebar: true,
                actionHint: 'Coba klik!',
                title: '5. E-Sertifikat & Riwayat Belajar',
                body: 'Setelah menyelesaikan pelatihan, sertifikat PDF resmi Visi Academy bisa langsung dilihat dan diunduh kapan saja melalui menu ini.',
                tip: 'Sertifikat dilengkapi kode verifikasi resmi yang bisa dicek publik.'
            },
            {
                selector: '[data-tour="nav-invoices"]',
                tab: 'invoices',
                needsSidebar: true,
                actionHint: 'Coba klik!',
                title: '6. Tagihan & Upload Bukti Transfer',
                body: 'Pantau status pembayaran pendaftaran Anda di sini. Jika masih menunggu pembayaran, klik tombol unggah bukti transfer agar segera diverifikasi admin.',
                tip: 'Nomor rekening resmi Visi Academy tercantum langsung di modal upload.'
            },
            {
                selector: '[data-tour="nav-affiliate"]',
                tab: 'affiliate',
                needsSidebar: true,
                actionHint: 'Coba klik!',
                title: '7. Rekomendasi & Kemitraan (Referral)',
                body: 'Bagikan kode atau tautan referral pribadi Anda kepada rekan. Setiap pendaftaran yang memakai kode Anda menghasilkan saldo komisi yang bisa dicairkan.',
                tip: 'Anda sudah otomatis memiliki kode referral aktif — tinggal salin & bagikan!'
            },
            {
                selector: '[data-tour="nav-profile"]',
                tab: 'profile',
                needsSidebar: true,
                actionHint: 'Coba klik!',
                title: '8. Profil & Keamanan Akun',
                body: 'Perbarui nama lengkap (yang tercetak di sertifikat & kartu member), asal instansi/rumah sakit, nomor WhatsApp, atau ubah password akun Anda di sini.',
                tip: 'Pastikan ejaan nama sudah benar sebelum mengikuti pelatihan bersertifikat.'
            },
            {
                selector: '[data-tour="nav-whatsapp"]',
                tab: 'overview',
                needsSidebar: true,
                actionHint: 'Butuh bantuan?',
                title: '9. Konsultasi Admin & Ulangi Panduan',
                body: 'Punya pertanyaan seputar pendaftaran, pembayaran, atau benefit member? Klik tombol WhatsApp ini untuk langsung terhubung dengan Admin Visi Academy.',
                tip: 'Anda bisa memutar ulang tutorial ini kapan saja lewat tombol "Panduan" di pojok kanan atas.'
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

            // Open mobile drawer when targeting sidebar items on small screens
            const isMobile = window.innerWidth < 1024;
            if (step.needsSidebar && isMobile) {
                this.$root && Alpine.$data(document.body) && (Alpine.$data(document.body).mobileSidebarOpen = true);
            }

            // Switch to the step's tab so user immediately sees what's inside
            if (step.tab && Alpine.$data(document.body)) {
                const bodyData = Alpine.$data(document.body);
                bodyData.currentTab = step.tab;
                window.location.hash = step.tab;
            }

            setTimeout(() => {
                const el = document.querySelector(step.selector);
                if (!el) return;

                el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                el.classList.add('vm-tour-target-active');
                this.activeEl = el;

                // Game-like interaction: clicking the highlighted menu advances the tour
                this.clickHandler = () => {
                    if (!this.tourActive) return;
                    if (step.selector === '[data-tour="nav-whatsapp"]') return;
                    setTimeout(() => this.nextStep(), 220);
                };
                el.addEventListener('click', this.clickHandler, { once: true });

                this.positionSpotlight();
            }, isMobile ? 280 : 120);
        },

        positionSpotlight() {
            if (!this.tourActive || !this.activeEl) return;
            const r = this.activeEl.getBoundingClientRect();
            const pad = 6;

            this.rect = {
                top: Math.max(4, r.top - pad),
                left: Math.max(4, r.left - pad),
                width: r.width + pad * 2,
                height: r.height + pad * 2
            };

            const vw = window.innerWidth;
            const vh = window.innerHeight;
            const cardW = Math.min(360, vw - 24);
            const cardH = 265;

            if (vw >= 1024) {
                // Place cleanly to the right of the sidebar item
                let left = r.right + 22;
                if (left + cardW > vw - 16) left = Math.max(16, r.left - cardW - 22);
                let top = Math.min(Math.max(16, r.top - 16), vh - cardH - 16);
                this.cardStyle = `top:${top}px; left:${left}px;`;
            } else {
                // On mobile, dock card cleanly at bottom so sidebar stays visible above
                this.cardStyle = `bottom: 14px; left: 50%; transform: translateX(-50%);`;
            }
        },

        handleOverlayClick(e) {
            const inSpotlight = e.clientX >= this.rect.left
                && e.clientX <= this.rect.left + this.rect.width
                && e.clientY >= this.rect.top
                && e.clientY <= this.rect.top + this.rect.height;

            if (inSpotlight && this.activeEl) {
                this.activeEl.click();
            } else {
                this.nudgeTarget();
            }
        },

        nudgeTarget() {
            if (!this.activeEl) return;
            this.activeEl.animate(
                [{ transform: 'scale(1)' }, { transform: 'scale(1.04)' }, { transform: 'scale(1)' }],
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
                this.activeEl.classList.remove('vm-tour-target-active');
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
