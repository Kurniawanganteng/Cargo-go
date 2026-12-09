<?php

namespace Tests\Feature;

use App\Enums\CarrierType;
use App\Enums\ShipmentStatus;
use App\Enums\UserRole;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $operator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => UserRole::ADMIN]);
        $this->operator = User::factory()->create(['role' => UserRole::OPERATOR]);
    }

    public function test_admin_can_create_edit_and_delete_users(): void
    {
        // Create page & store
        $this->actingAs($this->admin)->get(route('users.create'))->assertStatus(200);

        $createRes = $this->actingAs($this->admin)->post(route('users.store'), [
            'name' => 'New Maritime Operator',
            'email' => 'newop@cargotrace.com',
            'role' => UserRole::OPERATOR->value,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $createRes->assertRedirect(route('users.index'));

        $created = User::where('email', 'newop@cargotrace.com')->firstOrFail();
        $this->assertEquals(UserRole::OPERATOR, $created->role);

        // Edit page & update
        $this->actingAs($this->admin)->get(route('users.edit', $created))->assertStatus(200);

        $updateRes = $this->actingAs($this->admin)->put(route('users.update', $created), [
            'name' => 'Updated Operator Name',
            'email' => 'newop@cargotrace.com',
            'role' => UserRole::CUSTOMER->value,
        ]);
        $updateRes->assertRedirect(route('users.index'));
        $this->assertEquals('Updated Operator Name', $created->fresh()->name);
        $this->assertEquals(UserRole::CUSTOMER, $created->fresh()->role);

        // Delete
        $deleteRes = $this->actingAs($this->admin)->delete(route('users.destroy', $created));
        $deleteRes->assertRedirect(route('users.index'));
        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }

    public function test_admin_cannot_delete_self_and_non_admin_is_forbidden(): void
    {
        $this->actingAs($this->admin)
            ->delete(route('users.destroy', $this->admin))
            ->assertStatus(403);

        $this->actingAs($this->operator)
            ->get(route('users.create'))
            ->assertStatus(403);
    }

    public function test_admin_can_edit_and_safely_delete_carriers(): void
    {
        $unused = Carrier::create([
            'name' => 'Hapag-Lloyd',
            'code' => 'HLCU',
            'type' => CarrierType::SEA,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)->get(route('carriers.edit', $unused))->assertStatus(200);

        $this->actingAs($this->admin)->put(route('carriers.update', $unused), [
            'name' => 'Hapag-Lloyd AG',
            'code' => 'HLCU',
            'type' => CarrierType::SEA->value,
            'is_active' => '0',
        ])->assertRedirect(route('carriers.index'));

        $this->assertEquals('Hapag-Lloyd AG', $unused->fresh()->name);
        $this->assertFalse($unused->fresh()->is_active);

        // Deleting unused carrier succeeds
        $this->actingAs($this->admin)
            ->delete(route('carriers.destroy', $unused))
            ->assertRedirect(route('carriers.index'));
        $this->assertDatabaseMissing('carriers', ['id' => $unused->id]);

        // Deleting carrier in use is safely blocked
        $inUse = Carrier::create(['name' => 'Maersk', 'code' => 'MAEU', 'type' => CarrierType::SEA, 'is_active' => true]);
        $orig = Location::create(['name' => 'SG', 'code' => 'SGSIN', 'city' => 'SG', 'country' => 'SG', 'latitude' => 1.29, 'longitude' => 103.85, 'type' => 'PORT', 'is_active' => true]);
        $dest = Location::create(['name' => 'RTM', 'code' => 'NLRTM', 'city' => 'RTM', 'country' => 'NL', 'latitude' => 51.95, 'longitude' => 4.14, 'type' => 'PORT', 'is_active' => true]);
        $customer = User::factory()->create(['role' => UserRole::CUSTOMER]);

        Shipment::create([
            'shipment_number' => 'CT-ADMIN-CARRIER-1',
            'customer_id' => $customer->id,
            'carrier_id' => $inUse->id,
            'origin_id' => $orig->id,
            'destination_id' => $dest->id,
            'current_status' => ShipmentStatus::CREATED,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('carriers.destroy', $inUse))
            ->assertRedirect(route('carriers.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('carriers', ['id' => $inUse->id]);
    }

    public function test_admin_can_edit_and_safely_delete_locations(): void
    {
        $unused = Location::create([
            'name' => 'Port of Busan',
            'code' => 'KRPUS',
            'city' => 'Busan',
            'country' => 'South Korea',
            'latitude' => 35.1017,
            'longitude' => 129.0403,
            'type' => 'PORT',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)->get(route('locations.edit', $unused))->assertStatus(200);

        $this->actingAs($this->admin)->put(route('locations.update', $unused), [
            'name' => 'Busan New Port',
            'code' => 'KRPUS',
            'city' => 'Busan',
            'country' => 'South Korea',
            'latitude' => 35.0800,
            'longitude' => 128.8300,
            'type' => 'PORT',
            'is_active' => '1',
        ])->assertRedirect(route('locations.index'));

        $this->assertEquals('Busan New Port', $unused->fresh()->name);

        $this->actingAs($this->admin)
            ->delete(route('locations.destroy', $unused))
            ->assertRedirect(route('locations.index'));
        $this->assertDatabaseMissing('locations', ['id' => $unused->id]);
    }
}
