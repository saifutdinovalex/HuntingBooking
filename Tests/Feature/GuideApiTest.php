<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Guide;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuideApiTest extends TestCase
{
    use RefreshDatabase;

    public function testCanGetActiveGuides(): void
    {
        Guide::factory()->create(['is_active' => true]);
        Guide::factory()->create(['is_active' => false]);

        $response = $this->getJson('/api/guides');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function testCanFilterGuidesByMinExperience(): void
    {
        Guide::factory()->create(['experience_years' => 5, 'is_active' => true, 'name' => 'Guide A']);
        Guide::factory()->create(['experience_years' => 2, 'is_active' => true, 'name' => 'Guide B']);
        Guide::factory()->create(['experience_years' => 8, 'is_active' => true, 'name' => 'Guide C']);

        $response = $this->getJson('/api/guides?min_experience=3');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data')
            ->assertJsonFragment(['experience_years' => 5])
            ->assertJsonFragment(['experience_years' => 8])
            ->assertJsonMissing(['experience_years' => 2]);
    }

    public function testCanFilterGuidesByMaxExperience(): void
    {
        Guide::factory()->create(['experience_years' => 5, 'is_active' => true]);
        Guide::factory()->create(['experience_years' => 2, 'is_active' => true]);
        Guide::factory()->create(['experience_years' => 8, 'is_active' => true]);

        $response = $this->getJson('/api/guides?max_experience=5');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data'); // 2 and 5 years
    }

    public function testCanFilterGuidesByExperienceRange(): void
    {
        Guide::factory()->create(['experience_years' => 3, 'is_active' => true]);
        Guide::factory()->create(['experience_years' => 7, 'is_active' => true]);
        Guide::factory()->create(['experience_years' => 10, 'is_active' => true]);

        $response = $this->getJson('/api/guides?min_experience=4&max_experience=8');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment(['experience_years' => 7]);
    }

    public function testReturnsEmptyWhenNoActiveGuides(): void
    {
        Guide::factory()->create(['is_active' => false]);

        $response = $this->getJson('/api/guides');

        $response->assertStatus(200)
            ->assertJsonCount(0, 'data');
    }

    public function testReturnsEmptyWhenNoGuidesMeetMinExperience(): void
    {
        Guide::factory()->create(['experience_years' => 2, 'is_active' => true]);
        Guide::factory()->create(['experience_years' => 1, 'is_active' => true]);

        $response = $this->getJson('/api/guides?min_experience=5');

        $response->assertStatus(200)
            ->assertJsonCount(0, 'data');
    }

    public function testValidatesMinExperienceParameter(): void
    {
        $response = $this->getJson('/api/guides?min_experience=invalid');

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['min_experience']);
    }

    public function testValidatesMinExperienceRange(): void
    {
        $response = $this->getJson('/api/guides?min_experience=-1');

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['min_experience']);

        $response = $this->getJson('/api/guides?min_experience=100');

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['min_experience']);
    }

    public function testHandlesNullMinExperience(): void
    {
        Guide::factory()->create(['experience_years' => 2, 'is_active' => true]);
        Guide::factory()->create(['experience_years' => 5, 'is_active' => true]);

        $response = $this->getJson('/api/guides?min_experience=');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data');
    }

    public function testReturnsGuidesInCorrectOrder(): void
    {
        Guide::factory()->create(['name' => 'John', 'experience_years' => 3, 'is_active' => true]);
        Guide::factory()->create(['name' => 'Alice', 'experience_years' => 5, 'is_active' => true]);
        Guide::factory()->create(['name' => 'Bob', 'experience_years' => 5, 'is_active' => true]);

        $response = $this->getJson('/api/guides');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');

        $guides = $response->json('data');
        
        $this->assertEquals('Alice', $guides[0]['name']);
        $this->assertEquals('Bob', $guides[1]['name']);  
        $this->assertEquals('John', $guides[2]['name']);
    }

    public function testCanSearchGuidesByName(): void
    {
        Guide::factory()->create(['name' => 'John Doe', 'is_active' => true]);
        Guide::factory()->create(['name' => 'Jane Smith', 'is_active' => true]);
        Guide::factory()->create(['name' => 'Bob Johnson', 'is_active' => true]);

        $response = $this->getJson('/api/guides?search=John');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data')
            ->assertJsonFragment(['name' => 'John Doe'])
            ->assertJsonFragment(['name' => 'Bob Johnson']);
    }

    public function testCanPaginateResults(): void
    {
        Guide::factory()->count(20)->create(['is_active' => true]);

        $response = $this->getJson('/api/guides?per_page=5');

        $response->assertStatus(200)
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('meta.per_page', 5)
            ->assertJsonPath('meta.total', 20);
    }
}