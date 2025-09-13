<?php

namespace Tests\Unit;

use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssignedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'User']);
        Role::create(['name' => 'Admin']);
    }

    public function test_user_receives_notification_when_task_assigned(): void
    {
        Notification::fake();
        $assigner = User::factory()->create();
        $assigner->assignRole('User');
        
        $assignee = User::factory()->create();
        $assignee->assignRole('User');

        $response = $this->actingAs($assigner)->post('/tasks', [
            'title' => 'Test Task',
            'description' => 'This is a test task.',
            'assigned_to' => $assignee->id,
            'status' => 'Pending',
        ]);

        Notification::assertSentTo(
            $assignee,
            TaskAssignedNotification::class,
            function ($notification) {
                return $notification->task->title === 'Test Task';
            }
        );

        $response->assertRedirect('/tasks');
    }

    public function test_user_does_not_receive_notification_when_self_assigned(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $user->assignRole('User');

        $this->actingAs($user)->post('/tasks', [
            'title' => 'Self Assigned Task',
            'description' => 'This task is assigned to myself.',
            'assigned_to' => $user->id,
            'status' => 'Pending',
        ]);

        Notification::assertNotSentTo($user, TaskAssignedNotification::class);
    }

    public function test_notification_contains_correct_data(): void
    {
        $assigner = User::factory()->create(['name' => 'John Assigner']);
        $assignee = User::factory()->create(['name' => 'Jane Assignee']);

        $task = Task::factory()->create([
            'title' => 'Important Task',
            'description' => 'This is very important',
            'assigned_to' => $assignee->id,
            'status' => 'Pending'
        ]);

        $notification = new TaskAssignedNotification($task, $assigner);
        $databaseData = $notification->toDatabase($assignee);
        
        $this->assertEquals($task->id, $databaseData['task_id']);
        $this->assertEquals('Important Task', $databaseData['task_title']);
        $this->assertEquals('John Assigner', $databaseData['assigned_by']);
        $this->assertStringContainsString('Important Task', $databaseData['message']);

        $mailMessage = $notification->toMail($assignee);
        $this->assertStringContainsString('Important Task', $mailMessage->subject);
        $this->assertStringContainsString('Jane Assignee', $mailMessage->greeting);
    }

    public function test_notification_when_task_reassigned(): void
    {
        Notification::fake();

        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        
        $user1 = User::factory()->create();
        $user1->assignRole('User');
        
        $user2 = User::factory()->create();
        $user2->assignRole('User');

        $task = Task::factory()->create(['assigned_to' => $user1->id]);

        $this->actingAs($admin)->put("/tasks/{$task->id}", [
            'title' => $task->title,
            'description' => $task->description,
            'status' => $task->status,
            'assigned_to' => $user2->id,
        ]);

        Notification::assertSentTo(
            $user2,
            TaskAssignedNotification::class
        );

        Notification::assertNotSentTo($user1, TaskAssignedNotification::class);
    }
}