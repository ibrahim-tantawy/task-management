<?php

namespace Tests\Unit;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->artisan('migrate');
        if (!Role::where('name', 'User')->exists()) {
            Role::create(['name' => 'User']);
        }
        if (!Role::where('name', 'Admin')->exists()) {
            Role::create(['name' => 'Admin']);
        }
    }

    public function test_task_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $user->assignRole('User');
        
        $task = Task::factory()->create(['assigned_to' => $user->id]);

        $this->assertInstanceOf(User::class, $task->user);
        $this->assertEquals($user->id, $task->user->id);
    }

    public function test_create_task_requires_validation(): void
    {
        $user = User::factory()->create();
        $user->assignRole('User');

        $response = $this->actingAs($user)->post('/tasks', []);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['title', 'description', 'assigned_to']);
    }

    public function test_authenticated_user_can_create_task(): void
    {
        $user = User::factory()->create();
        $user->assignRole('User');
        
        $assignee = User::factory()->create();
        $assignee->assignRole('User');

        $response = $this->actingAs($user)->post('/tasks', [
            'title' => 'Test Task',
            'description' => 'This is a test task.',
            'assigned_to' => $assignee->id,
            'status' => 'Pending',
        ]);

        $response->assertRedirect('/tasks');
        $response->assertSessionHas('success', 'Task created successfully.');
        
        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Task',
            'assigned_to' => $assignee->id,
            'status' => 'Pending',
        ]);
    }

    public function test_user_can_only_view_assigned_tasks(): void
    {
        $user1 = User::factory()->create();
        $user1->assignRole('User');
        
        $user2 = User::factory()->create();
        $user2->assignRole('User');
        $task1 = Task::factory()->create(['assigned_to' => $user1->id]);
        $task2 = Task::factory()->create(['assigned_to' => $user2->id]);

        $response = $this->actingAs($user1)->get('/tasks');
        $response->assertStatus(200);
        $response->assertSee($task1->title);
        $response->assertDontSee($task2->title);
    }

    public function test_admin_can_view_any_task(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        
        $user = User::factory()->create();
        $user->assignRole('User');
        $task = Task::factory()->create(['assigned_to' => $user->id]);

        $response = $this->actingAs($admin)->get("/tasks/{$task->id}");
        $response->assertStatus(200);
        $response->assertSee($task->title);
    }

    public function test_user_cannot_view_unassigned_task(): void
    {
        $user1 = User::factory()->create();
        $user1->assignRole('User');
        
        $user2 = User::factory()->create();
        $user2->assignRole('User');

        $task = Task::factory()->create(['assigned_to' => $user2->id]);

        $response = $this->actingAs($user1)->get("/tasks/{$task->id}");
        $response->assertStatus(403);
    }
}