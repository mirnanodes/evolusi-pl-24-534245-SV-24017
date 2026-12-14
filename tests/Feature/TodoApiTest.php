<?php

namespace Tests\Feature;

use App\Models\Todo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_returns_todos_as_json(): void
    {
        Todo::create(['title' => 'Hubungkan Vue ke Laravel']);

        $response = $this->getJson('/api/todos');

        $response->assertOk()
            ->assertJsonPath('data.0.title', 'Hubungkan Vue ke Laravel')
            ->assertJsonPath('data.0.is_done', false);
    }

    public function test_api_allows_requests_from_vue_dev_server(): void
    {
        $response = $this->getJson('/api/todos', ['Origin' => 'http://localhost:5173']);

        $response->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', '*');
    }
}
