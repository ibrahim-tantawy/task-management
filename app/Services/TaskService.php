<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssignedNotification;
use App\Repositories\TaskRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class TaskService
{
    public function __construct(protected TaskRepositoryInterface $taskRepository)
    {
    }

    public function getUserTasks()
    {
        return $this->taskRepository->getUserTasks(Auth::id());
    }

    public function createTask(array $data): Task
    {
        $task = $this->taskRepository->create($data);

        $assignedUser = User::find($data['assigned_to']);
        if ($assignedUser && $assignedUser->id !== Auth::id()) {
            $assignedUser->notify(new TaskAssignedNotification($task, Auth::user()));
        }

        return $task;
    }

    public function getTaskById(int $id): ?Task
    {
        $task = $this->taskRepository->find($id);
        if ($task && ($task->assigned_to === Auth::id() || Auth::user()->hasRole('Admin'))) {
            return $task;
        }
        return null;
    }

    public function updateTask(int $id, array $data): bool
    {
        $task = $this->getTaskById($id);
        if (!$task) {
            return false;
        }

        $oldAssignedTo = $task->assigned_to;
        $updated = $this->taskRepository->update($task, $data);

        if ($updated) {
            if (isset($data['assigned_to']) && $oldAssignedTo != $data['assigned_to']) {
                $newAssignee = User::find($data['assigned_to']);
                if ($newAssignee && $newAssignee->id !== Auth::id()) {
                    $task->refresh();
                    $newAssignee->notify(new TaskAssignedNotification($task, Auth::user()));
                }
            }
        }

        return $updated;
    }

    public function deleteTask(int $id): bool
    {
        $task = $this->getTaskById($id);
        if (!$task) {
            return false;
        }
        return $this->taskRepository->delete($task);
    }
}