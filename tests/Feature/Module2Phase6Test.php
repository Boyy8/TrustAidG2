<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Module2Phase6Test extends TestCase
{
    use RefreshDatabase;

    public function test_student_must_change_temporary_password_on_first_login_then_update_profile(): void
    {
        $this->seed(DatabaseSeeder::class);

        $student = User::findOrFail(7);
        $student->update([
            'userPassword' => 'TempPass123!',
            'mustChangePassword' => true,
            'isActive' => true,
        ]);

        // Login via existing /login-user redirects to ChangePasswordView
        $this->post(route('login.submit'), [
            'email' => $student->userEmail,
            'password' => 'TempPass123!',
        ])->assertRedirect(route('module2.student.password'));

        // Cannot bypass to profile before changing password
        $this->actingAs($student)
            ->get(route('module2.student.profile'))
            ->assertRedirect(route('module2.student.password'));

        // Change password
        $this->actingAs($student)
            ->post(route('module2.student.password.update'), [
                'current_password' => 'TempPass123!',
                'password' => 'NewSecret123!',
                'password_confirmation' => 'NewSecret123!',
            ])
            ->assertRedirect(route('module2.student.profile'));

        $student->refresh();
        $this->assertFalse($student->mustChangePassword);
        $this->assertTrue(Hash::check('NewSecret123!', $student->userPassword));

        // Update personal, contact, and bank details
        $this->actingAs($student)
            ->post(route('module2.student.profile.update'), [
                'fullName' => 'Ali bin Abu Updated',
                'userPhoneNumber' => '0191234567',
                'address' => 'KK2, UMPSA Pekan, Pahang',
                'bankName' => 'Bank Islam',
                'bankAccountNumber' => '06019020123456',
            ])
            ->assertRedirect(route('module2.student.profile'));

        $student->refresh();
        $this->assertNotNull($student->profileCompletedAt);
        $this->assertSame('06019020123456', $student->bankAccountNumber);

        // Raw DB value is encrypted, and screen displays masked version
        $raw = DB::table('users')->where('userId', $student->userId)->value('bankAccountNumber');
        $this->assertNotSame('06019020123456', $raw);

        $this->actingAs($student)
            ->get(route('module2.student.profile'))
            ->assertOk()
            ->assertSee('**********3456')
            ->assertDontSee('06019020123456');
    }

    public function test_wrong_roles_cannot_access_student_module2_routes(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::findOrFail(5);

        $this->actingAs($admin)
            ->get(route('module2.student.password'))
            ->assertRedirect(route('module2.screening.index'));

        $this->actingAs($admin)
            ->get(route('module2.student.profile'))
            ->assertRedirect(route('module2.screening.index'));
    }
}
