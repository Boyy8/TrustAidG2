<?php

namespace Tests\Feature;

use App\Models\Eligibility;
use App\Models\Financial;
use App\Models\SelectionCriteria;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Module2Phase3Test extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_run_screening_with_boundary_values_and_missing_data_checks(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::findOrFail(5);
        $tdHepa = User::findOrFail(4);

        // Create boundary student: income == max (4850.00) and cgpa == min (2.50)
        $boundaryStudent = User::create([
            'roleId' => 1,
            'userName' => 'CB22099',
            'fullName' => 'Boundary Student',
            'userPassword' => Hash::make('password123'),
            'userEmail' => 'boundary@student.umpsa.edu.my',
            'userPhoneNumber' => '0119999888',
            'matricNo' => 'CB22099',
            'cgpa' => 2.50,
            'isActive' => false,
        ]);

        Financial::create([
            'userId' => $boundaryStudent->userId,
            'familyIncome' => 4850.00,
            'financialAid' => 'PTPTN',
            'zakatStatus' => true,
            'scholarshipStatus' => false,
            'ptptnStatus' => true,
        ]);

        SelectionCriteria::create([
            'semester' => '2026/2027-1',
            'maxFamilyIncome' => 4850.00,
            'minCgpa' => 2.50,
            'zakatRule' => 'required',
            'scholarshipRule' => 'excluded',
            'ptptnRule' => 'required',
            'createdBy' => $tdHepa->userId,
            'isActive' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('module2.screening.run'))
            ->assertRedirect(route('module2.screening.index', ['semester' => '2026/2027-1']));

        // Boundary student (userId 99ish) & Ali (userId 7: income 3200, cgpa 3.55, zakat=1, scholarship=0, ptptn=1) both pass
        $this->assertDatabaseHas('eligibilities', [
            'userId' => $boundaryStudent->userId,
            'semester' => '2026/2027-1',
            'screeningResult' => 'eligible',
            'eligibilityStatus' => 'pending',
        ]);

        $this->assertDatabaseHas('eligibilities', [
            'userId' => 7,
            'semester' => '2026/2027-1',
            'screeningResult' => 'eligible',
            'eligibilityStatus' => 'pending',
        ]);

        // Siti (userId 8: income 6500, cgpa 2.10, zakat=0, scholarship=1, ptptn=0) fails
        $this->assertDatabaseHas('eligibilities', [
            'userId' => 8,
            'semester' => '2026/2027-1',
            'screeningResult' => 'ineligible',
            'eligibilityStatus' => 'pending',
        ]);

        // Chong Wei (userId 9: missing income and missing cgpa) fails with reasons
        $missingEligibility = Eligibility::where('userId', 9)->where('semester', '2026/2027-1')->firstOrFail();
        $this->assertSame('ineligible', $missingEligibility->screeningResult);
        $this->assertStringContainsString('Missing family income data.', $missingEligibility->screeningRemarks);
        $this->assertStringContainsString('Missing CGPA data.', $missingEligibility->screeningRemarks);
    }

    public function test_rerunning_screening_updates_pending_only_and_preserves_approved_or_rejected(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::findOrFail(5);
        $tdHepa = User::findOrFail(4);

        $criteria = SelectionCriteria::create([
            'semester' => '2026/2027-1',
            'maxFamilyIncome' => 4850.00,
            'minCgpa' => 2.50,
            'zakatRule' => 'any',
            'scholarshipRule' => 'any',
            'ptptnRule' => 'any',
            'createdBy' => $tdHepa->userId,
            'isActive' => true,
        ]);

        $this->actingAs($admin)->post(route('module2.screening.run'));

        // Finalize student 7 as approved and student 8 as rejected
        Eligibility::where('userId', 7)->where('semester', '2026/2027-1')->update([
            'eligibilityStatus' => 'approved',
            'verifiedBy' => $admin->userId,
        ]);
        Eligibility::where('userId', 8)->where('semester', '2026/2027-1')->update([
            'eligibilityStatus' => 'rejected',
            'verifiedBy' => $admin->userId,
            'justification' => 'Manual rejection',
        ]);

        // Tighten criteria so student 7 would now be ineligible if re-screened
        $criteria->update(['maxFamilyIncome' => 1000.00]);

        $this->actingAs($admin)->post(route('module2.screening.run'));

        // Approved and rejected records must remain untouched
        $this->assertDatabaseHas('eligibilities', [
            'userId' => 7,
            'semester' => '2026/2027-1',
            'eligibilityStatus' => 'approved',
            'screeningResult' => 'eligible',
        ]);
        $this->assertDatabaseHas('eligibilities', [
            'userId' => 8,
            'semester' => '2026/2027-1',
            'eligibilityStatus' => 'rejected',
        ]);
    }

    public function test_running_screening_without_active_criteria_shows_error(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::findOrFail(5);

        $this->actingAs($admin)
            ->post(route('module2.screening.run'))
            ->assertRedirect(route('module2.screening.index'))
            ->assertSessionHas('error');
    }

    public function test_wrong_roles_and_guests_cannot_access_screening(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('module2.screening.index'))
            ->assertRedirect(route('login'));

        $tdHepa = User::findOrFail(4);
        $student = User::findOrFail(1);

        $this->actingAs($tdHepa)
            ->get(route('module2.screening.index'))
            ->assertRedirect(route('module2.criteria.index'));

        $this->actingAs($student)
            ->post(route('module2.screening.run'))
            ->assertRedirect(route('student.redemption', $student->userId));
    }

    public function test_missing_data_filter_shows_only_students_with_missing_data(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::findOrFail(5);
        $tdHepa = User::findOrFail(4);

        SelectionCriteria::create([
            'semester' => '2026/2027-1',
            'maxFamilyIncome' => 4850.00,
            'minCgpa' => 2.50,
            'zakatRule' => 'any',
            'scholarshipRule' => 'any',
            'ptptnRule' => 'any',
            'createdBy' => $tdHepa->userId,
            'isActive' => true,
        ]);

        Eligibility::runScreeningForActiveCriteria();

        $this->actingAs($admin)
            ->get(route('module2.screening.index', ['semester' => '2026/2027-1', 'missing_data' => 1]))
            ->assertOk()
            ->assertSee('Chong Wei')
            ->assertDontSee('Ali bin Abu');
    }
}
