<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;
    public function test_home_page_is_available(): void { $this->get('/')->assertOk(); }
    public function test_authenticated_user_can_see_dashboard(): void { $this->actingAs(User::factory()->create())->get('/dashboard')->assertOk(); }
    public function test_guest_is_redirected_from_dashboard(): void { $this->get('/dashboard')->assertRedirect('/login'); }
}
