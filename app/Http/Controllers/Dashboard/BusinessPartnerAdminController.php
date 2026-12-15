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
    public function index(Request $request): View
    {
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
        BusinessPartnerApplication::ensureTableExists();
        $application = BusinessPartnerApplication::with(['user', 'reviewer'])->findOrFail($id);

        return view('dashboard.business-partners.show', compact('application'));
    }

    public function viewDocument(int $id, string $docType): BinaryFileResponse
    {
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
        BusinessPartnerApplication::ensureTableExists();
        $application = BusinessPartnerApplication::findOrFail($id);

        $validated = $request->validate([
            'payment_status' => 'required|in:verified,rejected',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $application->update([
            'payment_status' => $validated['payment_status'],
            'payment_verified_at' => $validated['payment_status'] === 'verified' ? now() : null,
            'admin_notes' => trim((string) ($validated['admin_notes'] ?? $application->admin_notes)),
            'reviewed_by' => Auth::id(),
        ]);

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    public function approve(Request $request, int $id): RedirectResponse
    {
        BusinessPartnerApplication::ensureTableExists();
        $application = BusinessPartnerApplication::findOrFail($id);

        $partnerId = $application->partner_id ?: BusinessPartnerApplication::generatePartnerId($application->category);
        $tempPassword = null;

        // Link existing user by email or create new member account
        $user = User::where('email', $application->email)->first();
        if (! $user) {
            $tempPassword = 'VYM-' . strtoupper(Str::random(6)) . rand(10, 99);
            $user = User::create([
                'name' => $application->full_name,
                'email' => $application->email,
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

        $application->update([
            'partner_id' => $partnerId,
            'user_id' => $user->id,
            'status' => BusinessPartnerApplication::STATUS_APPROVED,
            'payment_status' => 'verified',
            'payment_verified_at' => $application->payment_verified_at ?: now(),
            'approved_at' => now(),
            'expires_at' => now()->addYear(),
            'admin_notes' => trim((string) ($request->input('admin_notes') ?: $application->admin_notes)),
            'reviewed_by' => Auth::id(),
        ]);

        // Best-effort approval email
        try {
            $loginInfo = $tempPassword
                ? "Email Login: {$user->email}\nPassword Sementara: {$tempPassword}\n(Silakan segera ganti password setelah login)"
                : "Email Login: {$user->email}\n(Gunakan password akun Anda yang sudah terdaftar)";

            $body = "Selamat {$application->full_name}!\n\n"
                . "Pendaftaran VISILAB ACADEMY – Business Partner Membership ({$application->category_label}) Anda telah DISETUJUI.\n"
                . "Partner ID: {$partnerId}\n"
                . "Berlaku Hingga: " . $application->expires_at->format('d M Y') . "\n\n"
                . "Akses Portal Business Partner & Digital Card Anda di:\n" . route('login') . "\n\n"
                . $loginInfo . "\n\nSalam,\nPT Visi Yosindo Medikal";

            Mail::raw($body, function ($message) use ($application, $partnerId) {
                $message->to($application->email, $application->full_name)
                    ->subject("Keanggotaan Business Partner Disetujui ({$partnerId}) - PT Visi Yosindo Medikal");
            });
        } catch (\Throwable $e) {
            Log::info('Business partner approval email skipped: ' . $e->getMessage());
        }

        $msg = "Pendaftaran disetujui! Partner ID {$partnerId} diterbitkan (berlaku 1 tahun).";
        if ($tempPassword) {
            $msg .= " Akun baru dibuat — Email: {$user->email} | Password Sementara: {$tempPassword}";
        }

        return back()->with('success', $msg);
    }

    public function reject(Request $request, int $id): RedirectResponse
    {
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

        return back()->with('success', 'Status pendaftaran berhasil diperbarui.');
    }

    public function resources(): View
    {
        BusinessPartnerResource::ensureTableExists();
        $resources = BusinessPartnerResource::orderBy('type')->orderBy('display_order')->orderByDesc('created_at')->get();
        $types = BusinessPartnerResource::TYPES;

        return view('dashboard.business-partners.resources', compact('resources', 'types'));
    }

    public function storeResource(Request $request): RedirectResponse
    {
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

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('business-partners/resources', 'public');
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

    public function destroyResource(int $id): RedirectResponse
    {
        BusinessPartnerResource::ensureTableExists();
        $resource = BusinessPartnerResource::findOrFail($id);

        if ($resource->file_path && Storage::disk('public')->exists($resource->file_path)) {
            Storage::disk('public')->delete($resource->file_path);
        }

        $resource->delete();

        return back()->with('success', 'Materi berhasil dihapus.');
    }

    public function projects(): View
    {
        BusinessPartnerProject::ensureTableExists();
        BusinessPartnerApplication::ensureTableExists();

        $projects = BusinessPartnerProject::with('application')
            ->orderByDesc('created_at')
            ->paginate(25);

        return view('dashboard.business-partners.projects', compact('projects'));
    }

    public function updateProject(Request $request, int $id): RedirectResponse
    {
        BusinessPartnerProject::ensureTableExists();
        $project = BusinessPartnerProject::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:submitted,verified,duplicate_rejected,in_progress,won,lost',
            'negotiation_status' => 'required|in:none,pending,approved,rejected',
            'commission_rate' => 'nullable|numeric|min:0|max:20',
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
