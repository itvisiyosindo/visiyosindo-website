<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\BusinessPartnerApplication;
use App\Models\BusinessPartnerProject;
use App\Models\BusinessPartnerResource;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BusinessPartnerAdminController extends Controller
{
    private function authorizeManager(): void
    {
        $user = Auth::user();
        if (! $user || (! $user->isAdmin() && ! $user->isAcademyAdmin() && ! $user->isDirector())) {
            abort(403, 'Akses terbatas untuk Administrator Business Partner.');
        }
    }

    public function index(Request $request): View
    {
        $this->authorizeManager();
        BusinessPartnerApplication::ensureTableExists();

        $query = BusinessPartnerApplication::query();

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('company_name', 'like', "%{$search}%")
                    ->orWhere('registration_code', 'like', "%{$search}%")
                    ->orWhere('partner_id', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($category = $request->query('category')) {
            $query->where('category', $category);
        }

        $applications = $query->orderByDesc('created_at')->paginate(20)->withQueryString();

        $stats = [
            'total' => BusinessPartnerApplication::count(),
            'pending' => BusinessPartnerApplication::whereIn('status', ['pending', 'payment_review'])->count(),
            'approved' => BusinessPartnerApplication::where('status', 'approved')->count(),
            'rejected' => BusinessPartnerApplication::whereIn('status', ['rejected', 'suspended'])->count(),
        ];

        return view('dashboard.business-partners.index', compact('applications', 'stats'));
    }

    public function show(int $id): View
    {
        $this->authorizeManager();
        BusinessPartnerApplication::ensureTableExists();
        $application = BusinessPartnerApplication::with(['user', 'reviewer'])->findOrFail($id);

        return view('dashboard.business-partners.show', compact('application'));
    }

    public function viewDocument(int $id, string $docType): BinaryFileResponse
    {
        $this->authorizeManager();
        BusinessPartnerApplication::ensureTableExists();
        $application = BusinessPartnerApplication::findOrFail($id);

        $map = [
            'ktp' => $application->ktp_path,
            'npwp' => $application->npwp_path,
            'company_profile' => $application->company_profile_path,
            'akta' => $application->akta_path,
            'nib' => $application->nib_path,
            'portfolio' => $application->portfolio_path,
            'supporting_doc' => $application->supporting_doc_path,
            'payment_proof' => $application->payment_proof_path,
        ];

        $path = $map[$docType] ?? null;
        if (! $path || ! Storage::disk('local')->exists($path)) {
            abort(404, 'Dokumen tidak ditemukan.');
        }

        return response()->file(Storage::disk('local')->path($path));
    }

    public function verifyPayment(Request $request, int $id): RedirectResponse
    {
        $this->authorizeManager();
        BusinessPartnerApplication::ensureTableExists();
        $application = BusinessPartnerApplication::findOrFail($id);

        $validated = $request->validate([
            'payment_status' => 'required|in:verified,rejected',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $newPaymentStatus = $validated['payment_status'];
        $notes = filled($validated['admin_notes'] ?? null)
            ? trim((string) $validated['admin_notes'])
            : $application->admin_notes;

        $nextStatus = $application->status;
        if ($application->status !== BusinessPartnerApplication::STATUS_APPROVED) {
            $nextStatus = $newPaymentStatus === 'rejected'
                ? BusinessPartnerApplication::STATUS_PENDING
                : BusinessPartnerApplication::STATUS_PAYMENT_REVIEW;
        }

        $application->update([
            'payment_status' => $newPaymentStatus,
            'payment_verified_at' => $newPaymentStatus === 'verified' ? now() : null,
            'status' => $nextStatus,
            'admin_notes' => $notes,
            'reviewed_by' => Auth::id(),
        ]);

        $applicantEmail = $application->email;
        $applicantName = $application->full_name;
        $regCode = $application->registration_code;
        $statusUrl = route('business-partner.status', ['code' => $regCode]);

        dispatch(function () use ($applicantEmail, $applicantName, $regCode, $newPaymentStatus, $notes, $statusUrl) {
            try {
                $statusMsg = $newPaymentStatus === 'verified'
                    ? 'Pembayaran biaya membership Rp100.000 Anda telah TERVERIFIKASI. Tim Admin sedang menyelesaikan tahap persetujuan dan penerbitan Partner ID.'
                    : 'Bukti pembayaran Anda belum dapat diverifikasi dan memerlukan unggah ulang.';
                $noteLine = $notes ? "\nCatatan Admin: {$notes}\n" : '';

                $body = "Halo {$applicantName},\n\n"
                    . "Pembaruan status pembayaran pendaftaran Business Partner ({$regCode}):\n"
                    . "{$statusMsg}\n{$noteLine}\n"
                    . "Cek status pendaftaran Anda di:\n{$statusUrl}\n\n"
                    . "Salam,\nPT Visi Yosindo Medikal";

                Mail::raw($body, function ($message) use ($applicantEmail, $applicantName, $regCode, $newPaymentStatus) {
                    $label = $newPaymentStatus === 'verified' ? 'Pembayaran Terverifikasi' : 'Perlu Upload Ulang Bukti Bayar';
                    $message->to($applicantEmail, $applicantName)
                        ->subject("{$label} ({$regCode}) - PT Visi Yosindo Medikal");
                });
            } catch (\Throwable $e) {
                Log::info('Business partner payment status email skipped: ' . $e->getMessage());
            }
        })->afterResponse();

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    public function approve(Request $request, int $id): RedirectResponse
    {
        $this->authorizeManager();
        BusinessPartnerApplication::ensureTableExists();
        $application = BusinessPartnerApplication::findOrFail($id);

        $partnerId = $application->partner_id ?: BusinessPartnerApplication::generatePartnerId($application->category);
        $tempPassword = null;

        // Preserve already-linked member account if they registered while logged in; otherwise match/create by email
        $user = $application->user_id ? User::find($application->user_id) : null;
        if ($user && ! $user->isStudent()) {
            $user = null;
        }
        if (! $user) {
            $user = User::whereRaw('LOWER(email) = ?', [strtolower($application->email)])->first();
        }
        if (! $user) {
            $tempPassword = 'VYM-' . strtoupper(Str::random(6)) . rand(10, 99);
            $user = User::create([
                'name' => $application->full_name,
                'email' => strtolower($application->email),
                'password' => Hash::make($tempPassword),
                'role' => User::ROLE_STUDENT,
                'is_active' => true,
                'phone' => $application->phone,
                'institution' => $application->company_name ?: $application->job_status,
                'profession' => $application->category_label,
                'address' => $application->address,
            ]);
        } elseif (! $user->is_active) {
            $user->update(['is_active' => true]);
        }

        $isAlreadyActive = $application->status === BusinessPartnerApplication::STATUS_APPROVED
            && $application->expires_at
            && $application->expires_at->isFuture();

        $approvedAt = $isAlreadyActive ? $application->approved_at : now();
        $expiresAt = $isAlreadyActive ? $application->expires_at : now()->addYear();
        $notes = filled($request->input('admin_notes'))
            ? trim((string) $request->input('admin_notes'))
            : $application->admin_notes;

        $application->update([
            'partner_id' => $partnerId,
            'user_id' => $user->id,
            'status' => BusinessPartnerApplication::STATUS_APPROVED,
            'payment_status' => 'verified',
            'payment_verified_at' => $application->payment_verified_at ?: now(),
            'approved_at' => $approvedAt,
            'expires_at' => $expiresAt,
            'admin_notes' => $notes,
            'reviewed_by' => Auth::id(),
        ]);

        // Best-effort approval email after response
        $applicantEmail = $application->email;
        $applicantName = $application->full_name;
        $catLabel = $application->category_label;
        $userEmail = $user->email;
        $expiresFormatted = $application->expires_at->format('d M Y');
        $loginUrl = route('login');

        dispatch(function () use ($applicantEmail, $applicantName, $catLabel, $partnerId, $userEmail, $tempPassword, $expiresFormatted, $loginUrl) {
            try {
                $loginInfo = $tempPassword
                    ? "Email Login: {$userEmail}\nPassword Sementara: {$tempPassword}\n(Silakan segera ganti password setelah login)"
                    : "Email Login: {$userEmail}\n(Gunakan password akun Anda yang sudah terdaftar)";

                $body = "Selamat {$applicantName}!\n\n"
                    . "Pendaftaran VISILAB ACADEMY – Business Partner Membership ({$catLabel}) Anda telah DISETUJUI.\n"
                    . "Partner ID: {$partnerId}\n"
                    . "Berlaku Hingga: {$expiresFormatted}\n\n"
                    . "Akses Portal Business Partner & Digital Card Anda di:\n{$loginUrl}\n\n"
                    . $loginInfo . "\n\nSalam,\nPT Visi Yosindo Medikal";

                Mail::raw($body, function ($message) use ($applicantEmail, $applicantName, $partnerId) {
                    $message->to($applicantEmail, $applicantName)
                        ->subject("Keanggotaan Business Partner Disetujui ({$partnerId}) - PT Visi Yosindo Medikal");
                });
            } catch (\Throwable $e) {
                Log::info('Business partner approval email skipped: ' . $e->getMessage());
            }
        })->afterResponse();

        $msg = "Pendaftaran disetujui! Partner ID {$partnerId} diterbitkan (berlaku hingga " . $application->expires_at->format('d M Y') . ').';
        if ($tempPassword) {
            $msg .= " Akun baru dibuat — Email: {$user->email} | Password Sementara: {$tempPassword}";
        }

        return back()->with('success', $msg);
    }

    public function reject(Request $request, int $id): RedirectResponse
    {
        $this->authorizeManager();
        BusinessPartnerApplication::ensureTableExists();
        $application = BusinessPartnerApplication::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:rejected,suspended',
            'admin_notes' => 'required|string|max:1000',
        ]);

        $application->update([
            'status' => $validated['status'],
            'admin_notes' => trim($validated['admin_notes']),
            'reviewed_by' => Auth::id(),
        ]);

        $applicantEmail = $application->email;
        $applicantName = $application->full_name;
        $regCode = $application->registration_code;
        $adminNotes = $application->admin_notes;
        $statusLabel = $validated['status'] === 'suspended' ? 'DITANGGUHKAN' : 'DITOLAK';
        $statusUrl = route('business-partner.status', ['code' => $regCode]);

        dispatch(function () use ($applicantEmail, $applicantName, $regCode, $adminNotes, $statusLabel, $statusUrl) {
            try {
                $body = "Halo {$applicantName},\n\n"
                    . "Status pendaftaran VISILAB ACADEMY – Business Partner Membership ({$regCode}) saat ini: {$statusLabel}.\n"
                    . "Catatan Admin: {$adminNotes}\n\n"
                    . "Untuk informasi lebih lanjut, silakan hubungi Admin VISILAB melalui halaman:\n{$statusUrl}\n\n"
                    . "Salam,\nPT Visi Yosindo Medikal";

                Mail::raw($body, function ($message) use ($applicantEmail, $applicantName, $regCode, $statusLabel) {
                    $message->to($applicantEmail, $applicantName)
                        ->subject("Status Pendaftaran Business Partner: {$statusLabel} ({$regCode})");
                });
            } catch (\Throwable $e) {
                Log::info('Business partner rejection email skipped: ' . $e->getMessage());
            }
        })->afterResponse();

        return back()->with('success', 'Status pendaftaran berhasil diperbarui.');
    }

    public function resources(): View
    {
        $this->authorizeManager();
        BusinessPartnerResource::ensureTableExists();
        $resources = BusinessPartnerResource::orderBy('type')->orderBy('display_order')->orderByDesc('created_at')->get();
        $types = BusinessPartnerResource::TYPES;

        return view('dashboard.business-partners.resources', compact('resources', 'types'));
    }

    public function storeResource(Request $request): RedirectResponse
    {
        $this->authorizeManager();
        BusinessPartnerResource::ensureTableExists();

        $validated = $request->validate([
            'type' => 'required|in:' . implode(',', array_keys(BusinessPartnerResource::TYPES)),
            'title' => 'required|string|max:200',
            'category_label' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:2000',
            'partner_price' => 'nullable|string|max:100',
            'retail_price' => 'nullable|string|max:100',
            'external_url' => 'nullable|url|max:500',
            'event_date' => 'nullable|string|max:100',
            'for_category' => 'required|in:all,reseller,sales_partner',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp,doc,docx,xls,xlsx,ppt,pptx|max:10240',
        ]);

        // Store on private local disk so confidential partner pricelists/materials are never publicly exposed
        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('business-partners/resources', 'local');
        }

        BusinessPartnerResource::create([
            'type' => $validated['type'],
            'title' => trim($validated['title']),
            'category_label' => trim((string) ($validated['category_label'] ?? '')),
            'description' => trim((string) ($validated['description'] ?? '')),
            'partner_price' => trim((string) ($validated['partner_price'] ?? '')),
            'retail_price' => trim((string) ($validated['retail_price'] ?? '')),
            'file_path' => $filePath,
            'external_url' => trim((string) ($validated['external_url'] ?? '')),
            'event_date' => trim((string) ($validated['event_date'] ?? '')),
            'for_category' => $validated['for_category'],
            'is_active' => true,
        ]);

        return back()->with('success', 'Materi / Katalog Partner berhasil ditambahkan.');
    }

    public function downloadResource(int $id): BinaryFileResponse
    {
        $this->authorizeManager();
        BusinessPartnerResource::ensureTableExists();
        $resource = BusinessPartnerResource::findOrFail($id);

        $fullPath = $resource->resolveLocalFilePath();
        if (! $fullPath) {
            abort(404, 'File materi tidak ditemukan.');
        }

        return response()->file($fullPath);
    }

    public function destroyResource(int $id): RedirectResponse
    {
        $this->authorizeManager();
        BusinessPartnerResource::ensureTableExists();
        $resource = BusinessPartnerResource::findOrFail($id);

        if ($resource->file_path) {
            foreach (['local', 'public'] as $disk) {
                if (Storage::disk($disk)->exists($resource->file_path)) {
                    Storage::disk($disk)->delete($resource->file_path);
                }
            }
        }

        $resource->delete();

        return back()->with('success', 'Materi berhasil dihapus.');
    }

    public function projects(): View
    {
        $this->authorizeManager();
        BusinessPartnerProject::ensureTableExists();
        BusinessPartnerApplication::ensureTableExists();

        $projects = BusinessPartnerProject::with('application')
            ->orderByDesc('created_at')
            ->paginate(25);

        return view('dashboard.business-partners.projects', compact('projects'));
    }

    public function updateProject(Request $request, int $id): RedirectResponse
    {
        $this->authorizeManager();
        BusinessPartnerProject::ensureTableExists();
        $project = BusinessPartnerProject::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:submitted,verified,duplicate_rejected,in_progress,won,lost',
            'negotiation_status' => 'required|in:none,pending,approved,rejected',
            'commission_rate' => 'nullable|numeric|min:0|max:15',
            'commission_amount' => 'nullable|integer|min:0',
            'timely_payment_bonus' => 'nullable|integer|min:0',
            'withdraw_status' => 'required|in:none,requested,paid',
            'admin_notes' => 'nullable|string|max:1500',
        ]);

        $project->update([
            'status' => $validated['status'],
            'negotiation_status' => $validated['negotiation_status'],
            'commission_rate' => (float) ($validated['commission_rate'] ?? 0),
            'commission_amount' => (int) ($validated['commission_amount'] ?? 0),
            'timely_payment_bonus' => (int) ($validated['timely_payment_bonus'] ?? 0),
            'withdraw_status' => $validated['withdraw_status'],
            'admin_notes' => trim((string) ($validated['admin_notes'] ?? '')),
        ]);

        return back()->with('success', "Status proyek {$project->project_code} berhasil diperbarui.");
    }
}
