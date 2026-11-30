<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExtendedFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_all_new_pages_and_crud(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        $carrier = Carrier::create(['name' => 'DHL', 'code' => 'DHL', 'country' => 'Germany']);
        $origin = Location::create(['country' => 'Indonesia', 'city' => 'Jakarta', 'latitude' => -6.2, 'longitude' => 106.8]);
        $dest = Location::create(['country' => 'Japan', 'city' => 'Tokyo', 'latitude' => 35.6, 'longitude' => 139.6]);

        $shipment = Shipment::create([
            'shipment_number' => 'CT-TEST-001',
            'customer_id' => $customer->id,
            'created_by' => $admin->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $dest->id,
            'cargo_type' => 'Electronics',
            'status' => 'CREATED',
            'expected_departure_at' => now(),
            'expected_arrival_at' => now()->addDays(2),
            'estimated_arrival_at' => now()->addDays(2),
        ]);

        Http::fake([
            'api.open-meteo.com/*' => Http::response([
                'current_weather' => ['temperature' => 22.5, 'windspeed' => 10.2, 'weathercode' => 1],
            ], 200),
        ]);

        $this->actingAs($admin)->get('/dashboard')->assertOk();
        $this->actingAs($admin)->get('/tracking')->assertOk();
        $this->actingAs($admin)->get('/exceptions')->assertOk();
        $this->actingAs($admin)->get('/notifications')->assertOk();
        $this->actingAs($admin)->get('/carriers')->assertOk();
        $this->actingAs($admin)->get('/locations')->assertOk();
        $this->actingAs($admin)->get('/audit-logs')->assertOk();
        $this->actingAs($admin)->get("/shipments/{$shipment->id}")->assertOk()->assertSee('22.5°C');

        $this->actingAs($admin)->post('/carriers', [
            'name' => 'Maersk',
            'code' => 'MAERSK',
            'country' => 'Denmark',
        ])->assertRedirect('/carriers');

        $this->assertDatabaseHas('carriers', ['code' => 'MAERSK']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'CREATED_CARRIER']);
    }

    public function test_customer_cannot_access_admin_management_pages(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)->get('/carriers')->assertForbidden();
        $this->actingAs($customer)->get('/locations')->assertForbidden();
        $this->actingAs($customer)->get('/audit-logs')->assertForbidden();
        $this->actingAs($customer)->get('/tracking')->assertOk();
        $this->actingAs($customer)->get('/exceptions')->assertOk();
        $this->actingAs($customer)->get('/notifications')->assertOk();
    }

    public function test_api_register_and_shipment_endpoints_work_with_rbac(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'API Customer',
            'email' => 'apicust@cargotrace.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertCreated()->assertJsonStructure(['token', 'user']);

        $token = $response->json('token');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/carriers')
            ->assertOk();

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/carriers', [
                'name' => 'Unauthorized Carrier',
                'code' => 'UNAUTH',
                'country' => 'ID',
            ])
            ->assertForbidden();
    }

    public function test_notifications_mark_as_read(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $notif = Notification::create([
            'user_id' => $customer->id,
            'title' => 'Test Alert',
            'message' => 'Hello',
            'type' => 'INFO',
        ]);

        $this->actingAs($customer)
            ->patch("/notifications/{$notif->id}/read")
            ->assertRedirect();

        $this->assertNotNull($notif->fresh()->read_at);
    }
}
