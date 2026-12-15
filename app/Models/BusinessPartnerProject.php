<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class BusinessPartnerProject extends Model
{
    protected $table = 'business_partner_projects';

    protected $fillable = [
        'partner_application_id',
        'user_id',
        'project_code',
        'institution_name',
        'product_needed',
        'pic_name',
        'pic_contact',
        'estimated_value',
        'contribution_type',
        'notes',
        'status',
        'negotiation_requested',
        'negotiation_notes',
        'negotiation_status',
        'commission_rate',
        'commission_amount',
        'timely_payment_bonus',
        'withdraw_status',
        'admin_notes',
    ];

    protected $casts = [
        'negotiation_requested' => 'boolean',
        'estimated_value' => 'integer',
        'commission_amount' => 'integer',
        'timely_payment_bonus' => 'integer',
        'commission_rate' => 'float',
    ];

    public static function ensureTableExists(): void
    {
        if (Schema::hasTable('business_partner_projects')) {
            return;
        }

        Schema::create('business_partner_projects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('partner_application_id')->index();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('project_code', 40)->unique();
            $table->string('institution_name');
            $table->string('product_needed');
            $table->string('pic_name')->nullable();
            $table->string('pic_contact', 80)->nullable();
            $table->unsignedBigInteger('estimated_value')->default(0);
            $table->string('contribution_type', 40)->default('information_lead');
            $table->text('notes')->nullable();
            $table->string('status', 30)->default('submitted')->index();
            $table->boolean('negotiation_requested')->default(false);
            $table->text('negotiation_notes')->nullable();
            $table->string('negotiation_status', 30)->default('none');
            $table->decimal('commission_rate', 5, 2)->default(0);
            $table->unsignedBigInteger('commission_amount')->default(0);
            $table->unsignedBigInteger('timely_payment_bonus')->default(0);
            $table->string('withdraw_status', 30)->default('none');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(BusinessPartnerApplication::class, 'partner_application_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function generateProjectCode(): string
    {
        $prefix = 'PRJ-' . date('Ym') . '-';
        do {
            $code = $prefix . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        } while (static::where('project_code', $code)->exists());

        return $code;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'verified' => 'Tervalidasi (Pipeline Aktif)',
            'duplicate_rejected' => 'Ditolak (Double Funnel)',
            'in_progress' => 'Proses Penawaran / Negosiasi',
            'won' => 'Closing / Transaksi Berhasil',
            'lost' => 'Batal / Tidak Berlanjut',
            default => 'Menunggu Validasi',
        };
    }

    public function getContributionLabelAttribute(): string
    {
        return $this->contribution_type === 'active_sales_collaboration'
            ? 'Active Sales Collaboration (Maks. 15%)'
            : 'Information Lead (0,5%)';
    }

    public function getTotalCreditAttribute(): int
    {
        return (int) $this->commission_amount + (int) $this->timely_payment_bonus;
    }
}
