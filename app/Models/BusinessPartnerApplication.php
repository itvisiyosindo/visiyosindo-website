<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class BusinessPartnerApplication extends Model
{
    protected $table = 'business_partner_applications';

    public const CATEGORY_RESELLER = 'reseller';
    public const CATEGORY_SALES_PARTNER = 'sales_partner';

    public const ENTITY_INDIVIDU = 'individu';
    public const ENTITY_BADAN_USAHA = 'badan_usaha';

    public const STATUS_PENDING = 'pending';
    public const STATUS_PAYMENT_REVIEW = 'payment_review';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_SUSPENDED = 'suspended';

    public const MEMBERSHIP_FEE = 100000;

    protected $fillable = [
        'registration_code',
        'partner_id',
        'user_id',
        'category',
        'entity_type',
        'full_name',
        'email',
        'phone',
        'job_status',
        'company_name',
        'address',
        'npwp_number',
        'bank_name',
        'bank_account_number',
        'bank_account_name',
        'ktp_path',
        'npwp_path',
        'company_profile_path',
        'akta_path',
        'nib_path',
        'portfolio_path',
        'supporting_doc_path',
        'conflict_of_interest_declared',
        'conflict_of_interest_notes',
        'agreed_statement',
        'digital_signature',
        'agreed_at',
        'membership_fee',
        'payment_proof_path',
        'payment_status',
        'payment_uploaded_at',
        'payment_verified_at',
        'status',
        'admin_notes',
        'approved_at',
        'expires_at',
        'reviewed_by',
    ];

    protected $casts = [
        'conflict_of_interest_declared' => 'boolean',
        'agreed_statement' => 'boolean',
        'agreed_at' => 'datetime',
        'payment_uploaded_at' => 'datetime',
        'payment_verified_at' => 'datetime',
        'approved_at' => 'datetime',
        'expires_at' => 'datetime',
        'membership_fee' => 'integer',
    ];

    private static bool $tableEnsured = false;

    public static function ensureTableExists(): void
    {
        if (self::$tableEnsured) {
            return;
        }

        if (Schema::hasTable('business_partner_applications')) {
            // Backfill COI columns on deployments created before the migration existed
            try {
                if (! Schema::hasColumn('business_partner_applications', 'conflict_of_interest_declared')) {
                    Schema::table('business_partner_applications', function (Blueprint $table) {
                        $table->boolean('conflict_of_interest_declared')->default(false)->after('supporting_doc_path');
                        $table->text('conflict_of_interest_notes')->nullable()->after('conflict_of_interest_declared');
                    });
                }
            } catch (\Throwable $e) {
                // Ignore race condition if another request already added the columns
            }

            self::$tableEnsured = true;
            return;
        }

        Schema::create('business_partner_applications', function (Blueprint $table) {
            $table->id();
            $table->string('registration_code', 40)->unique();
            $table->string('partner_id', 40)->nullable()->unique();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('category', 30)->default(self::CATEGORY_RESELLER);
            $table->string('entity_type', 30)->default(self::ENTITY_INDIVIDU);
            $table->string('full_name');
            $table->string('email')->index();
            $table->string('phone', 40);
            $table->string('job_status')->nullable();
            $table->string('company_name')->nullable();
            $table->text('address');
            $table->string('npwp_number', 60)->nullable();
            $table->string('bank_name', 100)->nullable();
            $table->string('bank_account_number', 60)->nullable();
            $table->string('bank_account_name', 150)->nullable();
            $table->string('ktp_path')->nullable();
            $table->string('npwp_path')->nullable();
            $table->string('company_profile_path')->nullable();
            $table->string('akta_path')->nullable();
            $table->string('nib_path')->nullable();
            $table->string('portfolio_path')->nullable();
            $table->string('supporting_doc_path')->nullable();
            $table->boolean('conflict_of_interest_declared')->default(false);
            $table->text('conflict_of_interest_notes')->nullable();
            $table->boolean('agreed_statement')->default(false);
            $table->string('digital_signature')->nullable();
            $table->timestamp('agreed_at')->nullable();
            $table->unsignedInteger('membership_fee')->default(self::MEMBERSHIP_FEE);
            $table->string('payment_proof_path')->nullable();
            $table->string('payment_status', 30)->default('unpaid');
            $table->timestamp('payment_uploaded_at')->nullable();
            $table->timestamp('payment_verified_at')->nullable();
            $table->string('status', 30)->default(self::STATUS_PENDING)->index();
            $table->text('admin_notes')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamps();
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(BusinessPartnerProject::class, 'partner_application_id');
    }

    public function getCategoryLabelAttribute(): string
    {
        return $this->category === self::CATEGORY_SALES_PARTNER ? 'Sales Partner' : 'Reseller';
    }

    public function getEntityTypeLabelAttribute(): string
    {
        return $this->entity_type === self::ENTITY_BADAN_USAHA ? 'Badan Usaha (PT/CV)' : 'Individu';
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PAYMENT_REVIEW => 'Verifikasi Pembayaran',
            self::STATUS_APPROVED => 'Disetujui / Aktif',
            self::STATUS_REJECTED => 'Ditolak',
            self::STATUS_SUSPENDED => 'Ditangguhkan',
            default => 'Menunggu Verifikasi',
        };
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            'uploaded' => 'Menunggu Verifikasi',
            'verified' => 'Terverifikasi',
            'rejected' => 'Ditolak (Upload Ulang)',
            default => 'Belum Upload Bukti',
        };
    }

    public function isApprovedAndActive(): bool
    {
        if ($this->status !== self::STATUS_APPROVED) {
            return false;
        }
        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }

        return true;
    }

    /**
     * Single source of truth for finding a logged-in user's partner application
     * (always prefers an approved record and matches email case-insensitively).
     */
    public static function findForUser(User $user): ?self
    {
        $email = strtolower(trim((string) $user->email));

        return static::where(function ($q) use ($user, $email) {
            $q->where('user_id', $user->id)
                ->orWhereRaw('LOWER(email) = ?', [$email]);
        })
            ->orderByRaw("CASE WHEN status = 'approved' THEN 0 ELSE 1 END")
            ->latest()
            ->first();
    }

    public static function generateRegistrationCode(): string
    {
        $prefix = 'VYM-REG-' . date('Y') . '-';
        do {
            $code = $prefix . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        } while (static::where('registration_code', $code)->exists());

        return $code;
    }

    public static function generatePartnerId(string $category): string
    {
        $catCode = $category === self::CATEGORY_SALES_PARTNER ? 'SP' : 'RS';
        $prefix = 'VYM-' . $catCode . '-' . date('Y') . '-';
        $seq = static::where('partner_id', 'like', $prefix . '%')->count() + 1;

        do {
            $candidate = $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
            $seq++;
        } while (static::where('partner_id', $candidate)->exists());

        return $candidate;
    }

    /**
     * 14-point Digital Statement from official VYM Business Partner Membership policy.
     */
    public static function digitalStatementPoints(): array
    {
        return [
            'Saya telah membaca, memahami, dan menyetujui seluruh syarat dan ketentuan yang berlaku dalam program ini.',
            'Saya memahami dan menyetujui bahwa masa berlaku keanggotaan adalah 1 (satu) tahun dan dapat diperpanjang sesuai dengan syarat dan ketentuan yang ditetapkan oleh perusahaan.',
            'Saya menjamin bahwa seluruh informasi dan dokumen yang saya berikan adalah benar, akurat, dan dapat dipertanggungjawabkan.',
            'Saya memahami bahwa status keanggotaan tidak memberikan kewenangan kepada saya untuk bertindak atas nama, mewakili, maupun mengikat PT Visi Yosindo Medikal dalam bentuk apa pun.',
            'Saya bersedia melaksanakan kegiatan kemitraan sesuai dengan kategori keanggotaan yang dipilih, yaitu Reseller atau Sales Partner.',
            'Saya berkomitmen untuk senantiasa mematuhi seluruh peraturan perundang-undangan, prinsip etika bisnis, serta kebijakan kepatuhan yang berlaku di perusahaan.',
            'Saya tidak akan terlibat dalam praktik suap, gratifikasi yang dilarang, pemberian atau penerimaan komisi tidak sah, maupun tindakan lain yang bertujuan memengaruhi keputusan pengadaan atau pertimbangan profesional pelanggan.',
            'Saya bersedia menjaga kerahasiaan informasi perusahaan dan melindungi data pelanggan yang diperoleh dalam kegiatan kemitraan.',
            'Saya memahami bahwa setiap penugasan, transaksi, margin, maupun kompensasi komersial mengikuti ketentuan tertulis yang berlaku dan persetujuan PT Visi Yosindo Medikal.',
            'Saya memahami bahwa pendaftaran dan pembayaran tidak menjamin persetujuan keanggotaan maupun keberhasilan proyek.',
            'Saya menyetujui penggunaan dan pemrosesan data pribadi saya untuk keperluan administrasi keanggotaan sesuai dengan pemberitahuan privasi yang berlaku.',
            'Saya memahami bahwa PT Visi Yosindo Medikal berhak melakukan verifikasi, menolak data/informasi yang tidak memenuhi persyaratan, menangguhkan status keanggotaan, serta mengubah atau menghentikan program berdasarkan kebijakan perusahaan dan ketentuan yang berlaku.',
            'Saya bersedia menerima tindakan administratif berupa peringatan, pembatalan manfaat, penangguhan atau pencabutan status keanggotaan apabila terbukti melakukan pelanggaran terhadap ketentuan program.',
            'Saya memahami bahwa setiap perubahan mekanisme dan manfaat keanggotaan akan diinformasikan melalui saluran komunikasi resmi PT Visi Yosindo Medikal dan berlaku sesuai tanggal efektif yang ditetapkan.',
        ];
    }

    public static function bankTransferInfo(): array
    {
        $settings = AcademySetting::allSettings();
        $wa = preg_replace('/[^0-9]/', '', (string) ($settings['admin_whatsapp'] ?? '6289507240145')) ?: '6289507240145';
        $waDisplay = str_starts_with($wa, '62') && strlen($wa) >= 11
            ? '+62 ' . substr($wa, 2, 3) . '-' . substr($wa, 5, 4) . '-' . substr($wa, 9)
            : '+' . $wa;

        return [
            'bank' => $settings['bank_name'] ?? 'Bank Mandiri',
            'account_number' => $settings['bank_account_number'] ?? '137-00-1888-2929',
            'account_name' => $settings['bank_account_holder'] ?? 'PT Visi Yosindo Medikal',
            'fee_formatted' => 'Rp 100.000 / tahun',
            'whatsapp' => $wa,
            'whatsapp_display' => $waDisplay,
            'note' => 'Cantumkan Kode Registrasi Anda pada berita transfer, lalu unggah bukti transfer melalui formulir pendaftaran atau halaman Cek Status.',
        ];
    }
}
