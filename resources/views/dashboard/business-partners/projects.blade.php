<x-layouts.dashboard
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Business Partner', 'url' => route('dashboard.business-partners.index')],
        ['label' => 'Project Funnel & Withdraw']
    ]"
    title="Project Funnel, Negosiasi & Withdraw"
>
    <x-slot:pageHeader>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white">Project Funnel, Negosiasi &amp; Credit Withdraw</h1>
                <p class="text-slate-600 dark:text-slate-400 mt-1">Validasi anti double-funnel (GM/Sales), persetujuan negosiasi harga, penetapan komisi (Information Lead 0,5% • Active Sales Collaboration maks. 15% • Timely Payment Bonus +0,5% dari komisi dasar) &amp; pencairan withdraw (Accounting)</p>
            </div>
            <a href="{{ route('dashboard.business-partners.index') }}"
                class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 text-sm font-medium">
                ← Kembali ke Pendaftar
            </a>
        </div>
    </x-slot:pageHeader>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl text-sm font-semibold" style="background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46;">{{ session('success') }}</div>
    @endif

    <div class="space-y-4">
        @forelse($projects as $prj)
            <x-dashboard.card>
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2 pb-3 mb-4 border-b border-slate-200 dark:border-slate-700">
                    <div>
                        <span class="text-xs font-bold text-blue-600">{{ $prj->project_code }}</span>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">{{ $prj->institution_name }} — {{ $prj->product_needed }}</h3>
                        <p class="text-xs text-slate-500">
                            Partner: <strong>{{ $prj->application?->full_name }}</strong> ({{ $prj->application?->partner_id }}) &bull;
                            Skema: <strong>{{ $prj->contribution_label }}</strong> &bull;
                            Estimasi: <strong>Rp {{ number_format($prj->estimated_value, 0, ',', '.') }}</strong>
                        </p>
                    </div>
                    <span class="text-xs text-slate-400">{{ $prj->created_at->format('d M Y H:i') }}</span>
                </div>

                @if($prj->pic_name || $prj->notes)
                    <div class="mb-4 text-xs text-slate-600 dark:text-slate-300 space-y-1">
                        @if($prj->pic_name)<div><strong>PIC Instansi:</strong> {{ $prj->pic_name }} ({{ $prj->pic_contact }})</div>@endif
                        @if($prj->notes)<div><strong>Catatan Partner:</strong> {{ $prj->notes }}</div>@endif
                        @if($prj->negotiation_requested)
                            <div class="p-2 rounded-lg bg-amber-50 dark:bg-amber-900/20 text-amber-800 dark:text-amber-300">
                                <strong>Pengajuan Negosiasi Harga:</strong> {{ $prj->negotiation_notes }}
                            </div>
                        @endif
                    </div>
                @endif

                <form action="{{ route('dashboard.business-partners.projects.update', $prj->id) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Status Funnel</label>
                        <select name="status" class="w-full px-2.5 py-1.5 text-xs border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                            <option value="submitted" {{ $prj->status === 'submitted' ? 'selected' : '' }}>Menunggu Validasi</option>
                            <option value="verified" {{ $prj->status === 'verified' ? 'selected' : '' }}>Tervalidasi (Pipeline)</option>
                            <option value="duplicate_rejected" {{ $prj->status === 'duplicate_rejected' ? 'selected' : '' }}>Tolak (Double Funnel)</option>
                            <option value="in_progress" {{ $prj->status === 'in_progress' ? 'selected' : '' }}>Penawaran / Negosiasi</option>
                            <option value="won" {{ $prj->status === 'won' ? 'selected' : '' }}>Closing (Won)</option>
                            <option value="lost" {{ $prj->status === 'lost' ? 'selected' : '' }}>Batal (Lost)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Negosiasi Harga</label>
                        <select name="negotiation_status" class="w-full px-2.5 py-1.5 text-xs border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                            <option value="none" {{ $prj->negotiation_status === 'none' ? 'selected' : '' }}>Tidak Ada</option>
                            <option value="pending" {{ $prj->negotiation_status === 'pending' ? 'selected' : '' }}>Menunggu Accounting</option>
                            <option value="approved" {{ $prj->negotiation_status === 'approved' ? 'selected' : '' }}>Disetujui</option>
                            <option value="rejected" {{ $prj->negotiation_status === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Komisi (%, maks 15)</label>
                        <input type="number" step="0.1" min="0" max="15" name="commission_rate" value="{{ $prj->commission_rate }}"
                            class="w-full px-2.5 py-1.5 text-xs border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Komisi Dasar (Rp)</label>
                        <input type="number" min="0" name="commission_amount" value="{{ $prj->commission_amount }}"
                            class="w-full px-2.5 py-1.5 text-xs border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Bonus Tepat Waktu (Rp)</label>
                        <input type="number" min="0" name="timely_payment_bonus" value="{{ $prj->timely_payment_bonus }}"
                            class="w-full px-2.5 py-1.5 text-xs border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Status Withdraw</label>
                        <select name="withdraw_status" class="w-full px-2.5 py-1.5 text-xs border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                            <option value="none" {{ $prj->withdraw_status === 'none' ? 'selected' : '' }}>Belum Diajukan</option>
                            <option value="requested" {{ $prj->withdraw_status === 'requested' ? 'selected' : '' }}>Diajukan Partner</option>
                            <option value="paid" {{ $prj->withdraw_status === 'paid' ? 'selected' : '' }}>Sudah Dibayar</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2 lg:col-span-5">
                        <input type="text" name="admin_notes" value="{{ $prj->admin_notes }}" placeholder="Catatan GM / Sales / Accounting..."
                            class="w-full px-3 py-1.5 text-xs border border-slate-300 dark:border-slate-600 rounded-lg dark:bg-slate-700 dark:text-white">
                    </div>
                    <div>
                        <button type="submit" class="w-full py-1.5 rounded-lg text-xs font-bold cursor-pointer" style="background-color: #2563eb; color: #ffffff;">
                            Update Proyek
                        </button>
                    </div>
                </form>
            </x-dashboard.card>
        @empty
            <x-dashboard.card>
                <p class="text-center text-sm text-slate-500 py-8">Belum ada proyek yang didaftarkan oleh Business Partner.</p>
            </x-dashboard.card>
        @endforelse
    </div>

    @if($projects->hasPages())
        <div class="mt-4">{{ $projects->links() }}</div>
    @endif
</x-layouts.dashboard>
