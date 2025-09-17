@extends('layouts.app')
@section('content')
    <h1 class="font-bold text-2xl mb-4">Task List</h1>

    <nav class="mb-4">
        <a href="{{ route('tasks.create') }}" class="link">Create New Task</a>
    </nav>

    <ul>
        @foreach ($tasks as $task)
            <li>
                <a @class([
                    'font-medium text-gray-700',
                    'line-through' => $task->is_completed,
                ])
                    href="{{ route('tasks.show', ['task' => $task->id]) }}">{{ $task->title }}</a>
            </li>
        @endforeach
    </ul>

    @if ($tasks->hasPages())
        <div class="mt-4">
            {{ $tasks->links() }}
        </div>
    @endif
@endsection