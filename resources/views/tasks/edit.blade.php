@extends('layouts.app')

@section('content')
    <h1>Edit Task</h1>
    <form method="POST" action="{{ route('tasks.update', $task->id) }}">
        @csrf
        @method('PUT')
        <label>Title: <input type="text" name="title" value="{{ $task->title }}" required></label><br>
        <label>Description: <textarea name="description" required>{{ $task->description }}</textarea></label><br>
        <label>Status:
            <select name="status">
                <option value="Pending" {{ $task->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="In Progress" {{ $task->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                <option value="Completed" {{ $task->status == 'Completed' ? 'selected' : '' }}>Completed</option>
            </select>
        </label><br>
        <label>Assign To:
            <select name="assigned_to" required>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $task->assigned_to == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                @endforeach
            </select>
        </label><br>
        <button type="submit">Update</button>
    </form>
@endsection