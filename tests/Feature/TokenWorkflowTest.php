<?php

namespace Tests\Feature;

use App\Mail\TokenIssuedMail;
use App\Models\Eligibility;
use App\Models\Report;
use App\Models\Token;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class TokenWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_tokens_wait_for_admin_verification_before_student_or_mart_access(): void
    {
        $token = $this->createPendingToken();

        $this->assertSame('pending', $token->approvalStatus);
        $this->assertSame('Pending', $token->tokenStatus);

        $this->actingAs(User::findOrFail(1))
            ->get(route('student.redemption'))
            ->assertOk()
            ->assertDontSee('ID: #' . $token->tokenId);

        $this->actingAs(User::findOrFail(3))
            ->get(route('petakom.redemption', ['tokenId' => $token->tokenId]))
            ->assertOk()
            ->assertSee('awaiting Faculty Admin verification');
    }

    public function test_admin_verification_sends_email_and_releases_token_to_student_and_roles(): void
    {
        $this->seed(DatabaseSeeder::class);
        Eligibility::where('userId', 1)->update([
            'semester' => '2026/2027-1',
            'eligibilityStatus' => 'Approved',
        ]);

        $this->actingAs(User::findOrFail(4))
            ->post(route('module3.token.store'), [
                'allocationName' => 'Student Welfare Assistance',
                'academicSession' => '2026/2027-1',
                'tokenValue' => 75,
                'numberOfStudents' => 1,
                'expiryDate' => now()->addMonth()->toDateString(),
            ])
            ->assertRedirect(route('module3.token.index'));

        $token = Token::where('approvalStatus', 'pending')->firstOrFail();
        Mail::fake();

        $this->actingAs(User::findOrFail(5))
            ->post(route('module3.token.verify-notify'), [
                'tokenIds' => [$token->tokenId],
            ])
            ->assertRedirect(route('module3.token.monitoring'))
            ->assertSessionHas('success');

        Mail::assertSent(TokenIssuedMail::class, fn (TokenIssuedMail $mail) => $mail->token->tokenId === $token->tokenId);

        $this->assertDatabaseHas('tokens', [
            'tokenId' => $token->tokenId,
            'approvalStatus' => 'approved',
            'notificationStatus' => 'sent',
            'tokenStatus' => 'Active',
            'verifiedBy' => 5,
        ]);
        $this->assertTrue(Report::where('userId', 1)->where('reportInfo', 'like', '%#' . $token->tokenId . '%')->exists());

        $this->actingAs(User::findOrFail(1))
            ->get(route('student.redemption'))
            ->assertOk()
            ->assertSee('ID: #' . $token->tokenId);

        $this->actingAs(User::findOrFail(6))
            ->get(route('module3.token.advisor', ['semester' => '2026/2027-1']))
            ->assertOk()
            ->assertSee('#' . $token->tokenId)
            ->assertSee('2026/2027-1');

        $this->actingAs(User::findOrFail(3))
            ->get(route('petakom.redemption', ['semester' => '2026/2027-1']))
            ->assertOk()
            ->assertSee('Eligible Student Token List')
            ->assertSee('RM 75.00');
    }

    private function createPendingToken(): Token
    {
        $this->seed(DatabaseSeeder::class);
        Eligibility::where('userId', 1)->update([
            'semester' => '2026/2027-1',
            'eligibilityStatus' => 'Approved',
        ]);

        $this->actingAs(User::findOrFail(4))
            ->post(route('module3.token.store'), [
                'allocationName' => 'Student Welfare Assistance',
                'academicSession' => '2026/2027-1',
                'tokenValue' => 75,
                'numberOfStudents' => 1,
                'expiryDate' => now()->addMonth()->toDateString(),
            ])
            ->assertRedirect(route('module3.token.index'));

        return Token::where('approvalStatus', 'pending')->firstOrFail();
    }
}
