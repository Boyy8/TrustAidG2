<?php

namespace Tests\Feature;

use App\Models\Eligibility;
use App\Models\Financial;
use App\Models\Report;
use App\Models\Role;
use App\Models\SelectionCriteria;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Module2Phase1Test extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_all_five_roles_and_sample_records(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('roles', ['roleId' => 1, 'roleName' => 'Student']);
        $this->assertDatabaseHas('roles', ['roleId' => 2, 'roleName' => 'PETAKOM Mart']);
        $this->assertDatabaseHas('roles', ['roleId' => 3, 'roleName' => 'TD HEPA']);
        $this->assertDatabaseHas('roles', ['roleId' => 4, 'roleName' => 'Admin']);
        $this->assertDatabaseHas('roles', ['roleId' => 5, 'roleName' => 'PETAKOM Advisor']);

        $this->assertDatabaseHas('users', ['userId' => 6, 'userEmail' => 'advisor@umpsa.edu.my']);
        $this->assertDatabaseHas('financials', ['financialId' => 3, 'userId' => 7, 'zakatStatus' => 1]);
    }

    public function test_models_have_expected_tables_primary_keys_and_encrypted_bank_account(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame('selection_criteria', (new SelectionCriteria())->getTable());
        $this->assertSame('criteriaId', (new SelectionCriteria())->getKeyName());
        $this->assertSame('eligibilities', (new Eligibility())->getTable());
        $this->assertSame('eligibilityId', (new Eligibility())->getKeyName());
        $this->assertSame('financials', (new Financial())->getTable());
        $this->assertSame('financialId', (new Financial())->getKeyName());
        $this->assertSame('reports', (new Report())->getTable());
        $this->assertSame('reportId', (new Report())->getKeyName());

        $student = User::findOrFail(7);
        $student->update(['bankName' => 'Maybank', 'bankAccountNumber' => '123456789012']);

        $raw = DB::table('users')->where('userId', 7)->value('bankAccountNumber');
        $this->assertNotSame('123456789012', $raw);
        $this->assertSame('123456789012', $student->fresh()->bankAccountNumber);
    }

    public function test_nullable_eligibility_and_report_fields_work(): void
    {
        $this->seed(DatabaseSeeder::class);

        $criteria = SelectionCriteria::create([
            'semester' => '2026/2027-1',
            'maxFamilyIncome' => 4850.00,
            'minCgpa' => 2.50,
            'zakatRule' => 'any',
            'scholarshipRule' => 'excluded',
            'ptptnRule' => 'any',
            'createdBy' => 4,
            'isActive' => true,
        ]);

        $eligibility = Eligibility::create([
            'userId' => 9,
            'financialId' => null,
            'criteriaId' => $criteria->criteriaId,
            'semester' => '2026/2027-1',
            'screeningResult' => 'ineligible',
            'screeningRemarks' => 'Missing family income and CGPA.',
            'eligibilityStatus' => 'pending',
            'notificationStatus' => 'not_sent',
        ]);

        $this->assertDatabaseHas('eligibilities', [
            'eligibilityId' => $eligibility->eligibilityId,
            'eligibilityStatus' => 'pending',
            'verifiedBy' => null,
        ]);

        $report = Report::create([
            'transactionId' => null,
            'userId' => 4,
            'reportInfo' => 'Module 2 Screening Summary',
        ]);

        $this->assertNull($report->transactionId);
    }

    public function test_role_middleware_allows_matching_role_and_redirects_wrong_role(): void
    {
        $this->seed(DatabaseSeeder::class);

        $tdHepa = User::findOrFail(4);
        $student = User::findOrFail(1);

        $this->actingAs($tdHepa)
            ->get(route('tdhepa.logs'))
            ->assertOk();

        $this->actingAs($student)
            ->get(route('tdhepa.logs'))
            ->assertRedirect(route('student.redemption', $student->userId));
    }
}
