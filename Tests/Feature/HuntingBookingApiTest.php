<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Guide;
use App\Models\HuntingBooking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HuntingBookingApiTest extends TestCase
{
    use RefreshDatabase;

    public function testCanCreateBooking(): void
    {
        $guide = Guide::factory()->create();

        $response = $this->postJson('/api/bookings', [
            'tour_name' => 'Elk Hunting',
            'hunter_name' => 'John Doe',
            'guide_id' => $guide->id,
            'date' => now()->addDays(5)->format('Y-m-d'),
            'participants_count' => 3,
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment(['tour_name' => 'Elk Hunting'])
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'tour_name', 
                    'hunter_name',
                    'guide_id',
                    'date',
                    'participants_count',
                    'created_at'
                ]
            ]);
    }

    public function testCannotCreateBookingWithDuplicateGuideDate(): void
    {
        $guide = Guide::factory()->create();
        HuntingBooking::factory()->create([
            'guide_id' => $guide->id,
            'date' => now()->addDays(5)->format('Y-m-d'),
        ]);

        $response = $this->postJson('/api/bookings', [
            'tour_name' => 'Elk Hunting',
            'hunter_name' => 'John Doe',
            'guide_id' => $guide->id,
            'date' => now()->addDays(5)->format('Y-m-d'),
            'participants_count' => 3,
        ]);

        $response->assertStatus(422)
            ->assertJsonFragment(['message' => 'Guide is already booked for this date']);
    }

    public function testCannotCreateBookingWithTooManyParticipants(): void
    {
        $guide = Guide::factory()->create();

        $response = $this->postJson('/api/bookings', [
            'tour_name' => 'Elk Hunting',
            'hunter_name' => 'John Doe',
            'guide_id' => $guide->id,
            'date' => now()->addDays(5)->format('Y-m-d'),
            'participants_count' => 15,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['participants_count']);
    }

    public function testCannotCreateBookingWithInactiveGuide(): void
    {
        $guide = Guide::factory()->create(['is_active' => false]);

        $response = $this->postJson('/api/bookings', [
            'tour_name' => 'Elk Hunting',
            'hunter_name' => 'John Doe',
            'guide_id' => $guide->id,
            'date' => now()->addDays(5)->format('Y-m-d'),
            'participants_count' => 3,
        ]);

        $response->assertStatus(422)
            ->assertJsonFragment(['message' => 'Selected guide is not available']);
    }

    public function testCannotCreateBookingWithPastDate(): void
    {
        $guide = Guide::factory()->create();

        $response = $this->postJson('/api/bookings', [
            'tour_name' => 'Elk Hunting',
            'hunter_name' => 'John Doe',
            'guide_id' => $guide->id,
            'date' => now()->subDays(5)->format('Y-m-d'),
            'participants_count' => 3,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['date']);
    }

    public function testCannotCreateBookingWithNonExistentGuide(): void
    {
        $response = $this->postJson('/api/bookings', [
            'tour_name' => 'Elk Hunting',
            'hunter_name' => 'John Doe',
            'guide_id' => 999,
            'date' => now()->addDays(5)->format('Y-m-d'),
            'participants_count' => 3,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['guide_id']);
    }

    public function testCanUpdateBookingWithoutConflict(): void
    {
        $guide = Guide::factory()->create();
        $booking = HuntingBooking::factory()->create([
            'guide_id' => $guide->id,
            'date' => now()->addDays(5)->format('Y-m-d'),
        ]);

        $booking->tour_name = 'Updated Tour';
        $this->assertTrue($booking->isGuideAvailable());
    }
}