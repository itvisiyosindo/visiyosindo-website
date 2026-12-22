<x-layouts.dashboard
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Visi Academy', 'url' => route('dashboard.trainings.classes')],
        ['label' => 'Absensi Peserta']
    ]"
    title="Absensi Peserta - Visi Academy"
>
    @include('dashboard.management.trainings.partials.header', [
        'title' => 'Absensi Peserta Per Event',
        'subtitle' => 'Kelola tanggal pelatihan, pantau kehadiran real-time peserta, import absen kertas via CSV, dan cetak daftar hadir resmi.',
        'active' => 'attendances',
    ])

    <div class="space-y-6" x-data="{
        editSessionOpen: false,
        editSessionAction: '',
        editSessionDate: '',
        editSessionLabel: '',
        editParticipantOpen: false,
        editParticipantKey: '',
        editParticipantUserId: '',
        editParticipantName: '',
        editParticipantInstitution: '',
        openEditSession(action, date, label) {
            this.editSessionAction = action;
            this.editSessionDate = date;
            this.editSessionLabel = label || '';
            this.editSessionOpen = true;
        },
        openEditParticipant(key, userId, name, institution) {
            this.editParticipantKey = key;
            this.editParticipantUserId = userId || '';
            this.editParticipantName = name;
            this.editParticipantInstitution = institution || '';
            this.editParticipantOpen = true;
        }
    }">
        <!-- Event Selector & Quick Stats -->
        <div class="bg-white dark:bg-slate-900 rounded-3xl p-5 sm:p-6 shadow-xs border border-slate-100 dark:border-slate-800">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
                <form action="{{ route('dashboard.trainings.attendances.index') }}" method="GET" class="flex-1 max-w-xl">
                    <label for="class_id" class="block text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">
                        Pilih Event / Batch Pelatihan
                    </label>
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <select id="class_id" name="class_id" onchange="this.form.submit()"
                            class="vb-filter-select-input flex-1 text-slate-900 dark:text-white font-semibold">
                            @forelse($classes as $cls)
                                <option value="{{ $cls->id }}" {{ $selectedClass && $selectedClass->id === $cls->id ? 'selected' : '' }}>
                                    {{ $cls->title }} — {{ $cls->batch_name }} ({{ $cls->attendance_sessions_count }} hari, {{ $cls->active_participants_count }} peserta)
                                </option>
                            @empty
                                <option value="">Belum ada event pelatihan</option>
                            @endforelse
                        </select>
                        <button type="submit" class="vb-navy-btn vb-filter-btn font-extrabold cursor-pointer">
                            Tampilkan
                        </button>
                    </div>
                </form>

                @if($selectedClass)
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="vb-stat-pill vb-stat-pill-blue">
                            <span>{{ $stats['participants'] }} Peserta</span>
                        </span>
                        <span class="vb-stat-pill vb-stat-pill-amber">
                            <span>{{ $stats['sessions'] }} Tanggal Sesi</span>
                        </span>
                        <span class="vb-stat-pill vb-stat-pill-emerald">
                            <span>{{ $stats['records'] }} Total Hadir</span>
                        </span>
                    </div>
                @endif
            </div>
        </div>

        @if($selectedClass)
            @if($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-xs text-rose-700 dark:text-rose-300 space-y-1">
                    @foreach($errors->all() as $err)
                        <p class="font-semibold">{{ $err }}</p>
                    @endforeach
                </div>
            @endif

            <!-- Action Cards: Add Dates + Import CSV -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Card 1: Add Session Dates -->
                <div class="bg-white dark:bg-slate-900 rounded-3xl p-5 sm:p-6 shadow-xs border border-slate-100 dark:border-slate-800 space-y-4">
                    <div>
                        <h2 class="text-base font-black text-slate-900 dark:text-white">Atur Tanggal Sesi Event</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                            Isi tanggal mulai dan selesai untuk membuat beberapa hari sekaligus (misal 16/10/2025 s/d 21/10/2025). Peserta otomatis bisa klik <strong>Hadir</strong> pada tanggal hari ini.
                        </p>
                    </div>

                    <form action="{{ route('dashboard.trainings.attendances.sessions.store', $selectedClass->id) }}" method="POST" class="space-y-3">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold uppercase text-slate-600 dark:text-slate-300 mb-1">Tanggal Mulai <span class="text-rose-500">*</span></label>
                                <input type="date" name="start_date" required value="{{ old('start_date', now()->toDateString()) }}"
                                    class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold uppercase text-slate-600 dark:text-slate-300 mb-1">Tanggal Selesai (Opsional)</label>
                                <input type="date" name="end_date" value="{{ old('end_date') }}"
                                    class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white">
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-end gap-3">
                            <div class="flex-1">
                                <label class="block text-[11px] font-bold uppercase text-slate-600 dark:text-slate-300 mb-1">Catatan Sesi (Opsional, untuk 1 tanggal)</label>
                                <input type="text" name="label" value="{{ old('label') }}" placeholder="Contoh: Hari 1 - Teori Dasar"
                                    class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white">
                            </div>
                            <button type="submit" class="vb-navy-btn vb-action-btn px-5 py-2.5 cursor-pointer shrink-0">
                                + Tambah Tanggal
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Card 2: Import Legacy Paper Attendance via CSV -->
                <div class="bg-white dark:bg-slate-900 rounded-3xl p-5 sm:p-6 shadow-xs border border-slate-100 dark:border-slate-800 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                        <div>
                            <h2 class="text-base font-black text-slate-900 dark:text-white">Import Absen Kertas (CSV / Excel)</h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                Upload file CSV berkolom <code class="px-1 py-0.5 rounded bg-slate-100 dark:bg-slate-800 font-mono text-[11px]">Nama, Instansi, 16/10/2025, 17/10/2025, ...</code>. Isi sel dengan <strong>H</strong> (atau 1/v/✓) untuk hadir; kosongkan jika tidak hadir.
                            </p>
                        </div>
                        <a href="{{ route('dashboard.trainings.attendances.template', $selectedClass->id) }}"
                            class="vb-btn-slate vb-action-btn shrink-0">
                            Download Template CSV
                        </a>
                    </div>

                    <form action="{{ route('dashboard.trainings.attendances.import', $selectedClass->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            <input type="file" name="csv_file" accept=".csv,.txt" required
                                class="flex-1 px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-200">
                            <button type="submit" class="vb-btn-emerald vb-action-btn px-5 py-2.5 cursor-pointer shrink-0">
                                Import CSV
                            </button>
                        </div>
                        <p class="text-[11px] text-slate-400">
                            Tips: Dari Excel, pilih <strong>File &rarr; Save As &rarr; CSV UTF-8 (.csv)</strong>. Pemisah koma (,) maupun titik koma (;) didukung otomatis, dan tanggal baru di header otomatis dibuat.
                        </p>
                    </form>
                </div>
            </div>

            <!-- Attendance Matrix Table (Per Event) -->
            <div class="bg-white dark:bg-slate-900 rounded-3xl shadow-xs border border-slate-100 dark:border-slate-800 overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-base sm:text-lg font-black text-slate-900 dark:text-white">
                            Daftar Kehadiran — {{ $selectedClass->title }} ({{ $selectedClass->batch_name }})
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                            Klik langsung pada sel tanggal untuk menandai atau membatalkan kehadiran secara manual.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('dashboard.trainings.attendances.print', $selectedClass->id) }}" target="_blank"
                            class="vb-navy-btn vb-action-btn">
                            Cetak / PDF Format Resmi
                        </a>
                        <a href="{{ route('dashboard.trainings.attendances.export', $selectedClass->id) }}"
                            class="vb-btn-slate vb-action-btn">
                            Export CSV
                        </a>
                    </div>
                </div>

                @if($sessions->isEmpty())
                    <div class="p-10 text-center space-y-2">
                        <p class="text-sm font-bold text-slate-600 dark:text-slate-300">Belum ada tanggal absensi untuk event ini.</p>
                        <p class="text-xs text-slate-400">Tambahkan rentang tanggal di panel atas atau langsung import file CSV absensi.</p>
                    </div>
                @elseif($rows->isEmpty())
                    <div class="p-10 text-center space-y-2">
                        <p class="text-sm font-bold text-slate-600 dark:text-slate-300">Belum ada peserta aktif maupun data import pada event ini.</p>
                        <p class="text-xs text-slate-400">Peserta berstatus Aktif/Lulus akan muncul otomatis di sini, atau import peserta lama melalui CSV.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="vb-table text-left">
                            <thead>
                                <tr class="bg-slate-50 dark:bg-slate-800/60 text-[11px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                    <th class="px-4 py-3.5 w-12 text-center">No</th>
                                    <th class="px-4 py-3.5 min-w-[200px]">Nama Peserta</th>
                                    <th class="px-4 py-3.5 min-w-[180px]">Instansi</th>
                                    @foreach($sessions as $session)
                                        <th class="px-3 py-3.5 text-center min-w-[105px]">
                                            <div class="flex flex-col items-center gap-1">
                                                <span class="{{ $session->isToday() ? 'text-blue-700 dark:text-blue-300 font-black' : '' }}">
                                                    {{ $session->session_date->format('d/m/Y') }}
                                                </span>
                                                @if($session->isToday())
                                                    <span class="px-1.5 py-0.5 rounded bg-blue-100 text-blue-700 text-[9px] font-black">HARI INI</span>
                                                @endif
                                                @if($session->label)
                                                    <span class="text-[10px] font-medium normal-case text-slate-400 max-w-[95px] truncate" title="{{ $session->label }}">{{ $session->label }}</span>
                                                @endif
                                                <div class="flex items-center gap-2 mt-0.5">
                                                    <button type="button"
                                                        @click="openEditSession(@js(route('dashboard.trainings.attendances.sessions.update', [$selectedClass->id, $session->id])), @js($session->session_date->format('Y-m-d')), @js($session->label ?? ''))"
                                                        class="text-[10px] font-bold text-blue-600 hover:text-blue-800 cursor-pointer" title="Edit tanggal ini">
                                                        edit
                                                    </button>
                                                    <span class="text-slate-300">|</span>
                                                    <form action="{{ route('dashboard.trainings.attendances.sessions.destroy', [$selectedClass->id, $session->id]) }}" method="POST"
                                                        onsubmit="return confirm('Hapus tanggal {{ $session->session_date->format('d/m/Y') }} beserta data kehadiran di hari tersebut?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-[10px] font-bold text-rose-500 hover:text-rose-700 cursor-pointer" title="Hapus tanggal ini">
                                                            hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </th>
                                    @endforeach
                                    <th class="px-4 py-3.5 text-center min-w-[90px]">Total</th>
                                    <th class="px-4 py-3.5 text-center min-w-[120px]">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm">
                                @foreach($rows as $idx => $row)
                                    <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/30 transition-colors">
                                        <td class="px-4 py-3 text-center text-xs font-bold text-slate-400">{{ $idx + 1 }}</td>
                                        <td class="px-4 py-3">
                                            <div class="font-bold text-slate-900 dark:text-white">{{ $row['name'] }}</div>
                                            @if(!$row['is_registered'])
                                                <span class="inline-block mt-0.5 px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-[10px] font-bold text-slate-500">Arsip Import</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-xs text-slate-600 dark:text-slate-300">
                                            {{ $row['institution'] ?: '-' }}
                                        </td>
                                        @foreach($sessions as $session)
                                            @php
                                                $rec = $row['records'][$session->id] ?? null;
                                            @endphp
                                            <td class="px-2 py-2.5 text-center">
                                                <form action="{{ route('dashboard.trainings.attendances.toggle', $selectedClass->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="session_id" value="{{ $session->id }}">
                                                    <input type="hidden" name="participant_key" value="{{ $row['participant_key'] }}">
                                                    <input type="hidden" name="participant_name" value="{{ $row['name'] }}">
                                                    <input type="hidden" name="participant_institution" value="{{ $row['institution'] ?? '' }}">
                                                    @if($row['user_id'])
                                                        <input type="hidden" name="user_id" value="{{ $row['user_id'] }}">
                                                    @endif
                                                    @if($row['enrollment_id'])
                                                        <input type="hidden" name="enrollment_id" value="{{ $row['enrollment_id'] }}">
                                                    @endif

                                                    @if($rec)
                                                        <button type="submit"
                                                            title="Hadir ({{ $rec->source === 'student' ? 'Absen Mandiri' : ($rec->source === 'import' ? 'Import CSV' : 'Admin') }}) — Klik untuk batalkan"
                                                            class="inline-flex flex-col items-center justify-center px-2.5 py-1 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 hover:bg-rose-50 hover:border-rose-200 hover:text-rose-600 transition-colors cursor-pointer min-w-[68px]">
                                                            <span class="text-xs font-black">✓ Hadir</span>
                                                            @if($rec->source === 'student' && $rec->checked_in_at)
                                                                <span class="text-[10px] font-mono opacity-80">{{ $rec->checked_in_at->format('H:i') }}</span>
                                                            @elseif($rec->source === 'import')
                                                                <span class="text-[9px] uppercase opacity-75">CSV</span>
                                                            @else
                                                                <span class="text-[9px] uppercase opacity-75">Admin</span>
                                                            @endif
                                                        </button>
                                                    @else
                                                        <button type="submit"
                                                            title="Klik untuk tandai Hadir"
                                                            class="inline-flex items-center justify-center px-3 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-400 hover:bg-emerald-50 hover:border-emerald-300 hover:text-emerald-700 text-xs font-bold transition-colors cursor-pointer min-w-[68px]">
                                                            —
                                                        </button>
                                                    @endif
                                                </form>
                                            </td>
                                        @endforeach
                                        <td class="px-4 py-3 text-center">
                                            <span class="px-2.5 py-1 rounded-full text-xs font-black {{ $row['present_count'] === $row['total_sessions'] && $row['total_sessions'] > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300' }}">
                                                {{ $row['present_count'] }}/{{ $row['total_sessions'] }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <div class="inline-flex items-center justify-center gap-1.5">
                                                <button type="button"
                                                    @click="openEditParticipant(@js($row['participant_key']), @js($row['user_id'] ?? ''), @js($row['name']), @js($row['institution'] ?? ''))"
                                                    class="px-2.5 py-1 rounded-lg bg-blue-50 dark:bg-blue-950/50 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800 hover:bg-blue-100 text-[11px] font-bold cursor-pointer">
                                                    Edit
                                                </button>
                                                <form action="{{ route('dashboard.trainings.attendances.participants.destroy', $selectedClass->id) }}" method="POST"
                                                    onsubmit="return confirm('{{ $row['is_registered'] ? 'Hapus semua catatan kehadiran ' . addslashes($row['name']) . ' pada event ini? (Pendaftaran kelas tidak dihapus)' : 'Hapus peserta arsip ' . addslashes($row['name']) . ' beserta semua data kehadirannya dari event ini?' }}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="participant_key" value="{{ $row['participant_key'] }}">
                                                    <input type="hidden" name="participant_name" value="{{ $row['name'] }}">
                                                    <button type="submit"
                                                        class="px-2.5 py-1 rounded-lg bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-300 border border-rose-200 dark:border-rose-800 hover:bg-rose-100 text-[11px] font-bold cursor-pointer">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Modal Edit Tanggal Sesi -->
            <div x-show="editSessionOpen" x-cloak
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs"
                @keydown.escape.window="editSessionOpen = false">
                <div @click.away="editSessionOpen = false"
                    class="w-full max-w-md bg-white dark:bg-slate-900 rounded-3xl p-6 shadow-2xl border border-slate-100 dark:border-slate-800 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-black text-slate-900 dark:text-white">Edit Tanggal Sesi</h3>
                        <button type="button" @click="editSessionOpen = false" class="text-slate-400 hover:text-slate-600 font-bold cursor-pointer">&times;</button>
                    </div>
                    <form :action="editSessionAction" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 dark:text-slate-300 mb-1">Tanggal Sesi <span class="text-rose-500">*</span></label>
                            <input type="date" name="session_date" x-model="editSessionDate" required
                                class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 dark:text-slate-300 mb-1">Catatan Sesi (Opsional)</label>
                            <input type="text" name="label" x-model="editSessionLabel" placeholder="Contoh: Hari 1 - Teori"
                                class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white">
                        </div>
                        <div class="flex items-center justify-end gap-2 pt-2">
                            <button type="button" @click="editSessionOpen = false" class="vb-btn-slate vb-action-btn cursor-pointer">Batal</button>
                            <button type="submit" class="vb-navy-btn vb-action-btn cursor-pointer">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal Edit Data Peserta -->
            <div x-show="editParticipantOpen" x-cloak
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs"
                @keydown.escape.window="editParticipantOpen = false">
                <div @click.away="editParticipantOpen = false"
                    class="w-full max-w-md bg-white dark:bg-slate-900 rounded-3xl p-6 shadow-2xl border border-slate-100 dark:border-slate-800 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-black text-slate-900 dark:text-white">Edit Data Peserta</h3>
                        <button type="button" @click="editParticipantOpen = false" class="text-slate-400 hover:text-slate-600 font-bold cursor-pointer">&times;</button>
                    </div>
                    <form action="{{ route('dashboard.trainings.attendances.participants.update', $selectedClass->id) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="participant_key" x-model="editParticipantKey">
                        <input type="hidden" name="user_id" x-model="editParticipantUserId">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 dark:text-slate-300 mb-1">Nama Peserta <span class="text-rose-500">*</span></label>
                            <input type="text" name="participant_name" x-model="editParticipantName" required
                                class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 dark:text-slate-300 mb-1">Instansi</label>
                            <input type="text" name="participant_institution" x-model="editParticipantInstitution" placeholder="Contoh: RSUD Indrasari Rengat"
                                class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white">
                        </div>
                        <div class="flex items-center justify-end gap-2 pt-2">
                            <button type="button" @click="editParticipantOpen = false" class="vb-btn-slate vb-action-btn cursor-pointer">Batal</button>
                            <button type="submit" class="vb-navy-btn vb-action-btn cursor-pointer">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        @else
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-10 text-center border border-slate-100 dark:border-slate-800 space-y-2">
                <p class="text-sm font-bold text-slate-700 dark:text-slate-200">Belum ada event pelatihan di Visi Academy.</p>
                <a href="{{ route('dashboard.trainings.classes') }}" class="vb-navy-btn vb-action-btn mt-2">Buat Program / Event Baru</a>
            </div>
        @endif
    </div>
</x-layouts.dashboard>
