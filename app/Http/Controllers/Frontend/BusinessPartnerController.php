<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BusinessPartnerApplication;
use App\Models\User;
use App\Notifications\BusinessPartnerNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BusinessPartnerController extends Controller
{
    public function index(): View
    {
        BusinessPartnerApplication::ensureTableExists();
        $statementPoints = BusinessPartnerApplication::digitalStatementPoints();
        $bankInfo = BusinessPartnerApplication::bankTransferInfo();

        return view('pages.business-partner.index', compact('statementPoints', 'bankInfo'));
    }

    public function registerForm(Request $request): View
    {
        BusinessPartnerApplication::ensureTableExists();
        $defaultCategory = in_array($request->query('category'), ['reseller', 'sales_partner'], true)
            ? $request->query('category')
            : 'reseller';
        $statementPoints = BusinessPartnerApplication::digitalStatementPoints();
        $bankInfo = BusinessPartnerApplication::bankTransferInfo();
        $user = Auth::user();

        return view('pages.business-partner.register', compact('defaultCategory', 'statementPoints', 'bankInfo', 'user'));
    }

    public function registerSubmit(Request $request): RedirectResponse
    {
        BusinessPartnerApplication::ensureTableExists();

        $isCompany = $request->input('entity_type') === BusinessPartnerApplication::ENTITY_BADAN_USAHA;

        $validated = $request->validate([
            'category' => 'required|in:reseller,sales_partner',
            'entity_type' => 'required|in:individu,badan_usaha',
            'full_name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|max:40',
            'job_status' => 'required|string|max:150',
            'company_name' => ($isCompany ? 'required' : 'nullable') . '|string|max:150',
            'address' => 'required|string|max:1000',
            'npwp_number' => 'required|string|max:60',
            'bank_name' => 'required|string|max:100',
            'bank_account_number' => 'required|string|max:60',
            'bank_account_name' => 'required|string|max:150',

            'ktp_file' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'npwp_file' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'company_profile_file' => ($isCompany ? 'required' : 'nullable') . '|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'akta_file' => ($isCompany ? 'required' : 'nullable') . '|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'nib_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'portfolio_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'supporting_doc_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'payment_proof_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',

            'conflict_of_interest_declared' => 'accepted',
            'conflict_of_interest_notes' => 'nullable|string|max:1000',
            'agreed_statement' => 'accepted',
            'digital_signature' => 'required|string|max:150',
        ], [
            'conflict_of_interest_declared.accepted' => 'Anda wajib mengisi deklarasi Conflict of Interest & Kode Etik.',
            'agreed_statement.accepted' => 'Anda wajib menyetujui 14 poin Digital Statement Pernyataan Kemitraan.',
            'ktp_file.required' => 'Dokumen KTP Pemilik / PIC wajib diunggah.',
            'npwp_file.required' => 'Dokumen NPWP wajib diunggah.',
            'company_profile_file.required' => 'Company Profile wajib diunggah untuk pendaftar Badan Usaha.',
            'akta_file.required' => 'Dokumen Akta Perusahaan wajib diunggah untuk pendaftar Badan Usaha.',
        ]);

        $email = strtolower(trim($validated['email']));

        // Prevent duplicate applications before writing uploaded files to disk
        $existing = BusinessPartnerApplication::where('email', $email)
            ->whereIn('status', [
                BusinessPartnerApplication::STATUS_PENDING,
                BusinessPartnerApplication::STATUS_PAYMENT_REVIEW,
                BusinessPartnerApplication::STATUS_APPROVED,
            ])
            ->latest()
            ->first();

        if ($existing) {
            return redirect()
                ->route('business-partner.status', ['code' => $existing->registration_code])
                ->with('success', "Email {$email} sudah terdaftar dengan kode {$existing->registration_code} ({$existing->status_label}). Pantau status atau unggah bukti bayar di halaman ini.");
        }

        // Store sensitive applicant documents on private local disk (never exposed publicly)
        $docDir = 'business-partners/docs/' . date('Y/m');
        $storePrivate = fn (string $field) => $request->hasFile($field)
            ? $request->file($field)->store($docDir, 'local')
            : null;

        $paymentProofPath = $storePrivate('payment_proof_file');
        $hasPayment = ! empty($paymentProofPath);

        $application = BusinessPartnerApplication::create([
            'registration_code' => BusinessPartnerApplication::generateRegistrationCode(),
            'user_id' => Auth::id(),
            'category' => $validated['category'],
            'entity_type' => $validated['entity_type'],
            'full_name' => trim($validated['full_name']),
            'email' => $email,
            'phone' => trim($validated['phone']),
            'job_status' => trim($validated['job_status']),
            'company_name' => trim((string) ($validated['company_name'] ?? '')),
            'address' => trim($validated['address']),
            'npwp_number' => trim($validated['npwp_number']),
            'bank_name' => trim($validated['bank_name']),
            'bank_account_number' => trim($validated['bank_account_number']),
            'bank_account_name' => trim($validated['bank_account_name']),
            'ktp_path' => $storePrivate('ktp_file'),
            'npwp_path' => $storePrivate('npwp_file'),
            'company_profile_path' => $storePrivate('company_profile_file'),
            'akta_path' => $storePrivate('akta_file'),
            'nib_path' => $storePrivate('nib_file'),
            'portfolio_path' => $storePrivate('portfolio_file'),
            'supporting_doc_path' => $storePrivate('supporting_doc_file'),
            'conflict_of_interest_declared' => true,
            'conflict_of_interest_notes' => trim((string) ($validated['conflict_of_interest_notes'] ?? '')) ?: null,
            'agreed_statement' => true,
            'digital_signature' => trim($validated['digital_signature']),
            'agreed_at' => now(),
            'membership_fee' => BusinessPartnerApplication::MEMBERSHIP_FEE,
            'payment_proof_path' => $paymentProofPath,
            'payment_status' => $hasPayment ? 'uploaded' : 'unpaid',
            'payment_uploaded_at' => $hasPayment ? now() : null,
            'status' => $hasPayment
                ? BusinessPartnerApplication::STATUS_PAYMENT_REVIEW
                : BusinessPartnerApplication::STATUS_PENDING,
        ]);

        $this->notifyManagers($application, 'registered');

        $bankInfo = BusinessPartnerApplication::bankTransferInfo();
        $statusUrl = route('business-partner.status', ['code' => $application->registration_code]);
        $adminShowUrl = route('dashboard.business-partners.show', $application->id);
        $applicantEmail = $application->email;
        $applicantName = $application->full_name;
        $regCode = $application->registration_code;
        $catLabel = $application->category_label;
        $entityLabel = $application->entity_type_label;
        $statusLabel = $application->status_label;
        $paymentLabel = $application->payment_status_label;
        $phone = $application->phone;

        // Send best-effort emails after HTTP response is flushed so slow SMTP never triggers 503 on shared hosting
        dispatch(function () use (
            $applicantEmail,
            $applicantName,
            $regCode,
            $catLabel,
            $entityLabel,
            $statusLabel,
            $paymentLabel,
            $phone,
            $bankInfo,
            $statusUrl,
            $adminShowUrl
        ) {
            try {
                $body = "Halo {$applicantName},\n\n"
                    . "Terima kasih telah mendaftar VISILAB ACADEMY – Business Partner Membership PT Visi Yosindo Medikal.\n"
                    . "Kode Registrasi Anda: {$regCode}\n"
                    . "Kategori: {$catLabel} ({$entityLabel})\n"
                    . "Status: {$statusLabel}\n"
                    . "Pembayaran: {$bankInfo['fee_formatted']} ke {$bankInfo['bank']} No. Rek {$bankInfo['account_number']} a.n. {$bankInfo['account_name']}\n\n"
                    . "Cek status verifikasi & upload bukti pembayaran di:\n{$statusUrl}\n\n"
                    . "Salam,\nPT Visi Yosindo Medikal";

                Mail::raw($body, function ($message) use ($applicantEmail, $applicantName, $regCode) {
                    $message->to($applicantEmail, $applicantName)
                        ->subject("Konfirmasi Pendaftaran Business Partner ({$regCode}) - PT Visi Yosindo Medikal");
                });
            } catch (\Throwable $e) {
                Log::info('Business partner confirmation email skipped: ' . $e->getMessage());
            }

            try {
                $adminEmail = config('mail.admin_email', 'admin@visiyosindo.com');
                $adminBody = "Pendaftaran Business Partner baru masuk:\n"
                    . "Kode: {$regCode}\n"
                    . "Nama: {$applicantName}\n"
                    . "Email: {$applicantEmail} | WA: {$phone}\n"
                    . "Kategori: {$catLabel} ({$entityLabel})\n"
                    . "Pembayaran: {$paymentLabel}\n\n"
                    . "Periksa & verifikasi di Admin Dashboard:\n{$adminShowUrl}";

                Mail::raw($adminBody, function ($message) use ($adminEmail, $regCode, $applicantName) {
                    $message->to($adminEmail)
                        ->subject("Pendaftar Business Partner Baru ({$regCode}) - {$applicantName}");
                });
            } catch (\Throwable $e) {
                Log::info('Business partner admin email skipped: ' . $e->getMessage());
            }
        })->afterResponse();

        return redirect()
            ->route('business-partner.status', ['code' => $application->registration_code])
            ->with('success', "Pendaftaran berhasil dikirim! Simpan Kode Registrasi Anda: {$application->registration_code}");
    }

    public function status(Request $request): View
    {
        BusinessPartnerApplication::ensureTableExists();

        $code = strtoupper(trim((string) $request->query('code', '')));
        $application = null;
        $notFound = false;

        if ($code !== '') {
            $application = BusinessPartnerApplication::where('registration_code', $code)->first();
            $notFound = $application === null;
        } elseif (Auth::check()) {
            $email = strtolower((string) Auth::user()->email);
            $application = BusinessPartnerApplication::where('user_id', Auth::id())
                ->orWhere('email', $email)
                ->latest()
                ->first();
        }

        $bankInfo = BusinessPartnerApplication::bankTransferInfo();

        return view('pages.business-partner.status', compact('application', 'code', 'notFound', 'bankInfo'));
    }

    public function uploadPaymentProof(Request $request): RedirectResponse
    {
        BusinessPartnerApplication::ensureTableExists();

        $validated = $request->validate([
            'registration_code' => 'required|string|max:40',
            'email' => 'required|email|max:150',
            'payment_proof_file' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ]);

        $application = BusinessPartnerApplication::where('registration_code', strtoupper(trim($validated['registration_code'])))
            ->where('email', strtolower(trim($validated['email'])))
            ->first();

        if (! $application) {
            return back()->withErrors(['email' => 'Kode registrasi dan email tidak cocok.'])->withInput();
        }

        if ($application->status === BusinessPartnerApplication::STATUS_APPROVED || $application->payment_status === 'verified') {
            return redirect()
                ->route('business-partner.status', ['code' => $application->registration_code])
                ->with('success', 'Pembayaran untuk pendaftaran ini sudah terverifikasi.');
        }

        if (in_array($application->status, [
            BusinessPartnerApplication::STATUS_REJECTED,
            BusinessPartnerApplication::STATUS_SUSPENDED,
        ], true)) {
            return back()->withErrors([
                'payment_proof_file' => 'Pendaftaran berstatus Ditolak/Ditangguhkan tidak dapat mengunggah bukti pembayaran. Silakan hubungi Admin VISILAB.',
            ])->withInput();
        }

        $oldPath = $application->payment_proof_path;
        $path = $request->file('payment_proof_file')->store('business-partners/docs/' . date('Y/m'), 'local');

        $application->update([
            'payment_proof_path' => $path,
            'payment_status' => 'uploaded',
            'payment_uploaded_at' => now(),
            'status' => BusinessPartnerApplication::STATUS_PAYMENT_REVIEW,
        ]);

        if ($oldPath && $oldPath !== $path && Storage::disk('local')->exists($oldPath)) {
            Storage::disk('local')->delete($oldPath);
        }

        $this->notifyManagers($application, 'payment_uploaded');

        $applicantEmail = $application->email;
        $applicantName = $application->full_name;
        $regCode = $application->registration_code;
        $statusUrl = route('business-partner.status', ['code' => $regCode]);

        dispatch(function () use ($applicantEmail, $applicantName, $regCode, $statusUrl) {
            try {
                $body = "Halo {$applicantName},\n\n"
                    . "Bukti pembayaran untuk pendaftaran Business Partner ({$regCode}) telah kami terima.\n"
                    . "Tim Admin PT Visi Yosindo Medikal akan segera memverifikasi pembayaran dan kelengkapan dokumen Anda.\n\n"
                    . "Pantau status verifikasi di:\n{$statusUrl}\n\n"
                    . "Salam,\nPT Visi Yosindo Medikal";

                Mail::raw($body, function ($message) use ($applicantEmail, $applicantName, $regCode) {
                    $message->to($applicantEmail, $applicantName)
                        ->subject("Bukti Pembayaran Diterima ({$regCode}) - PT Visi Yosindo Medikal");
                });
            } catch (\Throwable $e) {
                Log::info('Business partner payment receipt email skipped: ' . $e->getMessage());
            }
        })->afterResponse();

        return redirect()
            ->route('business-partner.status', ['code' => $application->registration_code])
            ->with('success', 'Bukti pembayaran berhasil diunggah! Tim Admin PT Visi Yosindo Medikal akan segera memverifikasi.');
    }

    private function notifyManagers(BusinessPartnerApplication $application, string $event): void
    {
        try {
            // Query managers directly in SQL (avoids loading all student rows & N+1 role queries on shared hosting)
            $managerRoles = [User::ROLE_ADMIN, User::ROLE_ACADEMY_ADMIN, User::ROLE_DIRECTOR, 'academy-admin'];
            $recipients = User::query()
                ->where('is_active', true)
                ->where(function ($q) use ($managerRoles) {
                    $q->whereIn('role', $managerRoles)
                        ->orWhereHas('roles', fn ($rq) => $rq->whereIn('slug', $managerRoles));
                })
                ->get();

            if ($recipients->isNotEmpty()) {
                Notification::send($recipients, new BusinessPartnerNotification($application, $event));
            }
        } catch (\Throwable $e) {
            Log::warning('Business partner in-app notification skipped: ' . $e->getMessage());
        }
    }
}
