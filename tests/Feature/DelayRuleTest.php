<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\DelayRule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DelayRuleTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role): User
    {
        return User::create([
            'name' => 'Test ' . ucfirst($role),
            'email' => $role . '@test.com',
            'password' => 'password123',
            'role' => $role,
        ]);
    }

    public function test_customer_cannot_access_delay_rules(): void
    {
        $customer = $this->createUser('customer');

        $response = $this->actingAs($customer)
            ->get(route('settings.delay-rules'));

        $response->assertForbidden();
    }

    public function test_admin_can_access_delay_rules(): void
    {
        $admin = $this->createUser('admin');

        $response = $this->actingAs($admin)
            ->get(route('settings.delay-rules'));

        $response->assertOk();

        $this->assertDatabaseHas('delay_rules', [
            'low_max_hours' => 6,
            'medium_max_hours' => 24,
            'updated_by' => $admin->id,
        ]);
    }

    public function test_operator_cannot_update_delay_rules(): void
    {
        $operator = $this->createUser('operator');

        $response = $this->actingAs($operator)
            ->patch(route('settings.delay-rules.update'), [
                'low_max_hours' => 8,
                'medium_max_hours' => 30,
            ]);

        $response->assertForbidden();

        $this->assertDatabaseCount('delay_rules', 0);
    }

    public function test_admin_can_update_delay_rules(): void
    {
        $admin = $this->createUser('admin');

        $response = $this->actingAs($admin)
            ->patch(route('settings.delay-rules.update'), [
                'low_max_hours' => 8,
                'medium_max_hours' => 30,
            ]);

        $response->assertRedirect(route('settings.delay-rules'));

        $this->assertDatabaseHas('delay_rules', [
            'low_max_hours' => 8,
            'medium_max_hours' => 30,
            'updated_by' => $admin->id,
        ]);
    }

    public function test_medium_limit_must_be_greater_than_low_limit(): void
    {
        $admin = $this->createUser('admin');

        $response = $this->actingAs($admin)
            ->patch(route('settings.delay-rules.update'), [
                'low_max_hours' => 10,
                'medium_max_hours' => 10,
            ]);

        $response->assertSessionHasErrors('medium_max_hours');

        $this->assertDatabaseCount('delay_rules', 0);
    }
}
