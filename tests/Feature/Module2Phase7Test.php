<?php

namespace Tests\Feature;

use App\Models\Eligibility;
use App\Models\SelectionCriteria;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Module2Phase7Test extends TestCase
{
    use RefreshDatabase;

    public function test_petakom_advisor_can_view_and_filter_approved_students_by_semester(): void
    {
        $this->seed(DatabaseSeeder::class);
        $advisor = User::findOrFail(6);
        $tdHepa = User::findOrFail(4);
        $admin = User::findOrFail(5);

        $c1 = SelectionCriteria::create([
            'semester' => '2025/2026-2',
            'maxFamilyIncome' => 4850.00,
            'minCgpa' => 2.50,
            'zakatRule' => 'any',
            'scholarshipRule' => 'any',
            'ptptnRule' => 'any',
            'createdBy' => $tdHepa->userId,
            'isActive' => false,
        ]);

        $c2 = SelectionCriteria::create([
            'semester' => '2026/2027-1',
            'maxFamilyIncome' => 4850.00,
            'minCgpa' => 2.50,
            'zakatRule' => 'any',
            'scholarshipRule' => 'any',
            'ptptnRule' => 'any',
            'createdBy' => $tdHepa->userId,
            'isActive' => true,
        ]);

        // Approved in 2025/2026-2
        Eligibility::create([
            'userId' => 7,
            'financialId' => 3,
            'criteriaId' => $c1->criteriaId,
            'semester' => '2025/2026-2',
            'screeningResult' => 'eligible',
            'eligibilityStatus' => 'approved',
            'verifiedBy' => $admin->userId,
            'verificationDate' => now()->subMonths(4)->toDateString(),
            'notificationStatus' => 'sent',
        ]);

        // Rejected in 2026/2027-1 (must NOT appear)
        Eligibility::create([
            'userId' => 8,
            'financialId' => 4,
            'criteriaId' => $c2->criteriaId,
            'semester' => '2026/2027-1',
            'screeningResult' => 'ineligible',
            'eligibilityStatus' => 'rejected',
            'verifiedBy' => $admin->userId,
            'verificationDate' => now()->toDateString(),
            'justification' => 'Not eligible',
            'notificationStatus' => 'not_sent',
        ]);

        $this->actingAs($advisor)
            ->get(route('module2.approved.index', ['semester' => '2025/2026-2']))
            ->assertOk()
            ->assertSee('Ali bin Abu')
            ->assertDontSee('Siti Aminah');

        $this->actingAs($advisor)
            ->get(route('module2.approved.index', ['semester' => '2026/2027-1']))
            ->assertOk()
            ->assertDontSee('Ali bin Abu')
            ->assertDontSee('Siti Aminah');

        $csv = $this->actingAs($advisor)
            ->get(route('module2.approved.index', ['semester' => '2025/2026-2', 'export' => 'csv']))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/csv; charset=utf-8');
        $this->assertStringContainsString('Ali bin Abu', $csv->streamedContent());
    }

    public function test_wrong_roles_cannot_access_petakom_advisor_approved_list(): void
    {
        $this->seed(DatabaseSeeder::class);
        $student = User::findOrFail(1);
        $admin = User::findOrFail(5);

        $this->actingAs($student)
            ->get(route('module2.approved.index'))
            ->assertRedirect(route('student.redemption', $student->userId));

        $this->actingAs($admin)
            ->get(route('module2.approved.index'))
            ->assertRedirect(route('module2.screening.index'));
    }
}
