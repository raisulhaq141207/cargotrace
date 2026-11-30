<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_update_their_own_account_settings(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($user)
            ->get(route('settings.edit'))
            ->assertOk()
            ->assertSee('Account Settings')
            ->assertSee('Settings');

        $this->actingAs($user)
            ->patch(route('settings.update'), [
                'name' => 'Updated Cargo Customer',
                'email' => 'updated@example.test',
                'phone' => '+62 812 1234 5678',
                'company' => 'Updated Logistics Ltd',
            ])
            ->assertRedirect(route('settings.edit'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Cargo Customer',
            'email' => 'updated@example.test',
            'phone' => '+62 812 1234 5678',
            'company' => 'Updated Logistics Ltd',
        ]);
    }

    public function test_account_settings_reject_an_email_owned_by_another_user(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();

        $this->actingAs($user)
            ->patch(route('settings.update'), [
                'name' => $user->name,
                'email' => $anotherUser->email,
            ])
            ->assertSessionHasErrors('email');
    }
}
