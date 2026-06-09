<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\ParentProfile;
use App\Models\PaymentConfirmation;
use App\Models\Program;
use App\Models\Student;
use App\Models\Tenant;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BillingModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_invoice_and_record_payment(): void
    {
        $admin = $this->userWithRole('admin-bimbel');
        [$student, $program] = $this->billingData($admin->tenant_id);

        $this->actingAs($admin)
            ->post('/billing/invoices', [
                'student_id' => $student->id,
                'program_id' => $program->id,
                'number' => 'INV-TEST-001',
                'title' => 'Tagihan Program',
                'description' => 'Tagihan test.',
                'amount' => 1500000,
                'issued_date' => '2026-07-01',
                'due_date' => '2026-07-15',
                'status' => 'unpaid',
            ])
            ->assertRedirect('/billing/invoices');

        $invoice = Invoice::query()->where('number', 'INV-TEST-001')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('billing.payments.store', $invoice), [
                'number' => 'PAY-TEST-001',
                'payment_date' => '2026-07-02',
                'amount' => 500000,
                'method' => 'transfer',
                'reference' => 'REF-001',
                'notes' => 'Pembayaran sebagian.',
            ])
            ->assertRedirect('/billing/invoices');

        $this->assertDatabaseHas('payments', [
            'tenant_id' => $admin->tenant_id,
            'invoice_id' => $invoice->id,
            'amount' => 500000,
        ]);
        $this->assertDatabaseHas('invoices', [
            'id' => $invoice->id,
            'status' => 'partial',
        ]);
    }

    public function test_student_and_parent_can_view_connected_invoices(): void
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);
        $studentUser = User::factory()->create(['tenant_id' => $tenant->id]);
        $studentUser->assignRole('siswa');
        $parentUser = User::factory()->create(['tenant_id' => $tenant->id]);
        $parentUser->assignRole('orang-tua');
        [$student, $program] = $this->billingData($tenant->id, $studentUser->id);
        $parent = ParentProfile::query()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $parentUser->id,
            'name' => 'Orang Tua Test',
            'email' => $parentUser->email,
            'is_active' => true,
        ]);
        $parent->students()->syncWithoutDetaching([$student->id => ['relationship' => 'Ayah']]);

        Invoice::query()->create([
            'tenant_id' => $tenant->id,
            'student_id' => $student->id,
            'program_id' => $program->id,
            'number' => 'INV-VIEW-001',
            'title' => 'Tagihan Dilihat',
            'amount' => 1000000,
            'issued_date' => now()->toDateString(),
            'status' => 'unpaid',
        ]);

        $this->actingAs($studentUser)
            ->get('/billing/my')
            ->assertOk()
            ->assertSee('Tagihan Dilihat');

        $this->actingAs($parentUser)
            ->get('/billing/my')
            ->assertOk()
            ->assertSee('Tagihan Dilihat');
    }

    public function test_student_cannot_manage_invoices(): void
    {
        $user = $this->userWithRole('siswa');

        $this->actingAs($user)
            ->get('/billing/invoices')
            ->assertForbidden();
    }

    public function test_parent_can_upload_payment_proof_and_admin_can_approve_it(): void
    {
        Storage::fake('public');

        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create(['tenant_id' => $tenant->id]);
        $admin->assignRole('admin-bimbel');
        $parentUser = User::factory()->create(['tenant_id' => $tenant->id]);
        $parentUser->assignRole('orang-tua');
        [$student, $program] = $this->billingData($tenant->id);
        $parent = ParentProfile::query()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $parentUser->id,
            'name' => 'Orang Tua Upload',
            'email' => $parentUser->email,
            'is_active' => true,
        ]);
        $parent->students()->syncWithoutDetaching([$student->id => ['relationship' => 'Ibu']]);
        $invoice = Invoice::query()->create([
            'tenant_id' => $tenant->id,
            'student_id' => $student->id,
            'program_id' => $program->id,
            'number' => 'INV-UPLOAD-001',
            'title' => 'Tagihan Upload',
            'amount' => 900000,
            'issued_date' => now()->toDateString(),
            'status' => 'unpaid',
        ]);

        $this->actingAs($parentUser)
            ->post(route('billing.confirmations.store', $invoice), [
                'payment_date' => now()->toDateString(),
                'amount' => 900000,
                'method' => 'transfer',
                'reference' => 'TRX-UPLOAD',
                'proof' => UploadedFile::fake()->image('bukti.jpg'),
                'notes' => 'Mohon dicek.',
            ])
            ->assertRedirect(route('billing.portal.index'));

        $confirmation = PaymentConfirmation::query()->where('invoice_id', $invoice->id)->firstOrFail();
        Storage::disk('public')->assertExists($confirmation->proof_path);

        $this->actingAs($admin)
            ->patch(route('billing.confirmations.review', $confirmation), [
                'decision' => 'approved',
            ])
            ->assertRedirect(route('billing.confirmations.index'));

        $this->assertDatabaseHas('payment_confirmations', [
            'id' => $confirmation->id,
            'status' => 'approved',
        ]);
        $this->assertDatabaseHas('payments', [
            'invoice_id' => $invoice->id,
            'amount' => 900000,
        ]);
        $this->assertDatabaseHas('invoices', [
            'id' => $invoice->id,
            'status' => 'paid',
        ]);
    }

    public function test_rejected_payment_proof_recalculates_invoice_status_from_valid_payments(): void
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create(['tenant_id' => $tenant->id]);
        $admin->assignRole('admin-bimbel');
        [$student, $program] = $this->billingData($tenant->id);
        $invoice = Invoice::query()->create([
            'tenant_id' => $tenant->id,
            'student_id' => $student->id,
            'program_id' => $program->id,
            'number' => 'INV-REJECT-001',
            'title' => 'Tagihan Ditolak',
            'amount' => 900000,
            'issued_date' => now()->toDateString(),
            'status' => 'paid',
        ]);
        $confirmation = PaymentConfirmation::query()->create([
            'tenant_id' => $tenant->id,
            'invoice_id' => $invoice->id,
            'submitted_by' => $admin->id,
            'payment_date' => now()->toDateString(),
            'amount' => 900000,
            'method' => 'transfer',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patch(route('billing.confirmations.review', $confirmation), [
                'decision' => 'rejected',
                'rejection_reason' => 'Nominal tidak ditemukan di mutasi.',
            ])
            ->assertRedirect(route('billing.confirmations.index'));

        $this->assertDatabaseHas('payment_confirmations', [
            'id' => $confirmation->id,
            'status' => 'rejected',
        ]);
        $this->assertDatabaseMissing('payments', [
            'invoice_id' => $invoice->id,
            'amount' => 900000,
        ]);
        $this->assertDatabaseHas('invoices', [
            'id' => $invoice->id,
            'status' => 'unpaid',
        ]);
    }

    public function test_rejected_confirmation_stays_as_history_and_parent_can_upload_again(): void
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);
        $parentUser = User::factory()->create(['tenant_id' => $tenant->id]);
        $parentUser->assignRole('orang-tua');
        [$student, $program] = $this->billingData($tenant->id);
        $parent = ParentProfile::query()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $parentUser->id,
            'name' => 'Orang Tua Riwayat',
            'email' => $parentUser->email,
            'is_active' => true,
        ]);
        $parent->students()->syncWithoutDetaching([$student->id => ['relationship' => 'Ibu']]);
        $invoice = Invoice::query()->create([
            'tenant_id' => $tenant->id,
            'student_id' => $student->id,
            'program_id' => $program->id,
            'number' => 'INV-HISTORY-001',
            'title' => 'Tagihan Riwayat',
            'amount' => 900000,
            'issued_date' => now()->toDateString(),
            'status' => 'unpaid',
        ]);
        PaymentConfirmation::query()->create([
            'tenant_id' => $tenant->id,
            'invoice_id' => $invoice->id,
            'submitted_by' => $parentUser->id,
            'payment_date' => now()->subDay()->toDateString(),
            'amount' => 900000,
            'method' => 'transfer',
            'status' => 'rejected',
            'rejection_reason' => 'Bukti tidak terbaca.',
        ]);

        $this->actingAs($parentUser)
            ->get('/billing/my')
            ->assertOk()
            ->assertSee('Ditolak')
            ->assertSee('Bukti tidak terbaca.')
            ->assertSee('Upload Ulang Bukti');
    }

    public function test_pending_confirmation_hides_upload_button_until_reviewed(): void
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);
        $parentUser = User::factory()->create(['tenant_id' => $tenant->id]);
        $parentUser->assignRole('orang-tua');
        [$student, $program] = $this->billingData($tenant->id);
        $parent = ParentProfile::query()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $parentUser->id,
            'name' => 'Orang Tua Pending',
            'email' => $parentUser->email,
            'is_active' => true,
        ]);
        $parent->students()->syncWithoutDetaching([$student->id => ['relationship' => 'Ibu']]);
        $invoice = Invoice::query()->create([
            'tenant_id' => $tenant->id,
            'student_id' => $student->id,
            'program_id' => $program->id,
            'number' => 'INV-PENDING-001',
            'title' => 'Tagihan Pending',
            'amount' => 900000,
            'issued_date' => now()->toDateString(),
            'status' => 'unpaid',
        ]);
        PaymentConfirmation::query()->create([
            'tenant_id' => $tenant->id,
            'invoice_id' => $invoice->id,
            'submitted_by' => $parentUser->id,
            'payment_date' => now()->toDateString(),
            'amount' => 900000,
            'method' => 'transfer',
            'status' => 'pending',
        ]);

        $this->actingAs($parentUser)
            ->get('/billing/my')
            ->assertOk()
            ->assertSee('Bukti sedang divalidasi')
            ->assertDontSee('Upload Ulang Bukti')
            ->assertDontSee('Upload Bukti');
    }

    /**
     * @return array{Student, Program}
     */
    private function billingData(int $tenantId, ?int $studentUserId = null): array
    {
        $student = Student::query()->create([
            'tenant_id' => $tenantId,
            'user_id' => $studentUserId,
            'code' => 'STD-BILL-'.($studentUserId ?? 'A'),
            'name' => 'Siswa Billing',
            'gender' => 'female',
            'is_active' => true,
        ]);
        $program = Program::query()->create([
            'tenant_id' => $tenantId,
            'code' => 'PRG-BILL-'.($studentUserId ?? 'A'),
            'name' => 'Program Billing',
            'duration_months' => 6,
            'fee' => 1500000,
            'is_active' => true,
        ]);

        return [$student, $program];
    }

    private function userWithRole(string $role): User
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $user->assignRole($role);

        return $user;
    }
}
