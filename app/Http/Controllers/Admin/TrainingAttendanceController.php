<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TrainingAttendance;
use App\Models\TrainingAttendanceSession;
use App\Models\TrainingClass;
use App\Models\TrainingEnrollment;
use App\Models\User;
use App\Support\AcademySchemaEnsurer;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TrainingAttendanceController extends Controller
{
    private function authorizeManager(): void
    {
        $user = Auth::user();
        if (!$user || (!$user->isAdmin() && !$user->isAcademyAdmin() && !$user->isDirector())) {
            abort(403, 'Akses terbatas untuk Administrator Visi Academy.');
        }

        AcademySchemaEnsurer::ensure();
    }

    /**
     * Display per-event attendance management page.
     */
    public function index(Request $request): View
    {
        $this->authorizeManager();

        $classes = TrainingClass::withCount([
            'attendanceSessions',
            'enrollments as active_participants_count' => function ($q) {
                $q->whereIn('status', [TrainingEnrollment::STATUS_ACTIVE, TrainingEnrollment::STATUS_COMPLETED]);
            },
        ])->latest()->get();

        $selectedClass = null;
        if ($classId = $request->integer('class_id')) {
            $selectedClass = $classes->firstWhere('id', $classId);
        }
        if (!$selectedClass && $classes->isNotEmpty()) {
            $selectedClass = $classes->first();
        }

        $matrix = $selectedClass
            ? $this->buildEventMatrix($selectedClass)
            : ['sessions' => collect(), 'rows' => collect(), 'stats' => ['participants' => 0, 'sessions' => 0, 'records' => 0]];

        return view('dashboard.management.trainings.attendances', [
            'classes' => $classes,
            'selectedClass' => $selectedClass,
            'sessions' => $matrix['sessions'],
            'rows' => $matrix['rows'],
            'stats' => $matrix['stats'],
        ]);
    }

    /**
     * Add one date or a date range of attendance sessions to an event.
     */
    public function storeSessions(Request $request, int $classId): RedirectResponse
    {
        $this->authorizeManager();

        $trainingClass = TrainingClass::findOrFail($classId);

        $validated = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'label' => ['nullable', 'string', 'max:120'],
        ], [
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
        ]);

        $start = Carbon::parse($validated['start_date'])->startOfDay();
        $end = !empty($validated['end_date'])
            ? Carbon::parse($validated['end_date'])->startOfDay()
            : $start->copy();

        if ($start->diffInDays($end) > 60) {
            return redirect()->route('dashboard.trainings.attendances.index', ['class_id' => $trainingClass->id])->with('toast', [
                'type' => 'warning',
                'message' => 'Maksimal 60 hari sekaligus untuk satu kali penambahan tanggal.',
            ]);
        }

        $created = 0;
        $label = !empty($validated['label']) ? trim($validated['label']) : null;
        $cursor = $start->copy();

        while ($cursor->lte($end)) {
            $session = TrainingAttendanceSession::firstOrCreate(
                [
                    'training_class_id' => $trainingClass->id,
                    'session_date' => $cursor->toDateString(),
                ],
                [
                    'label' => $start->equalTo($end) ? $label : null,
                ]
            );
            if ($session->wasRecentlyCreated) {
                $created++;
            }
            $cursor->addDay();
        }

        return redirect()->route('dashboard.trainings.attendances.index', ['class_id' => $trainingClass->id])->with('toast', [
            'type' => $created > 0 ? 'success' : 'info',
            'message' => $created > 0
                ? "{$created} tanggal absensi berhasil ditambahkan untuk event ini."
                : 'Semua tanggal yang dipilih sudah terdaftar sebelumnya.',
        ]);
    }

    /**
     * Update an existing attendance session's date or label.
     */
    public function updateSession(Request $request, int $classId, int $sessionId): RedirectResponse
    {
        $this->authorizeManager();

        $session = TrainingAttendanceSession::where('id', $sessionId)
            ->where('training_class_id', $classId)
            ->firstOrFail();

        $validated = $request->validate([
            'session_date' => [
                'required',
                'date',
                Rule::unique('training_attendance_sessions', 'session_date')
                    ->where('training_class_id', $classId)
                    ->ignore($session->id),
            ],
            'label' => ['nullable', 'string', 'max:120'],
        ], [
            'session_date.required' => 'Tanggal sesi wajib diisi.',
            'session_date.unique' => 'Tanggal sesi tersebut sudah ada pada event ini.',
        ]);

        $session->update([
            'session_date' => Carbon::parse($validated['session_date'])->toDateString(),
            'label' => !empty($validated['label']) ? trim($validated['label']) : null,
        ]);

        return redirect()->route('dashboard.trainings.attendances.index', ['class_id' => $classId])->with('toast', [
            'type' => 'success',
            'message' => 'Tanggal sesi absensi berhasil diperbarui.',
        ]);
    }

    /**
     * Delete an attendance session date (and its attendance records).
     */
    public function destroySession(int $classId, int $sessionId): RedirectResponse
    {
        $this->authorizeManager();

        $session = TrainingAttendanceSession::where('id', $sessionId)
            ->where('training_class_id', $classId)
            ->firstOrFail();

        $dateLabel = $session->session_date->format('d/m/Y');
        $session->delete();

        return redirect()->route('dashboard.trainings.attendances.index', ['class_id' => $classId])->with('toast', [
            'type' => 'success',
            'message' => "Tanggal absensi {$dateLabel} berhasil dihapus.",
        ]);
    }

    /**
     * Edit participant name and institution across an event's attendance records.
     */
    public function updateParticipant(Request $request, int $classId): RedirectResponse
    {
        $this->authorizeManager();

        $trainingClass = TrainingClass::findOrFail($classId);

        $validated = $request->validate([
            'participant_key' => ['required', 'string', 'max:191'],
            'participant_name' => ['required', 'string', 'max:255'],
            'participant_institution' => ['nullable', 'string', 'max:255'],
            'user_id' => ['nullable', 'integer'],
        ], [
            'participant_name.required' => 'Nama peserta wajib diisi.',
        ]);

        $oldKey = $validated['participant_key'];
        $newName = trim($validated['participant_name']);
        $newInstitution = !empty($validated['participant_institution']) ? trim($validated['participant_institution']) : null;
        $userId = !empty($validated['user_id']) ? (int) $validated['user_id'] : null;

        DB::transaction(function () use ($trainingClass, $oldKey, $newName, $newInstitution, $userId) {
            if ($userId) {
                User::where('id', $userId)->update([
                    'name' => $newName,
                    'institution' => $newInstitution,
                ]);

                TrainingAttendance::where('training_class_id', $trainingClass->id)
                    ->where('participant_key', $oldKey)
                    ->update([
                        'participant_name' => $newName,
                        'participant_institution' => $newInstitution,
                    ]);

                return;
            }

            $newKey = TrainingAttendance::keyForManual($newName, $newInstitution);
            $records = TrainingAttendance::where('training_class_id', $trainingClass->id)
                ->where('participant_key', $oldKey)
                ->get();

            foreach ($records as $record) {
                if ($newKey !== $oldKey) {
                    $conflict = TrainingAttendance::where('training_attendance_session_id', $record->training_attendance_session_id)
                        ->where('participant_key', $newKey)
                        ->exists();

                    if ($conflict) {
                        $record->delete();
                        continue;
                    }
                }

                $record->update([
                    'participant_key' => $newKey,
                    'participant_name' => $newName,
                    'participant_institution' => $newInstitution,
                ]);
            }
        });

        return redirect()->route('dashboard.trainings.attendances.index', ['class_id' => $trainingClass->id])->with('toast', [
            'type' => 'success',
            'message' => "Data peserta \"{$newName}\" berhasil diperbarui.",
        ]);
    }

    /**
     * Delete all attendance records for a participant in this event.
     */
    public function destroyParticipant(Request $request, int $classId): RedirectResponse
    {
        $this->authorizeManager();

        $trainingClass = TrainingClass::findOrFail($classId);

        $validated = $request->validate([
            'participant_key' => ['required', 'string', 'max:191'],
            'participant_name' => ['nullable', 'string', 'max:255'],
        ]);

        $deleted = TrainingAttendance::where('training_class_id', $trainingClass->id)
            ->where('participant_key', $validated['participant_key'])
            ->delete();

        $name = trim((string) ($validated['participant_name'] ?? 'Peserta'));
        $isRegistered = str_starts_with($validated['participant_key'], 'u:');

        return redirect()->route('dashboard.trainings.attendances.index', ['class_id' => $trainingClass->id])->with('toast', [
            'type' => $deleted > 0 ? 'success' : 'info',
            'message' => $deleted > 0
                ? ($isRegistered
                    ? "Semua data kehadiran {$name} pada event ini ({$deleted} hari) berhasil dihapus."
                    : "Peserta arsip {$name} beserta {$deleted} data kehadirannya berhasil dihapus.")
                : "Tidak ada data kehadiran yang perlu dihapus untuk {$name}.",
        ]);
    }

    /**
     * Toggle a participant's attendance on a specific session date (admin correction).
     */
    public function toggleAttendance(Request $request, int $classId): RedirectResponse
    {
        $this->authorizeManager();

        $trainingClass = TrainingClass::findOrFail($classId);

        $validated = $request->validate([
            'session_id' => ['required', 'integer'],
            'participant_key' => ['required', 'string', 'max:191'],
            'participant_name' => ['required', 'string', 'max:255'],
            'participant_institution' => ['nullable', 'string', 'max:255'],
            'user_id' => ['nullable', 'integer'],
            'enrollment_id' => ['nullable', 'integer'],
        ]);

        $session = TrainingAttendanceSession::where('id', $validated['session_id'])
            ->where('training_class_id', $trainingClass->id)
            ->firstOrFail();

        $existing = TrainingAttendance::where('training_attendance_session_id', $session->id)
            ->where('participant_key', $validated['participant_key'])
            ->first();

        if ($existing) {
            $existing->delete();
            $message = "Kehadiran {$validated['participant_name']} pada {$session->session_date->format('d/m/Y')} dibatalkan.";
            $type = 'info';
        } else {
            TrainingAttendance::create([
                'training_attendance_session_id' => $session->id,
                'training_class_id' => $trainingClass->id,
                'user_id' => $validated['user_id'] ?? null,
                'training_enrollment_id' => $validated['enrollment_id'] ?? null,
                'participant_key' => $validated['participant_key'],
                'participant_name' => trim($validated['participant_name']),
                'participant_institution' => !empty($validated['participant_institution']) ? trim($validated['participant_institution']) : null,
                'status' => TrainingAttendance::STATUS_HADIR,
                'checked_in_at' => now(),
                'source' => TrainingAttendance::SOURCE_ADMIN,
                'recorded_by' => Auth::id(),
            ]);
            $message = "Kehadiran {$validated['participant_name']} pada {$session->session_date->format('d/m/Y')} ditandai Hadir.";
            $type = 'success';
        }

        return redirect()->route('dashboard.trainings.attendances.index', ['class_id' => $trainingClass->id])->with('toast', [
            'type' => $type,
            'message' => $message,
        ]);
    }

    /**
     * Download ready-to-fill CSV template for importing paper attendance sheets.
     */
    public function downloadTemplate(int $classId): StreamedResponse
    {
        $this->authorizeManager();

        $trainingClass = TrainingClass::findOrFail($classId);
        $sessions = $trainingClass->attendanceSessions()->get();

        $dateHeaders = $sessions->isNotEmpty()
            ? $sessions->map(fn ($s) => $s->session_date->format('d/m/Y'))->all()
            : [now()->format('d/m/Y'), now()->addDay()->format('d/m/Y'), now()->addDays(2)->format('d/m/Y')];

        $enrollments = TrainingEnrollment::with('user')
            ->where('training_class_id', $trainingClass->id)
            ->whereIn('status', [TrainingEnrollment::STATUS_ACTIVE, TrainingEnrollment::STATUS_COMPLETED])
            ->get()
            ->sortBy(fn ($e) => mb_strtolower($e->user->name ?? ''));

        $filename = 'template-absensi-' . Str::slug($trainingClass->title . '-' . $trainingClass->batch_name) . '.csv';

        return response()->streamDownload(function () use ($dateHeaders, $enrollments) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, array_merge(['Nama', 'Instansi'], $dateHeaders));

            if ($enrollments->isNotEmpty()) {
                foreach ($enrollments as $enr) {
                    $row = [
                        $this->escapeCsvCell($enr->user->name ?? ''),
                        $this->escapeCsvCell($enr->user->institution ?? ''),
                    ];
                    foreach ($dateHeaders as $ignored) {
                        $row[] = 'H';
                    }
                    fputcsv($handle, $row);
                }
            } else {
                $sample1 = array_merge(['Atikah Zahara', 'RS Annisa Payakumbuh'], array_fill(0, count($dateHeaders), 'H'));
                $sample2 = array_merge(['Azza Azahra Ronald', 'Institut Teknologi Bandung'], array_fill(0, count($dateHeaders), 'H'));
                fputcsv($handle, $sample1);
                fputcsv($handle, $sample2);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Import attendance matrix from CSV (Excel Save As CSV).
     * Supports comma or semicolon delimiters, dd/mm/yyyy or yyyy-mm-dd date headers.
     */
    public function importCsv(Request $request, int $classId): RedirectResponse
    {
        $this->authorizeManager();

        $trainingClass = TrainingClass::findOrFail($classId);

        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ], [
            'csv_file.required' => 'Silakan pilih file CSV absensi terlebih dahulu.',
            'csv_file.mimes' => 'File harus berformat CSV (dari Excel pilih Save As -> CSV UTF-8).',
            'csv_file.max' => 'Ukuran file CSV maksimal 5 MB.',
        ]);

        $path = $request->file('csv_file')->getRealPath();
        $rawLines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if (!$rawLines || count($rawLines) < 2) {
            return redirect()->route('dashboard.trainings.attendances.index', ['class_id' => $trainingClass->id])->with('toast', [
                'type' => 'error',
                'message' => 'File CSV kosong atau hanya berisi header tanpa baris peserta.',
            ]);
        }

        // Strip UTF-8 BOM if present and detect delimiter (, or ;)
        $headerLine = preg_replace('/^\xEF\xBB\xBF/', '', $rawLines[0]);
        $delimiter = substr_count($headerLine, ';') > substr_count($headerLine, ',') ? ';' : ',';
        $headers = array_map(fn ($h) => trim((string) $h), str_getcsv($headerLine, $delimiter));

        $nameCol = null;
        $instCol = null;
        $dateCols = []; // colIndex => Y-m-d

        foreach ($headers as $idx => $header) {
            $lower = mb_strtolower($header);
            if ($nameCol === null && in_array($lower, ['nama', 'nama peserta', 'name', 'peserta'], true)) {
                $nameCol = $idx;
                continue;
            }
            if ($instCol === null && in_array($lower, ['instansi', 'asal instansi', 'institution', 'rumah sakit', 'rs'], true)) {
                $instCol = $idx;
                continue;
            }
            if ($lower === 'no' || $lower === 'no.' || $lower === 'nomor') {
                continue;
            }
            if ($parsedDate = $this->parseDateHeader($header)) {
                $dateCols[$idx] = $parsedDate;
            }
        }

        if ($nameCol === null || empty($dateCols)) {
            return redirect()->route('dashboard.trainings.attendances.index', ['class_id' => $trainingClass->id])->with('toast', [
                'type' => 'error',
                'message' => 'Format kolom CSV tidak dikenali. Pastikan ada kolom "Nama" dan minimal satu kolom tanggal (contoh: 16/10/2025 atau 2025-10-16).',
            ]);
        }

        // Map enrolled users by normalized lowercase name to auto-link accounts
        $enrolledByName = TrainingEnrollment::with('user')
            ->where('training_class_id', $trainingClass->id)
            ->whereIn('status', [TrainingEnrollment::STATUS_ACTIVE, TrainingEnrollment::STATUS_COMPLETED])
            ->get()
            ->filter(fn ($e) => $e->user !== null)
            ->keyBy(fn ($e) => mb_strtolower(preg_replace('/\s+/', ' ', trim($e->user->name))));

        $importedParticipants = 0;
        $importedRecords = 0;
        $adminId = Auth::id();

        DB::transaction(function () use (
            $rawLines,
            $delimiter,
            $nameCol,
            $instCol,
            $dateCols,
            $trainingClass,
            $enrolledByName,
            $adminId,
            &$importedParticipants,
            &$importedRecords
        ) {
            // Ensure all date sessions exist
            $sessionsByCol = [];
            foreach ($dateCols as $colIdx => $dateString) {
                $sessionsByCol[$colIdx] = TrainingAttendanceSession::firstOrCreate([
                    'training_class_id' => $trainingClass->id,
                    'session_date' => $dateString,
                ]);
            }

            for ($i = 1; $i < count($rawLines); $i++) {
                $cells = str_getcsv($rawLines[$i], $delimiter);
                $name = trim((string) ($cells[$nameCol] ?? ''));
                if ($name === '') {
                    continue;
                }

                $institution = $instCol !== null ? trim((string) ($cells[$instCol] ?? '')) : '';
                $normalizedName = mb_strtolower(preg_replace('/\s+/', ' ', $name));
                $matchedEnrollment = $enrolledByName->get($normalizedName);

                if ($matchedEnrollment) {
                    $participantKey = TrainingAttendance::keyForUser((int) $matchedEnrollment->user_id);
                    $userId = (int) $matchedEnrollment->user_id;
                    $enrollmentId = (int) $matchedEnrollment->id;
                    $finalName = $matchedEnrollment->user->name;
                    $finalInstitution = $institution !== '' ? $institution : $matchedEnrollment->user->institution;
                } else {
                    $participantKey = TrainingAttendance::keyForManual($name, $institution);
                    $userId = null;
                    $enrollmentId = null;
                    $finalName = $name;
                    $finalInstitution = $institution !== '' ? $institution : null;
                }

                $rowHadRecord = false;
                foreach ($sessionsByCol as $colIdx => $session) {
                    $val = trim((string) ($cells[$colIdx] ?? ''));
                    if (!$this->isTruthyAttendanceCell($val)) {
                        continue;
                    }

                    TrainingAttendance::updateOrCreate(
                        [
                            'training_attendance_session_id' => $session->id,
                            'participant_key' => $participantKey,
                        ],
                        [
                            'training_class_id' => $trainingClass->id,
                            'user_id' => $userId,
                            'training_enrollment_id' => $enrollmentId,
                            'participant_name' => $finalName,
                            'participant_institution' => $finalInstitution,
                            'status' => TrainingAttendance::STATUS_HADIR,
                            'checked_in_at' => Carbon::parse($session->session_date->toDateString() . ' 08:00:00'),
                            'source' => TrainingAttendance::SOURCE_IMPORT,
                            'recorded_by' => $adminId,
                        ]
                    );

                    $importedRecords++;
                    $rowHadRecord = true;
                }

                if ($rowHadRecord) {
                    $importedParticipants++;
                }
            }
        });

        return redirect()->route('dashboard.trainings.attendances.index', ['class_id' => $trainingClass->id])->with('toast', [
            'type' => $importedRecords > 0 ? 'success' : 'warning',
            'message' => $importedRecords > 0
                ? "Import selesai! {$importedParticipants} peserta ({$importedRecords} tanda hadir pada " . count($dateCols) . " tanggal) berhasil disimpan."
                : 'Tidak ada sel kehadiran bertanda Hadir (H/1/v/✓) yang ditemukan di file CSV.',
        ]);
    }

    /**
     * Export event attendance matrix as UTF-8 BOM CSV for Excel.
     */
    public function exportCsv(int $classId): StreamedResponse
    {
        $this->authorizeManager();

        $trainingClass = TrainingClass::findOrFail($classId);
        $matrix = $this->buildEventMatrix($trainingClass);
        $sessions = $matrix['sessions'];
        $rows = $matrix['rows'];

        $filename = 'absensi-' . Str::slug($trainingClass->title . '-' . $trainingClass->batch_name) . '-' . now()->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($sessions, $rows) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            $headers = ['No', 'Nama', 'Instansi'];
            foreach ($sessions as $session) {
                $headers[] = $session->session_date->format('d/m/Y');
            }
            $headers[] = 'Total Hadir';
            fputcsv($handle, $headers);

            foreach ($rows as $index => $row) {
                $line = [
                    $index + 1,
                    $this->escapeCsvCell($row['name']),
                    $this->escapeCsvCell($row['institution'] ?? ''),
                ];
                foreach ($sessions as $session) {
                    $rec = $row['records'][$session->id] ?? null;
                    $line[] = $rec ? 'Hadir' : '-';
                }
                $line[] = $row['present_count'] . '/' . $sessions->count();
                fputcsv($handle, $line);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Official printable attendance sheet styled like the VISILAB paper form.
     */
    public function printView(int $classId): View
    {
        $this->authorizeManager();

        $trainingClass = TrainingClass::findOrFail($classId);
        $matrix = $this->buildEventMatrix($trainingClass);

        return view('dashboard.management.trainings.attendances-print', [
            'trainingClass' => $trainingClass,
            'sessions' => $matrix['sessions'],
            'rows' => $matrix['rows'],
        ]);
    }

    /**
     * Combine enrolled active/completed participants and imported archive participants into one sorted matrix.
     */
    private function buildEventMatrix(TrainingClass $trainingClass): array
    {
        $sessions = $trainingClass->attendanceSessions()->get();

        $enrollments = TrainingEnrollment::with('user')
            ->where('training_class_id', $trainingClass->id)
            ->whereIn('status', [TrainingEnrollment::STATUS_ACTIVE, TrainingEnrollment::STATUS_COMPLETED])
            ->get();

        $attendances = TrainingAttendance::where('training_class_id', $trainingClass->id)->get();

        $participants = [];

        foreach ($enrollments as $enr) {
            if (!$enr->user) {
                continue;
            }
            $key = TrainingAttendance::keyForUser((int) $enr->user_id);
            $participants[$key] = [
                'participant_key' => $key,
                'user_id' => (int) $enr->user_id,
                'enrollment_id' => (int) $enr->id,
                'name' => $enr->user->name,
                'institution' => $enr->user->institution,
                'is_registered' => true,
                'records' => [],
                'present_count' => 0,
            ];
        }

        foreach ($attendances as $att) {
            $key = $att->participant_key;
            if (!isset($participants[$key])) {
                $participants[$key] = [
                    'participant_key' => $key,
                    'user_id' => $att->user_id,
                    'enrollment_id' => $att->training_enrollment_id,
                    'name' => $att->participant_name,
                    'institution' => $att->participant_institution,
                    'is_registered' => $att->user_id !== null,
                    'records' => [],
                    'present_count' => 0,
                ];
            } elseif (empty($participants[$key]['institution']) && !empty($att->participant_institution)) {
                $participants[$key]['institution'] = $att->participant_institution;
            }

            $participants[$key]['records'][$att->training_attendance_session_id] = $att;
        }

        $rows = collect($participants)
            ->map(function (array $item) use ($sessions) {
                $item['present_count'] = count($item['records']);
                $item['total_sessions'] = $sessions->count();
                return $item;
            })
            ->sortBy(fn (array $item) => mb_strtolower($item['name']))
            ->values();

        return [
            'sessions' => $sessions,
            'rows' => $rows,
            'stats' => [
                'participants' => $rows->count(),
                'sessions' => $sessions->count(),
                'records' => $attendances->count(),
            ],
        ];
    }

    private function parseDateHeader(string $header): ?string
    {
        $clean = trim($header);
        if ($clean === '') {
            return null;
        }

        // Extract date token if header has extra text like "Hari 1 (16/10/2025)"
        if (preg_match('/(\d{4}-\d{1,2}-\d{1,2})/', $clean, $m)) {
            $candidate = $m[1];
            try {
                return Carbon::createFromFormat('Y-n-j', $candidate)->toDateString();
            } catch (\Throwable) {
                return null;
            }
        }

        if (preg_match('/(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{2,4})/', $clean, $m)) {
            $day = (int) $m[1];
            $month = (int) $m[2];
            $year = (int) $m[3];
            if ($year < 100) {
                $year += 2000;
            }
            if (checkdate($month, $day, $year)) {
                return sprintf('%04d-%02d-%02d', $year, $month, $day);
            }
        }

        return null;
    }

    private function isTruthyAttendanceCell(string $value): bool
    {
        $normalized = mb_strtolower(trim($value));
        if ($normalized === '' || in_array($normalized, ['0', '-', 'a', 'alpa', 'alpha', 'tidak', 'no', 'n', 'false', 'absen', 'kosong'], true)) {
            return false;
        }

        return in_array($normalized, ['h', 'hadir', '1', 'v', '✓', '✔', 'x', 'ya', 'yes', 'y', 'true', 'ok', 'present'], true);
    }

    private function escapeCsvCell(mixed $value): string
    {
        $str = (string) ($value ?? '');
        if ($str !== '' && preg_match('/^[=+\-@\t\r]/', $str) === 1) {
            return "'" . $str;
        }

        return $str;
    }
}
