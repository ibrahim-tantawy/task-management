@extends('layouts.app')

@section('content')
    <h1>Task Details</h1>
    <p>Title: {{ $task->title }}</p>
    <p>Description: {{ $task->description }}</p>
    <p>Status: {{ $task->status }}</p>
    <p>Assigned To: {{ $task->user->name }}</p>
@endsection