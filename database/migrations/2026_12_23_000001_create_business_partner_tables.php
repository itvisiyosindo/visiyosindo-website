<?php

use App\Models\BusinessPartnerApplication;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('business_partner_applications')) {
            Schema::create('business_partner_applications', function (Blueprint $table) {
                $table->id();
                $table->string('registration_code', 40)->unique();
                $table->string('partner_id', 40)->nullable()->unique();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('category', 30)->default(BusinessPartnerApplication::CATEGORY_RESELLER);
                $table->string('entity_type', 30)->default(BusinessPartnerApplication::ENTITY_INDIVIDU);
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
                $table->unsignedInteger('membership_fee')->default(BusinessPartnerApplication::MEMBERSHIP_FEE);
                $table->string('payment_proof_path')->nullable();
                $table->string('payment_status', 30)->default('unpaid');
                $table->timestamp('payment_uploaded_at')->nullable();
                $table->timestamp('payment_verified_at')->nullable();
                $table->string('status', 30)->default(BusinessPartnerApplication::STATUS_PENDING)->index();
                $table->text('admin_notes')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->unsignedBigInteger('reviewed_by')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('business_partner_applications', function (Blueprint $table) {
                if (! Schema::hasColumn('business_partner_applications', 'conflict_of_interest_declared')) {
                    $table->boolean('conflict_of_interest_declared')->default(false)->after('supporting_doc_path');
                }
                if (! Schema::hasColumn('business_partner_applications', 'conflict_of_interest_notes')) {
                    $table->text('conflict_of_interest_notes')->nullable()->after('conflict_of_interest_declared');
                }
            });
        }

        if (! Schema::hasTable('business_partner_projects')) {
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

        if (! Schema::hasTable('business_partner_resources')) {
            Schema::create('business_partner_resources', function (Blueprint $table) {
                $table->id();
                $table->string('type', 40)->index();
                $table->string('title');
                $table->string('category_label', 100)->nullable();
                $table->text('description')->nullable();
                $table->string('partner_price', 100)->nullable();
                $table->string('retail_price', 100)->nullable();
                $table->string('file_path')->nullable();
                $table->string('external_url', 500)->nullable();
                $table->string('event_date', 100)->nullable();
                $table->string('for_category', 30)->default('all');
                $table->boolean('is_active')->default(true);
                $table->integer('display_order')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('business_partner_projects');
        Schema::dropIfExists('business_partner_resources');
        Schema::dropIfExists('business_partner_applications');
    }
};
