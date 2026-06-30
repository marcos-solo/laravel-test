<?php

use App\Models\Event;
use App\Models\TicketTier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Permission;

uses(Tests\TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    Permission::create(['name' => 'ticket_tier.view_any', 'guard_name' => 'web']);
    Permission::create(['name' => 'ticket_tier.view', 'guard_name' => 'web']);
    Permission::create(['name' => 'ticket_tier.create', 'guard_name' => 'web']);
    Permission::create(['name' => 'ticket_tier.update', 'guard_name' => 'web']);
    Permission::create(['name' => 'ticket_tier.delete', 'guard_name' => 'web']);
    Permission::create(['name' => 'ticket_tier.publish', 'guard_name' => 'web']);

    $user = User::factory()->create();
    $user->givePermissionTo([
        'ticket_tier.view_any',
        'ticket_tier.view',
        'ticket_tier.create',
        'ticket_tier.update',
        'ticket_tier.delete',
        'ticket_tier.publish',
    ]);

    Sanctum::actingAs($user, [], 'sanctum');
});

test('store creates a ticket tier', function () {
    $event = Event::create(['name' => 'Laravel Live']);

    $response = $this->postJson('/api/ticket-tiers', [
        'event_id' => $event->id,
        'name' => 'Early Bird',
        'price' => '25.00',
        'quantity' => 100,
        'sales_channels' => ['web', 'box_office'],
    ]);

    $response->assertStatus(200);
    $response->assertJsonPath('data.name', 'Early Bird');
    $this->assertDatabaseHas('ticket_tiers', [
        'event_id' => $event->id,
        'name' => 'Early Bird',
    ]);
});

test('name uniqueness is enforced per event', function () {
    $eventA = Event::create(['name' => 'Event A']);
    $eventB = Event::create(['name' => 'Event B']);

    TicketTier::create([
        'event_id' => $eventA->id,
        'name' => 'VIP',
        'price' => '50.00',
        'quantity' => 10,
    ]);

    $response = $this->postJson('/api/ticket-tiers', [
        'event_id' => $eventA->id,
        'name' => 'VIP',
        'price' => '55.00',
        'quantity' => 20,
    ]);

    $response->assertStatus(422);

    $response = $this->postJson('/api/ticket-tiers', [
        'event_id' => $eventB->id,
        'name' => 'VIP',
        'price' => '60.00',
        'quantity' => 30,
    ]);

    $response->assertStatus(200);
});

test('available on channel returns all-channel and matching-channel tiers', function () {
    $event = Event::create(['name' => 'Channel Event']);

    TicketTier::create([
        'event_id' => $event->id,
        'name' => 'All Channels',
        'price' => '10.00',
        'quantity' => 100,
        'sales_channels' => null,
    ]);

    TicketTier::create([
        'event_id' => $event->id,
        'name' => 'Web Only',
        'price' => '20.00',
        'quantity' => 50,
        'sales_channels' => ['web'],
    ]);

    TicketTier::create([
        'event_id' => $event->id,
        'name' => 'Box Office Only',
        'price' => '30.00',
        'quantity' => 50,
        'sales_channels' => ['box_office'],
    ]);

    $response = $this->getJson('/api/ticket-tiers?filter[channel]=web');

    $response->assertStatus(200);
    $response->assertJsonCount(2, 'data');
    $response->assertJsonFragment(['name' => 'All Channels']);
    $response->assertJsonFragment(['name' => 'Web Only']);
    $response->assertJsonMissing(['name' => 'Box Office Only']);
});

test('publish flips is_published to true', function () {
    $event = Event::create(['name' => 'Publish Event']);

    $tier = TicketTier::create([
        'event_id' => $event->id,
        'name' => 'Publishable',
        'price' => '30.00',
        'quantity' => 50,
        'is_published' => false,
    ]);

    $response = $this->postJson("/api/ticket-tiers/{$tier->id}/publish");

    $response->assertStatus(200);
    $this->assertDatabaseHas('ticket_tiers', ['id' => $tier->id, 'is_published' => true]);
});

test('destroy soft deletes the tier', function () {
    $event = Event::create(['name' => 'Soft Delete Event']);

    $tier = TicketTier::create([
        'event_id' => $event->id,
        'name' => 'Disposable',
        'price' => '15.00',
        'quantity' => 20,
    ]);

    $response = $this->deleteJson("/api/ticket-tiers/{$tier->id}");

    $response->assertStatus(200);
    $this->assertSoftDeleted('ticket_tiers', ['id' => $tier->id]);

    $indexResponse = $this->getJson('/api/ticket-tiers');
    $indexResponse->assertStatus(200);
    $indexResponse->assertJsonMissing(['id' => $tier->id]);
});
