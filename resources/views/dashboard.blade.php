@extends('layouts.app')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="row">
                        <div class="col-12">
                            <h2 class="h3 mb-4">Dashboard</h2>
                            <p class="mb-4">Welcome, {{ Auth::user()->name }}! Here's your task overview:</p>
                        </div>
                    </div>

                    <!-- Quick Stats -->
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="card-title">Total Tasks</h5>
                                            <h3 class="mb-0">{{ Auth::user()->tasks->count() }}</h3>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-tasks fa-2x opacity-75"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="card-title">Pending</h5>
                                            <h3 class="mb-0">{{ Auth::user()->tasks->where('status', 'Pending')->count() }}</h3>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-clock fa-2x opacity-75"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="card-title">In Progress</h5>
                                            <h3 class="mb-0">{{ Auth::user()->tasks->where('status', 'In Progress')->count() }}</h3>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-spinner fa-2x opacity-75"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="card-title">Completed</h5>
                                            <h3 class="mb-0">{{ Auth::user()->tasks->where('status', 'Completed')->count() }}</h3>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-check-circle fa-2x opacity-75"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Tasks -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">Recent Tasks</h5>
                                    <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-outline-primary">View All Tasks</a>
                                </div>
                                <div class="card-body">
                                    @if(Auth::user()->tasks->take(5)->isEmpty())
                                        <div class="text-center py-4">
                                            <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">No tasks assigned yet.</p>
                                            <a href="{{ route('tasks.create') }}" class="btn btn-primary">Create Your First Task</a>
                                        </div>
                                    @else
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Title</th>
                                                        <th>Status</th>
                                                        <th>Created</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach(Auth::user()->tasks->sortByDesc('created_at')->take(5) as $task)
                                                        <tr>
                                                            <td>
                                                                <strong>{{ $task->title }}</strong>
                                                                <br>
                                                                <small class="text-muted">{{ Str::limit($task->description, 50) }}</small>
                                                            </td>
                                                            <td>
                                                                <span class="badge 
                                                                    @if($task->status === 'Pending') bg-warning
                                                                    @elseif($task->status === 'In Progress') bg-info
                                                                    @else bg-success
                                                                    @endif">
                                                                    {{ $task->status }}
                                                                </span>
                                                            </td>
                                                            <td>{{ $task->created_at->diffForHumans() }}</td>
                                                            <td>
                                                                <div class="btn-group btn-group-sm">
                                                                    <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-outline-primary btn-sm">
                                                                        <i class="fas fa-eye"></i>
                                                                    </a>
                                                                    <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-outline-secondary btn-sm">
                                                                        <i class="fas fa-edit"></i>
                                                                    </a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection