<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_cargotrace_marketing_landing_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('CargoTrace')
            ->assertSee('Menggerakkan dunia')
            ->assertSee('Layanan')
            ->assertSee('Terhubung di setiap rute utama')
            ->assertSee(route('login'), false)
            ->assertSee(route('register'), false);
    }

    public function test_authenticated_user_is_sent_to_the_dashboard_from_homepage(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_OPERATOR]);

        $this->actingAs($user)
            ->get('/')
            ->assertRedirect(route('dashboard'));
    }
}
