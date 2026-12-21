<?php

namespace Tests\Feature;

use App\Models\Eligibility;
use App\Models\SelectionCriteria;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Module2Phase8Test extends TestCase
{
    use RefreshDatabase;

    private function seedReportData(): array
    {
        $this->seed(DatabaseSeeder::class);
        $tdHepa = User::findOrFail(4);
        $admin = User::findOrFail(5);

        $criteria = SelectionCriteria::create([
            'semester' => '2026/2027-1',
            'maxFamilyIncome' => 4850.00,
            'minCgpa' => 2.50,
            'zakatRule' => 'any',
            'scholarshipRule' => 'excluded',
            'ptptnRule' => 'any',
            'createdBy' => $tdHepa->userId,
            'isActive' => true,
        ]);

        Eligibility::runScreeningForActiveCriteria();

        // Approve student 7 (sent + profile completed)
        User::findOrFail(7)->update([
            'userPhoneNumber' => '0191112222',
            'address' => 'UMPSA Pekan',
            'bankName' => 'Maybank',
            'bankAccountNumber' => '1122334455',
            'profileCompletedAt' => now(),
        ]);

        Eligibility::where('userId', 7)->where('semester', '2026/2027-1')->update([
            'eligibilityStatus' => 'approved',
            'verifiedBy' => $admin->userId,
            'verificationDate' => now()->toDateString(),
            'notificationStatus' => 'sent',
            'notificationDate' => now()->toDateString(),
        ]);

        // Reject student 8
        Eligibility::where('userId', 8)->where('semester', '2026/2027-1')->update([
            'eligibilityStatus' => 'rejected',
            'verifiedBy' => $admin->userId,
            'verificationDate' => now()->toDateString(),
            'justification' => 'Above income threshold',
        ]);

        return [$tdHepa, $admin, $criteria];
    }

    public function test_td_hepa_and_admin_can_view_all_six_reports_filtered_by_semester(): void
    {
        [$tdHepa, $admin] = $this->seedReportData();

        $response = $this->actingAs($tdHepa)
            ->get(route('module2.reports.index', ['semester' => '2026/2027-1']));

        $response->assertOk()
            ->assertViewHas('screeningTotal', 5)
            ->assertViewHas('eligibleCount', 1)
            ->assertViewHas('ineligibleCount', 4)
            ->assertViewHas('eligiblePercent', 20.0)
            ->assertViewHas('ineligiblePercent', 80.0)
            ->assertViewHas('grandTotalApproved', 1)
            ->assertViewHas('sentCount', 1)
            ->assertViewHas('failedCount', 0)
            ->assertViewHas('deliveryPercent', 100.0)
            ->assertViewHas('profileCompletedCount', 1)
            ->assertViewHas('profileIncompleteCount', 0)
            ->assertViewHas('profileCompletedPercent', 100.0)
            ->assertSee('Ali bin Abu')
            ->assertSee('Siti Aminah');

        $this->actingAs($admin)
            ->get(route('module2.reports.index'))
            ->assertOk()
            ->assertSee('Eligibility Screening Report (M2-07)')
            ->assertSee('Student Profile Update Report (M2-12)');

        $csv = $this->actingAs($tdHepa)
            ->get(route('module2.reports.index', ['semester' => '2026/2027-1', 'export' => 'csv']))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/csv; charset=utf-8');
        $this->assertStringContainsString('M2-07 Screening', $csv->streamedContent());
    }

    public function test_wrong_roles_and_guests_cannot_access_module2_reports(): void
    {
        $this->seed(DatabaseSeeder::class);
        $student = User::findOrFail(1);
        $advisor = User::findOrFail(6);

        $this->get(route('module2.reports.index'))
            ->assertRedirect(route('login'));

        $this->actingAs($student)
            ->get(route('module2.reports.index'))
            ->assertRedirect(route('student.redemption', $student->userId));

        $this->actingAs($advisor)
            ->get(route('module2.reports.index'))
            ->assertRedirect(route('module2.approved.index'));
    }
}
