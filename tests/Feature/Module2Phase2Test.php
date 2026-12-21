<?php

namespace Tests\Feature;

use App\Models\SelectionCriteria;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Module2Phase2Test extends TestCase
{
    use RefreshDatabase;

    public function test_td_hepa_can_view_and_create_selection_criteria(): void
    {
        $this->seed(DatabaseSeeder::class);
        $tdHepa = User::findOrFail(4);

        $this->actingAs($tdHepa)
            ->get(route('module2.criteria.index'))
            ->assertOk()
            ->assertSee('Selection Criteria Setting');

        $this->actingAs($tdHepa)
            ->post(route('module2.criteria.store'), [
                'semester' => '2026/2027-1',
                'maxFamilyIncome' => 4850.00,
                'minCgpa' => 2.50,
                'zakatRule' => 'any',
                'scholarshipRule' => 'excluded',
                'ptptnRule' => 'required',
                'isActive' => '1',
            ])
            ->assertRedirect(route('module2.criteria.index'));

        $this->assertDatabaseHas('selection_criteria', [
            'semester' => '2026/2027-1',
            'maxFamilyIncome' => 4850.00,
            'minCgpa' => 2.50,
            'zakatRule' => 'any',
            'scholarshipRule' => 'excluded',
            'ptptnRule' => 'required',
            'createdBy' => $tdHepa->userId,
            'isActive' => 1,
        ]);
    }

    public function test_saving_new_active_criteria_deactivates_previous_and_activate_switches_it_back(): void
    {
        $this->seed(DatabaseSeeder::class);
        $tdHepa = User::findOrFail(4);

        $first = SelectionCriteria::create([
            'semester' => '2025/2026-2',
            'maxFamilyIncome' => 4000.00,
            'minCgpa' => 2.00,
            'zakatRule' => 'any',
            'scholarshipRule' => 'any',
            'ptptnRule' => 'any',
            'createdBy' => $tdHepa->userId,
            'isActive' => true,
        ]);

        $this->actingAs($tdHepa)
            ->post(route('module2.criteria.store'), [
                'semester' => '2026/2027-1',
                'maxFamilyIncome' => 4850.00,
                'minCgpa' => 2.50,
                'zakatRule' => 'required',
                'scholarshipRule' => 'excluded',
                'ptptnRule' => 'any',
                'isActive' => '1',
            ])
            ->assertRedirect(route('module2.criteria.index'));

        $this->assertFalse($first->fresh()->isActive);

        $this->actingAs($tdHepa)
            ->post(route('module2.criteria.activate', $first->criteriaId))
            ->assertRedirect(route('module2.criteria.index'));

        $this->assertTrue($first->fresh()->isActive);
        $this->assertSame(1, SelectionCriteria::where('isActive', true)->count());
    }

    public function test_invalid_criteria_input_is_rejected(): void
    {
        $this->seed(DatabaseSeeder::class);
        $tdHepa = User::findOrFail(4);

        $this->actingAs($tdHepa)
            ->post(route('module2.criteria.store'), [
                'semester' => '2026/2027-1',
                'maxFamilyIncome' => -100,
                'minCgpa' => 4.50,
                'zakatRule' => 'invalid_rule',
                'scholarshipRule' => 'any',
                'ptptnRule' => 'any',
            ])
            ->assertSessionHasErrors(['maxFamilyIncome', 'minCgpa', 'zakatRule']);
    }

    public function test_wrong_roles_and_guests_are_blocked_from_criteria_routes(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('module2.criteria.index'))
            ->assertRedirect(route('login'));

        $admin = User::findOrFail(5);
        $student = User::findOrFail(1);
        $advisor = User::findOrFail(6);

        $this->actingAs($admin)
            ->get(route('module2.criteria.index'))
            ->assertRedirect(route('module2.screening.index'));

        $this->actingAs($student)
            ->post(route('module2.criteria.store'), [])
            ->assertRedirect(route('student.redemption', $student->userId));

        $this->actingAs($advisor)
            ->get(route('module2.criteria.index'))
            ->assertRedirect(route('module2.approved.index'));
    }
}
