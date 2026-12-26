<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_view_update_and_delete_task(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('tasks.store'), [
                'title' => 'Write portfolio tests',
                'description' => 'Add feature tests for TaskController.',
                'due_date' => '2026-12-31',
            ])
            ->assertRedirect(route('tasks.index'));

        $task = Task::first();
        $this->assertNotNull($task);
        $this->assertSame($user->id, $task->user_id);

        $this->actingAs($user)
            ->get(route('tasks.index'))
            ->assertOk()
            ->assertSee('Write portfolio tests');

        $this->actingAs($user)
            ->put(route('tasks.update', $task), [
                'title' => 'Updated task',
                'description' => 'Completed description.',
                'due_date' => '2026-12-31',
                'status' => 'completed',
            ])
            ->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated task',
            'status' => 'completed',
        ]);

        $this->actingAs($user)
            ->delete(route('tasks.destroy', $task))
            ->assertRedirect(route('tasks.index'));

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_user_cannot_modify_another_users_task(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $task = Task::create([
            'user_id' => $owner->id,
            'title' => 'Private task',
            'description' => 'Owned by owner',
            'due_date' => '2026-12-31',
            'status' => 'pending',
        ]);

        $this->actingAs($other)
            ->put(route('tasks.update', $task), [
                'title' => 'Hijacked',
                'description' => 'Nope',
                'due_date' => '2026-12-31',
                'status' => 'completed',
            ])
            ->assertForbidden();

        $this->actingAs($other)
            ->delete(route('tasks.destroy', $task))
            ->assertForbidden();
    }
}
