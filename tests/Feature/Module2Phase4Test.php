<?php

namespace Tests\Feature;

use App\Models\Eligibility;
use App\Models\SelectionCriteria;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Module2Phase4Test extends TestCase
{
    use RefreshDatabase;

    private function seedScreenedSemester(): array
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::findOrFail(5);
        $tdHepa = User::findOrFail(4);

        SelectionCriteria::create([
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

        $eligible = Eligibility::where('userId', 7)->where('semester', '2026/2027-1')->firstOrFail();
        $ineligible = Eligibility::where('userId', 8)->where('semester', '2026/2027-1')->firstOrFail();

        return [$admin, $eligible, $ineligible];
    }

    public function test_admin_can_view_approval_pages_and_approve_eligible_student(): void
    {
        [$admin, $eligible] = $this->seedScreenedSemester();

        $this->actingAs($admin)
            ->get(route('module2.approval.index'))
            ->assertOk()
            ->assertSee('Ali bin Abu');

        $this->actingAs($admin)
            ->get(route('module2.approval.student', $eligible->eligibilityId))
            ->assertOk()
            ->assertSee('Criteria Check Results');

        $this->actingAs($admin)
            ->get(route('module2.approval.justification', $eligible->eligibilityId))
            ->assertOk();

        $this->actingAs($admin)
            ->post(route('module2.approval.decide', $eligible->eligibilityId), [
                'decision' => 'approved',
            ])
            ->assertRedirect(route('module2.approval.index', ['semester' => '2026/2027-1']));

        $this->assertDatabaseHas('eligibilities', [
            'eligibilityId' => $eligible->eligibilityId,
            'eligibilityStatus' => 'approved',
            'verifiedBy' => $admin->userId,
        ]);
    }

    public function test_rejection_without_justification_is_refused_and_with_justification_succeeds(): void
    {
        [$admin, $eligible] = $this->seedScreenedSemester();

        $this->actingAs($admin)
            ->post(route('module2.approval.decide', $eligible->eligibilityId), [
                'decision' => 'rejected',
                'justification' => '',
            ])
            ->assertSessionHasErrors(['justification']);

        $this->assertDatabaseHas('eligibilities', [
            'eligibilityId' => $eligible->eligibilityId,
            'eligibilityStatus' => 'pending',
        ]);

        $this->actingAs($admin)
            ->post(route('module2.approval.decide', $eligible->eligibilityId), [
                'decision' => 'rejected',
                'justification' => 'Incomplete supporting documents.',
            ])
            ->assertRedirect(route('module2.approval.index', ['semester' => '2026/2027-1']));

        $this->assertDatabaseHas('eligibilities', [
            'eligibilityId' => $eligible->eligibilityId,
            'eligibilityStatus' => 'rejected',
            'justification' => 'Incomplete supporting documents.',
        ]);
    }

    public function test_overriding_ineligible_screening_requires_justification(): void
    {
        [$admin, , $ineligible] = $this->seedScreenedSemester();

        $this->actingAs($admin)
            ->post(route('module2.approval.decide', $ineligible->eligibilityId), [
                'decision' => 'approved',
                'justification' => '',
            ])
            ->assertSessionHasErrors(['justification']);

        $this->actingAs($admin)
            ->post(route('module2.approval.decide', $ineligible->eligibilityId), [
                'decision' => 'approved',
                'justification' => 'Special appeal approved by Faculty.',
            ])
            ->assertRedirect(route('module2.approval.index', ['semester' => '2026/2027-1']));

        $this->assertDatabaseHas('eligibilities', [
            'eligibilityId' => $ineligible->eligibilityId,
            'eligibilityStatus' => 'approved',
            'justification' => 'Special appeal approved by Faculty.',
        ]);
    }

    public function test_wrong_roles_are_blocked_from_approval_routes(): void
    {
        [$admin, $eligible] = $this->seedScreenedSemester();
        $tdHepa = User::findOrFail(4);
        $student = User::findOrFail(1);

        $this->actingAs($tdHepa)
            ->get(route('module2.approval.index'))
            ->assertRedirect(route('module2.criteria.index'));

        $this->actingAs($student)
            ->post(route('module2.approval.decide', $eligible->eligibilityId), ['decision' => 'approved'])
            ->assertRedirect(route('student.redemption', $student->userId));
    }

    public function test_admin_can_bulk_approve_eligible_only_and_search_by_name_or_matric(): void
    {
        [$admin, $eligible, $ineligible] = $this->seedScreenedSemester();

        $this->actingAs($admin)
            ->get(route('module2.approval.index', ['search' => 'CB22001']))
            ->assertOk()
            ->assertSee('Ali bin Abu')
            ->assertDontSee('Siti Aminah');

        $this->actingAs($admin)
            ->post(route('module2.approval.bulk-approve'), [
                'semester' => '2026/2027-1',
                'eligibility_ids' => [$eligible->eligibilityId, $ineligible->eligibilityId],
            ])
            ->assertRedirect(route('module2.approval.index', ['semester' => '2026/2027-1']));

        $this->assertDatabaseHas('eligibilities', [
            'eligibilityId' => $eligible->eligibilityId,
            'eligibilityStatus' => 'approved',
        ]);
        $this->assertDatabaseHas('eligibilities', [
            'eligibilityId' => $ineligible->eligibilityId,
            'eligibilityStatus' => 'pending',
        ]);
    }
}
