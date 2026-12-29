<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BusinessPartnerApplication;
use App\Models\BusinessPartnerProject;
use App\Models\BusinessPartnerResource;
use App\Models\ProductContent;
use App\Models\TrainingClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BusinessPartnerPortalController extends Controller
{
    public function index(): View|RedirectResponse
    {
        BusinessPartnerApplication::ensureTableExists();
        BusinessPartnerResource::ensureTableExists();
        BusinessPartnerProject::ensureTableExists();

        $user = Auth::user();
        $application = $this->findUserApplication($user->id, $user->email);

        if (! $application) {
            return redirect()
                ->route('business-partner.index')
                ->with('info', 'Anda belum terdaftar sebagai Business Partner. Silakan ajukan pendaftaran terlebih dahulu.');
        }

        if (! $application->isApprovedAndActive()) {
            return redirect()
                ->route('business-partner.status', ['code' => $application->registration_code]);
        }

        $allResources = BusinessPartnerResource::where('is_active', true)
            ->where(function ($q) use ($application) {
                $q->where('for_category', 'all')
                    ->orWhere('for_category', $application->category);
            })
            ->orderBy('display_order')
            ->orderByDesc('created_at')
            ->get();

        $catalogItems = $allResources->where('type', BusinessPartnerResource::TYPE_CATALOG)->values();
        $brochureItems = $allResources->where('type', BusinessPartnerResource::TYPE_BROCHURE)->values();
        $promoItems = $allResources->where('type', BusinessPartnerResource::TYPE_PROMO_CONTENT)->values();
        $knowledgeItems = $allResources->where('type', BusinessPartnerResource::TYPE_PRODUCT_KNOWLEDGE)->values();
        $trainingItems = $allResources->where('type', BusinessPartnerResource::TYPE_TRAINING_WEBINAR)->values();

        // Integrated Visi Academy classes & webinars from shared database
        $academyPrograms = collect();
        try {
            if (Schema::hasTable('training_classes')) {
                $academyPrograms = TrainingClass::where('is_active', true)
                    ->orderByDesc('created_at')
                    ->limit(12)
                    ->get();
            }
        } catch (\Throwable $e) {
            $academyPrograms = collect();
        }

        // Integrated active VYM product catalog reference from shared database
        $companyProducts = collect();
        try {
            if (Schema::hasTable('product_contents')) {
                $companyProducts = ProductContent::with('category')
                    ->orderBy('name')
                    ->limit(24)
                    ->get();
            }
        } catch (\Throwable $e) {
            $companyProducts = collect();
        }

        $projects = BusinessPartnerProject::where('partner_application_id', $application->id)
            ->orderByDesc('created_at')
            ->get();

        $totalCredit = $projects->where('status', 'won')->sum(fn ($p) => $p->total_credit);
        $paidCredit = $projects->where('withdraw_status', 'paid')->sum(fn ($p) => $p->total_credit);
        $availableCredit = max(0, $totalCredit - $paidCredit);

        $statementPoints = BusinessPartnerApplication::digitalStatementPoints();

        return view('pages.business-partner.portal', compact(
            'application',
            'catalogItems',
            'brochureItems',
            'promoItems',
            'knowledgeItems',
            'trainingItems',
            'academyPrograms',
            'companyProducts',
            'projects',
            'totalCredit',
            'availableCredit',
            'statementPoints'
        ));
    }

    public function downloadResource(int $id): BinaryFileResponse
    {
        BusinessPartnerApplication::ensureTableExists();
        BusinessPartnerResource::ensureTableExists();

        $user = Auth::user();
        $resource = BusinessPartnerResource::where('is_active', true)->findOrFail($id);

        $isManager = $user->isAdmin() || $user->isAcademyAdmin() || $user->isDirector();
        if (! $isManager) {
            $application = $this->findUserApplication($user->id, $user->email);
            if (! $application || ! $application->isApprovedAndActive()) {
                abort(403, 'Akses khusus Business Partner aktif.');
            }
            if ($resource->for_category !== 'all' && $resource->for_category !== $application->category) {
                abort(403, 'Materi ini tidak tersedia untuk kategori keanggotaan Anda.');
            }
        }

        $fullPath = $resource->resolveLocalFilePath();
        if (! $fullPath) {
            abort(404, 'File materi tidak ditemukan.');
        }

        return response()->file($fullPath);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        if (! Hash::check($validated['current_password'], $user->password)) {
            return redirect()->route('partner.portal', ['tab' => 'card'])
                ->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        $user->update(['password' => Hash::make($validated['password'])]);

        return redirect()->route('partner.portal', ['tab' => 'card'])
            ->with('success', 'Password akun berhasil diperbarui.');
    }

    public function storeProject(Request $request): RedirectResponse
    {
        BusinessPartnerApplication::ensureTableExists();
        BusinessPartnerProject::ensureTableExists();

        $user = Auth::user();
        $application = $this->findUserApplication($user->id, $user->email);

        if (! $application || ! $application->isApprovedAndActive()) {
            abort(403, 'Akses khusus Business Partner aktif.');
        }

        $validated = $request->validate([
            'institution_name' => 'required|string|max:200',
            'product_needed' => 'required|string|max:200',
            'pic_name' => 'nullable|string|max:150',
            'pic_contact' => 'nullable|string|max:80',
            'estimated_value' => 'nullable|integer|min:0',
            'contribution_type' => 'required|in:information_lead,active_sales_collaboration',
            'notes' => 'nullable|string|max:1500',
        ]);

        // Anti double-funnel check: warn if active pipeline exists for the same institution & product
        $duplicate = BusinessPartnerProject::whereIn('status', ['submitted', 'verified', 'in_progress'])
            ->whereRaw('LOWER(institution_name) = ?', [strtolower(trim($validated['institution_name']))])
            ->whereRaw('LOWER(product_needed) = ?', [strtolower(trim($validated['product_needed']))])
            ->exists();

        BusinessPartnerProject::create([
            'partner_application_id' => $application->id,
            'user_id' => $user->id,
            'project_code' => BusinessPartnerProject::generateProjectCode(),
            'institution_name' => trim($validated['institution_name']),
            'product_needed' => trim($validated['product_needed']),
            'pic_name' => trim((string) ($validated['pic_name'] ?? '')),
            'pic_contact' => trim((string) ($validated['pic_contact'] ?? '')),
            'estimated_value' => (int) ($validated['estimated_value'] ?? 0),
            'contribution_type' => $validated['contribution_type'],
            'notes' => trim((string) ($validated['notes'] ?? '')),
            'status' => 'submitted',
            'admin_notes' => $duplicate ? '[AUTO-FLAG] Terdeteksi potensi double funnel untuk instansi & produk yang sama. Perlu validasi GM/Sales.' : null,
        ]);

        $msg = $duplicate
            ? 'Proyek didaftarkan, namun sistem mendeteksi potensi double funnel untuk instansi & produk yang sama. Tim Sales/GM akan memvalidasi.'
            : 'Registrasi proyek berhasil dikirim! Tim Sales & BD VYM akan segera memvalidasi peluang Anda.';

        return redirect()->route('partner.portal', ['tab' => 'projects'])->with('success', $msg);
    }

    public function requestNegotiation(Request $request, int $id): RedirectResponse
    {
        BusinessPartnerApplication::ensureTableExists();
        BusinessPartnerProject::ensureTableExists();

        $user = Auth::user();
        $application = $this->findUserApplication($user->id, $user->email);
        if (! $application || ! $application->isApprovedAndActive()) {
            abort(403, 'Akses khusus Business Partner aktif.');
        }

        $project = BusinessPartnerProject::where('id', $id)
            ->where('partner_application_id', $application->id)
            ->firstOrFail();

        $validated = $request->validate([
            'negotiation_notes' => 'required|string|max:1000',
        ]);

        $project->update([
            'negotiation_requested' => true,
            'negotiation_notes' => trim($validated['negotiation_notes']),
            'negotiation_status' => 'pending',
        ]);

        return redirect()->route('partner.portal', ['tab' => 'projects'])
            ->with('success', "Pengajuan negosiasi harga untuk {$project->project_code} telah dikirim ke tim Accounting/Sales.");
    }

    public function requestWithdraw(int $id): RedirectResponse
    {
        BusinessPartnerApplication::ensureTableExists();
        BusinessPartnerProject::ensureTableExists();

        $user = Auth::user();
        $application = $this->findUserApplication($user->id, $user->email);
        if (! $application || ! $application->isApprovedAndActive()) {
            abort(403, 'Akses khusus Business Partner aktif.');
        }

        $project = BusinessPartnerProject::where('id', $id)
            ->where('partner_application_id', $application->id)
            ->firstOrFail();

        if ($project->status !== 'won' || $project->total_credit <= 0) {
            return back()->withErrors(['withdraw' => 'Withdraw hanya dapat diajukan untuk proyek Closing yang sudah memiliki saldo komisi.']);
        }

        if ($project->withdraw_status === 'none') {
            $project->update(['withdraw_status' => 'requested']);
        }

        return redirect()->route('partner.portal', ['tab' => 'projects'])
            ->with('success', "Pengajuan withdraw untuk {$project->project_code} dikirim ke tim Accounting.");
    }

    private function findUserApplication(int $userId, string $email): ?BusinessPartnerApplication
    {
        $user = Auth::user();
        if ($user && $user->id === $userId) {
            return BusinessPartnerApplication::findForUser($user);
        }

        return BusinessPartnerApplication::where('user_id', $userId)
            ->orWhereRaw('LOWER(email) = ?', [strtolower(trim($email))])
            ->orderByRaw("CASE WHEN status = 'approved' THEN 0 ELSE 1 END")
            ->latest()
            ->first();
    }
}
