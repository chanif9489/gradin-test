<?php

namespace Tests\Feature;

use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CourierIndexTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_paginate_couriers()
    {
        Courier::factory()->count(15)->create();

        $response = $this->getJson('/api/couriers');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data',
                'links',
                'meta',
            ]);
    }

    /** @test */
    public function it_can_search_courier_by_name()
    {
        Courier::factory()->create(['name' => 'Budiono Hadi Agung']);
        Courier::factory()->create(['name' => 'Andi Saputra']);

        $response = $this->getJson('/api/couriers?search=budi+agung');

        $response->assertJsonCount(1, 'data')
            ->assertJsonFragment(['name' => 'Budiono Hadi Agung']);
    }

    /** @test */
    public function it_can_filter_courier_by_level()
    {
        Courier::factory()->create(['level' => 2]);
        Courier::factory()->create(['level' => 3]);
        Courier::factory()->create(['level' => 1]);

        $response = $this->getJson('/api/couriers?level=2,3');

        $response->assertJsonCount(2, 'data');
    }

    /** @test */
    public function it_can_sort_by_joined_at()
    {
        Courier::factory()->create(['joined_at' => now()->subDays(5)]);
        Courier::factory()->create(['joined_at' => now()]);

        $response = $this->getJson('/api/couriers?sort=joined_at');

        $dates = array_column($response->json('data'), 'joined_at');

        $this->assertTrue($dates[0] >= $dates[1]);
    }
}
