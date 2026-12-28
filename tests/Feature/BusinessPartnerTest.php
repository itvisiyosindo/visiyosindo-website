<?php

namespace Tests\Feature;

use App\Models\BusinessPartnerApplication;
use App\Models\BusinessPartnerProject;
use App\Models\BusinessPartnerResource;
use App\Models\User;
use App\Notifications\BusinessPartnerNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BusinessPartnerTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);
    }

    private function createStudent(string $email = 'partner@example.com'): User
    {
        return User::factory()->create([
            'email' => $email,
            'role' => User::ROLE_STUDENT,
            'is_active' => true,
        ]);
    }

    public function test_public_registration_payment_upload_and_admin_notifications(): void
    {
        Storage::fake('local');
        Notification::fake();
        Mail::fake();

        $admin = $this->createAdmin();

        $this->get(route('business-partner.index'))->assertOk();
        $this->get(route('business-partner.register'))->assertOk();

        $payload = [
            'category' => 'reseller',
            'entity_type' => 'badan_usaha',
            'full_name' => 'Budi Santoso',
            'email' => 'budi@mitramedika.co.id',
            'phone' => '081234567890',
            'job_status' => 'Direktur PT',
            'company_name' => 'PT Mitra Medika Nusantara',
            'address' => 'Jl. Sudirman No. 10, Pekanbaru',
            'npwp_number' => '01.234.567.8-901.000',
            'bank_name' => 'Bank Mandiri',
            'bank_account_number' => '1370001122334',
            'bank_account_name' => 'PT Mitra Medika Nusantara',
            'ktp_file' => UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf'),
            'npwp_file' => UploadedFile::fake()->create('npwp.pdf', 100, 'application/pdf'),
            'company_profile_file' => UploadedFile::fake()->create('profile.pdf', 150, 'application/pdf'),
            'akta_file' => UploadedFile::fake()->create('akta.pdf', 200, 'application/pdf'),
            'conflict_of_interest_declared' => '1',
            'conflict_of_interest_notes' => 'Tidak ada benturan kepentingan',
            'agreed_statement' => '1',
            'digital_signature' => 'Budi Santoso',
        ];

        $this->post(route('business-partner.register.submit'), $payload)->assertRedirect();

        $app = BusinessPartnerApplication::where('email', 'budi@mitramedika.co.id')->firstOrFail();
        $this->assertSame(BusinessPartnerApplication::STATUS_PENDING, $app->status);
        $this->assertTrue($app->conflict_of_interest_declared);
        $this->assertTrue(Storage::disk('local')->exists($app->ktp_path));
        $this->assertTrue(Storage::disk('local')->exists($app->akta_path));

        Notification::assertSentTo($admin, BusinessPartnerNotification::class);

        // Duplicate email registration redirects to existing status without creating a second row
        $this->post(route('business-partner.register.submit'), $payload)->assertRedirect(
            route('business-partner.status', ['code' => $app->registration_code])
        );
        $this->assertDatabaseCount('business_partner_applications', 1);

        // Status lookup & payment proof upload
        $this->get(route('business-partner.status', ['code' => $app->registration_code]))
            ->assertOk()
            ->assertSee($app->registration_code);

        $this->post(route('business-partner.payment-proof'), [
            'registration_code' => $app->registration_code,
            'email' => 'budi@mitramedika.co.id',
            'payment_proof_file' => UploadedFile::fake()->create('transfer.pdf', 80, 'application/pdf'),
        ])->assertRedirect(route('business-partner.status', ['code' => $app->registration_code]));

        $app->refresh();
        $this->assertSame('uploaded', $app->payment_status);
        $this->assertSame(BusinessPartnerApplication::STATUS_PAYMENT_REVIEW, $app->status);
    }

    public function test_non_admin_student_cannot_access_business_partner_admin_routes(): void
    {
        $student = $this->createStudent();

        $app = BusinessPartnerApplication::create([
            'registration_code' => 'VYM-REG-2026-SEC001',
            'category' => 'reseller',
            'entity_type' => 'individu',
            'full_name' => 'Rahasia Pemohon',
            'email' => 'rahasia@example.com',
            'phone' => '081111111111',
            'address' => 'Jakarta',
            'status' => BusinessPartnerApplication::STATUS_PENDING,
        ]);

        $this->actingAs($student)->get(route('dashboard.business-partners.index'))->assertForbidden();
        $this->actingAs($student)->get(route('dashboard.business-partners.show', $app->id))->assertForbidden();
        $this->actingAs($student)->get(route('dashboard.business-partners.document', [$app->id, 'ktp']))->assertForbidden();
        $this->actingAs($student)->post(route('dashboard.business-partners.approve', $app->id))->assertForbidden();
        $this->actingAs($student)->get(route('dashboard.business-partners.resources'))->assertForbidden();
        $this->actingAs($student)->get(route('dashboard.business-partners.projects'))->assertForbidden();
    }

    public function test_admin_approval_partner_portal_private_resources_and_project_funnel(): void
    {
        Storage::fake('local');
        Mail::fake();

        $admin = $this->createAdmin();

        $app = BusinessPartnerApplication::create([
            'registration_code' => 'VYM-REG-2026-APP001',
            'category' => BusinessPartnerApplication::CATEGORY_SALES_PARTNER,
            'entity_type' => BusinessPartnerApplication::ENTITY_INDIVIDU,
            'full_name' => 'Siti Aminah',
            'email' => 'siti@partner.id',
            'phone' => '081299998888',
            'job_status' => 'Konsultan Alkes',
            'address' => 'Bandung',
            'npwp_number' => '12.345.678.9-012.000',
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
            'bank_account_name' => 'Siti Aminah',
            'conflict_of_interest_declared' => true,
            'agreed_statement' => true,
            'digital_signature' => 'Siti Aminah',
            'agreed_at' => now(),
            'payment_status' => 'uploaded',
            'status' => BusinessPartnerApplication::STATUS_PAYMENT_REVIEW,
        ]);

        // Admin verifies payment and approves application
        $this->actingAs($admin)
            ->post(route('dashboard.business-partners.verify-payment', $app->id), [
                'payment_status' => 'verified',
                'admin_notes' => 'Dana masuk rekening Mandiri.',
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->post(route('dashboard.business-partners.approve', $app->id))
            ->assertRedirect();

        $app->refresh();
        $this->assertSame(BusinessPartnerApplication::STATUS_APPROVED, $app->status);
        $this->assertStringStartsWith('VYM-SP-', (string) $app->partner_id);
        $this->assertNotNull($app->user_id);
        $this->assertTrue($app->isApprovedAndActive());

        // Admin detail shows issued Digital Card
        $this->actingAs($admin)
            ->get(route('dashboard.business-partners.show', $app->id))
            ->assertOk()
            ->assertSee($app->partner_id)
            ->assertSee('Business Digital Membership Card');

        // Admin uploads a private resource for Sales Partner & another for Reseller only
        $this->actingAs($admin)
            ->post(route('dashboard.business-partners.resources.store'), [
                'type' => BusinessPartnerResource::TYPE_CATALOG,
                'title' => 'Pricelist Sales Partner 2026',
                'for_category' => 'sales_partner',
                'partner_price' => 'Rp 180.000.000',
                'file' => UploadedFile::fake()->create('pricelist-sp.pdf', 120, 'application/pdf'),
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->post(route('dashboard.business-partners.resources.store'), [
                'type' => BusinessPartnerResource::TYPE_CATALOG,
                'title' => 'Pricelist Khusus Reseller',
                'for_category' => 'reseller',
                'file' => UploadedFile::fake()->create('pricelist-rs.pdf', 120, 'application/pdf'),
            ])
            ->assertRedirect();

        $spResource = BusinessPartnerResource::where('title', 'Pricelist Sales Partner 2026')->firstOrFail();
        $rsResource = BusinessPartnerResource::where('title', 'Pricelist Khusus Reseller')->firstOrFail();

        $partnerUser = User::findOrFail($app->user_id);
        $partnerUser->update(['password' => Hash::make('OldPass123!')]);

        // Approved partner accesses portal & downloads matching private resource, blocked from reseller-only file
        $this->actingAs($partnerUser)
            ->get(route('partner.portal'))
            ->assertOk()
            ->assertSee($app->partner_id)
            ->assertSee('Pricelist Sales Partner 2026')
            ->assertDontSee('Pricelist Khusus Reseller');

        $this->actingAs($partnerUser)
            ->get(route('partner.resources.file', $spResource->id))
            ->assertOk();

        $this->actingAs($partnerUser)
            ->get(route('partner.resources.file', $rsResource->id))
            ->assertForbidden();

        // Partner updates password
        $this->actingAs($partnerUser)
            ->post(route('partner.password.update'), [
                'current_password' => 'OldPass123!',
                'password' => 'NewSecurePass123!',
                'password_confirmation' => 'NewSecurePass123!',
            ])
            ->assertRedirect(route('partner.portal', ['tab' => 'card']));
        $this->assertTrue(Hash::check('NewSecurePass123!', $partnerUser->fresh()->password));

        // Partner submits project + duplicate triggers anti double-funnel flag
        $this->actingAs($partnerUser)
            ->post(route('partner.projects.store'), [
                'institution_name' => 'RS Umum Harapan',
                'product_needed' => 'Mobile X-Ray',
                'estimated_value' => 250000000,
                'contribution_type' => 'active_sales_collaboration',
            ])
            ->assertRedirect();

        $this->actingAs($partnerUser)
            ->post(route('partner.projects.store'), [
                'institution_name' => 'RS Umum Harapan',
                'product_needed' => 'Mobile X-Ray',
                'estimated_value' => 250000000,
                'contribution_type' => 'information_lead',
            ])
            ->assertRedirect();

        $projects = BusinessPartnerProject::orderBy('id')->get();
        $this->assertCount(2, $projects);
        $this->assertStringContainsString('[AUTO-FLAG]', (string) $projects[1]->admin_notes);

        // Partner requests negotiation, admin closes project with commission, partner requests withdraw
        $project = $projects[0];
        $this->actingAs($partnerUser)
            ->post(route('partner.projects.negotiation', $project->id), [
                'negotiation_notes' => 'Mohon diskon khusus pengadaan 2 unit.',
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->put(route('dashboard.business-partners.projects.update', $project->id), [
                'status' => 'won',
                'negotiation_status' => 'approved',
                'commission_rate' => 10,
                'commission_amount' => 25000000,
                'timely_payment_bonus' => 125000,
                'withdraw_status' => 'none',
                'admin_notes' => 'Closing terverifikasi.',
            ])
            ->assertRedirect();

        $this->actingAs($partnerUser)
            ->post(route('partner.projects.withdraw', $project->id))
            ->assertRedirect();

        $this->assertSame('requested', $project->fresh()->withdraw_status);
        $this->assertSame(25125000, $project->fresh()->total_credit);
    }
}
