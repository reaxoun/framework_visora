<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_rbac_restricts_dashboard_by_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $eksekutor = User::factory()->create(['role' => 'eksekutor']);

        $this->actingAs($admin)->get(route('dashboard.admin'))->assertOk();
        $this->actingAs($user)->get(route('dashboard.admin'))->assertForbidden();
        $this->actingAs($eksekutor)->get(route('dashboard.eksekutor'))->assertOk();
        $this->actingAs($user)->get(route('dashboard.user'))->assertOk();
    }
}
