<?php

namespace Tests\Feature;

use App\Models\Todo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_todo_can_be_created(): void
    {
        $response = $this->post('/todos', [
            'title' => 'Belajar Continuous Integration',
        ]);

        $response->assertRedirect('/todos');

        $this->assertDatabaseHas('todos', [
            'title' => 'Belajar Continuous Integration',
        ]);
    }

    public function test_a_todo_requires_a_title(): void
    {
        $response = $this->post('/todos', ['title' => '']);

        $response->assertSessionHasErrors('title');
    }

    public function test_todos_are_split_into_pages_of_fifty(): void
    {
        Todo::factory()->count(60)->create();

        $this->get('/todos')->assertOk()
            ->assertViewHas('todos', fn ($todos) => $todos->count() === 50);
        $this->get('/todos?page=2')->assertOk()
            ->assertViewHas('todos', fn ($todos) => $todos->count() === 10);
    }

    public function test_updating_a_todo_returns_to_the_same_page(): void
    {
        $todo = Todo::factory()->create(['is_done' => false]);

        $this->from('/todos?page=2')->patch("/todos/{$todo->id}")
            ->assertRedirect('/todos?page=2');

        $this->assertTrue($todo->fresh()->is_done);
    }
}
