<?php

namespace Tests\Feature;

use App\Mail\EligibilityApprovedMail;
use App\Models\Eligibility;
use App\Models\SelectionCriteria;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class Module2Phase5Test extends TestCase
{
    use RefreshDatabase;

    private function seedApprovedStudent(): array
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

        $eligibility = Eligibility::where('userId', 7)->where('semester', '2026/2027-1')->firstOrFail();
        $eligibility->update([
            'eligibilityStatus' => 'approved',
            'verifiedBy' => $admin->userId,
            'verificationDate' => now()->toDateString(),
        ]);

        return [$admin, $eligibility];
    }

    public function test_confirm_and_notify_sends_email_once_and_sets_hashed_temporary_password(): void
    {
        Mail::fake();
        [$admin, $eligibility] = $this->seedApprovedStudent();

        $this->actingAs($admin)
            ->post(route('module2.approval.notify'), ['semester' => '2026/2027-1'])
            ->assertRedirect(route('module2.approval.index', ['semester' => '2026/2027-1']));

        $capturedPassword = null;
        Mail::assertSent(EligibilityApprovedMail::class, function (EligibilityApprovedMail $mail) use (&$capturedPassword) {
            $capturedPassword = $mail->temporaryPassword;
            return $mail->hasTo('cb22001@student.umpsa.edu.my');
        });
        Mail::assertSentCount(1);

        $student = User::findOrFail(7);
        $this->assertTrue($student->mustChangePassword);
        $this->assertTrue($student->isActive);
        $this->assertNotSame($capturedPassword, $student->userPassword);
        $this->assertTrue(Hash::check($capturedPassword, $student->userPassword));

        $this->assertDatabaseHas('eligibilities', [
            'eligibilityId' => $eligibility->eligibilityId,
            'notificationStatus' => 'sent',
        ]);

        // Running confirm & notify again must NOT email the student twice
        $this->actingAs($admin)
            ->post(route('module2.approval.notify'), ['semester' => '2026/2027-1']);

        Mail::assertSentCount(1);
    }

    public function test_failed_email_is_recorded_as_failed_and_resend_issues_new_password(): void
    {
        [$admin, $eligibility] = $this->seedApprovedStudent();

        // Simulate mail transport failure
        Mail::shouldReceive('to')
            ->once()
            ->with('cb22001@student.umpsa.edu.my')
            ->andThrow(new \RuntimeException('SMTP connection failed'));

        $this->actingAs($admin)
            ->post(route('module2.approval.notify'), ['semester' => '2026/2027-1'])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('eligibilities', [
            'eligibilityId' => $eligibility->eligibilityId,
            'notificationStatus' => 'failed',
        ]);

        $oldHash = User::findOrFail(7)->userPassword;

        // Now reset Mail facade back to Mail::fake() and test Resend
        Mail::clearResolvedInstances();
        $this->app->forgetInstance('mail.manager');
        Mail::fake();

        $this->actingAs($admin)
            ->post(route('module2.approval.resend', $eligibility->eligibilityId))
            ->assertRedirect(route('module2.approval.index', ['semester' => '2026/2027-1']))
            ->assertSessionHas('success');

        Mail::assertSent(EligibilityApprovedMail::class, 1);

        $this->assertDatabaseHas('eligibilities', [
            'eligibilityId' => $eligibility->eligibilityId,
            'notificationStatus' => 'sent',
        ]);
        $this->assertNotSame($oldHash, User::findOrFail(7)->userPassword);

        // Resend is refused once status is 'sent'
        $this->actingAs($admin)
            ->post(route('module2.approval.resend', $eligibility->eligibilityId))
            ->assertSessionHas('error');
        Mail::assertSent(EligibilityApprovedMail::class, 1);
    }

    public function test_wrong_roles_cannot_trigger_notifications(): void
    {
        [$admin, $eligibility] = $this->seedApprovedStudent();
        $tdHepa = User::findOrFail(4);

        $this->actingAs($tdHepa)
            ->post(route('module2.approval.notify'))
            ->assertRedirect(route('module2.criteria.index'));

        $this->actingAs($tdHepa)
            ->post(route('module2.approval.resend', $eligibility->eligibilityId))
            ->assertRedirect(route('module2.criteria.index'));
    }
}
