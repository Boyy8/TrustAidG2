<?php

namespace Tests\Feature;

use App\Models\Token;
use App\Models\TokenGenerationSetting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TokenManagementDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_token_records_and_search_controls(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->actingAs(User::findOrFail(4))
            ->get(route('module3.token.index'))
            ->assertOk()
            ->assertSee('Token Allocation Records')
            ->assertSee('Student ID')
            ->assertSee('Search by student name or ID')
            ->assertSee('Ahmad Tan')
            ->assertSee('Active');
    }

    public function test_admin_can_open_read_only_token_management_from_admin_route(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->actingAs(User::findOrFail(5))
            ->get(route('module3.token.monitoring'))
            ->assertOk()
            ->assertSee('Student Token Records')
            ->assertSee('Token Management')
            ->assertSee('Token creation and editing are managed by TD HEPA')
            ->assertSee(route('module3.token.monitoring'))
            ->assertDontSee('Generate New Token');

        $this->get(route('module3.token.index'))
            ->assertRedirect(route('module2.screening.index'));
    }

    public function test_admin_settings_are_saved_and_used_as_tdhepa_form_defaults(): void
    {
        $this->seed(DatabaseSeeder::class);
        $expiryDate = now()->addMonth()->toDateString();

        $this->actingAs(User::findOrFail(5))
            ->patch(route('module3.token.settings.update'), [
                'defaultTokenValue' => 125.50,
                'academicSession' => '2026/2027-1',
                'defaultExpiryDate' => $expiryDate,
            ])
            ->assertRedirect(route('module3.token.monitoring'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('token_generation_settings', [
            'settingId' => 1,
            'defaultTokenValue' => 125.50,
            'academicSession' => '2026/2027-1',
        ]);
        $this->assertSame(
            $expiryDate,
            TokenGenerationSetting::firstOrFail()->defaultExpiryDate->toDateString()
        );

        $this->actingAs(User::findOrFail(4))
            ->get(route('module3.token.index'))
            ->assertOk()
            ->assertSee('value="125.50"', false)
            ->assertSee('value="2026/2027-1"', false)
            ->assertSee('value="' . $expiryDate . '"', false);
    }

    public function test_td_hepa_cannot_change_admin_token_settings(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->actingAs(User::findOrFail(4))
            ->from(route('module3.token.index'))
            ->patch(route('module3.token.settings.update'), [
                'defaultTokenValue' => 125,
                'academicSession' => '2026/2027-1',
                'defaultExpiryDate' => now()->addMonth()->toDateString(),
            ])
            ->assertRedirect(route('module2.criteria.index'));

        $this->assertDatabaseCount('token_generation_settings', 0);
    }

    public function test_editing_token_value_preserves_already_redeemed_amount(): void
    {
        $this->seed(DatabaseSeeder::class);
        $token = Token::findOrFail(1001);
        $token->update([
            'tokenValue' => 50,
            'tokenBalance' => 20,
            'approvalStatus' => 'pending',
            'tokenStatus' => 'Pending',
        ]);

        $this->actingAs(User::findOrFail(4))
            ->patch(route('module3.token.update', $token), [
                'tokenValue' => 60,
                'allocatedItem' => 'Student Welfare Assistance',
                'expiryDate' => now()->addMonth()->toDateString(),
            ])
            ->assertRedirect(route('module3.token.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('tokens', [
            'tokenId' => $token->tokenId,
            'tokenValue' => 60,
            'tokenBalance' => 30,
            'allocatedItem' => 'Student Welfare Assistance',
            'tokenStatus' => 'Pending',
        ]);
    }

    public function test_token_value_cannot_be_reduced_below_amount_already_redeemed(): void
    {
        $this->seed(DatabaseSeeder::class);
        $token = Token::findOrFail(1001);
        $token->update([
            'tokenValue' => 50,
            'tokenBalance' => 20,
            'approvalStatus' => 'pending',
            'tokenStatus' => 'Pending',
        ]);

        $this->actingAs(User::findOrFail(4))
            ->from(route('module3.token.index'))
            ->patch(route('module3.token.update', $token), [
                'tokenValue' => 25,
                'allocatedItem' => 'Student Welfare Assistance',
                'expiryDate' => now()->addMonth()->toDateString(),
            ])
            ->assertRedirect(route('module3.token.index'))
            ->assertSessionHasErrors('tokenValue');

        $this->assertDatabaseHas('tokens', [
            'tokenId' => $token->tokenId,
            'tokenValue' => 50,
            'tokenBalance' => 20,
        ]);
    }
}
