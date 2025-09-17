@extends('layouts.app')
@section('content')
    <h1 class="font-bold text-2xl mb-4">{{ $task->title }}</h1>
    <div class="mb-4">
        <a class="link" href="{{ route('tasks.index') }}">Back to Task List</a>
    </div>
    {{-- <p>Task ID: {{ $task->id }}</p> --}}
    <p class="mb-4 text-slate-700">{{ $task->description }}</p>
    @if ($task->long_description)
        <p class="mb-4 text-slate-700">{{ $task->long_description }}</p>
    @endif
    <p class="mb-4 text-sm text-slate-500">Created {{ $task->created_at->diffForHumans() }} |
        Updated {{ $task->updated_at->diffForHumans() }}</p>

    <div class="flex gap-2 mb-4">
        <a href="{{ route('tasks.edit', ['task' => $task->id]) }}" class="btn">Edit</a>
        <form action="{{ route('tasks.toggle', ['task' => $task]) }}" method="POST">
            @csrf
            @method('PUT')
            <button type="submit" class="btn">{{ $task->is_completed ? 'Mark as Incomplete' : 'Mark as Complete' }}</button>
        </form>
        <form action="{{ route('tasks.destroy', ['task' => $task->id]) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn">Delete Task</button>
        </form>
    </div>
@endsection