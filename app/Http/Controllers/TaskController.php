<?php

namespace App\Http\Controllers;

use App\Services\TaskService;
use App\Models\User;
use App\Http\Requests\TaskRequest;

class TaskController extends Controller
{
    public function __construct(protected TaskService $taskService)
    {
    }

    public function index()
    {
        $tasks = $this->taskService->getUserTasks();
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        $users = User::all();
        return view('tasks.create', compact('users'));
    }

    public function store(TaskRequest $request)
    {
        $this->taskService->createTask($request->validated());
        return redirect('/tasks')->with('success', 'Task created successfully.');
    }

    public function show($id)
    {
        $task = $this->taskService->getTaskById($id);
        if (!$task) {
            abort(403, 'Unauthorized action.');
        }
        return view('tasks.show', compact('task'));
    }

    public function edit($id)
    {
        $task = $this->taskService->getTaskById($id);
        if (!$task) {
            abort(403, 'Unauthorized action.');
        }
        $users = User::all();
        return view('tasks.edit', compact('task', 'users'));
    }

    public function update(TaskRequest $request, $id)
    {
        $updated = $this->taskService->updateTask($id, $request->validated());
        if (!$updated) {
            abort(403, 'Unauthorized action.');
        }
        return redirect('/tasks')->with('success', 'Task updated successfully.');
    }

    public function destroy($id)
    {
        $deleted = $this->taskService->deleteTask($id);
        if (!$deleted) {
            abort(403, 'Unauthorized action.');
        }
        return redirect('/tasks')->with('success', 'Task deleted successfully.');
    }
}