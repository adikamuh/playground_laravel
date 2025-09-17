@extends('layouts.app')

@section('title', isset($task) ? 'Edit Task' : 'Create Task')

@section('content')
    <h1 class="text-2xl font-bold mb-4">{{ isset($task) ? 'Edit Task' : 'Create Task' }}</h1>
    <form method="POST" action="{{ isset($task) ? route('tasks.update', ['task' => $task->id]) : route('tasks.store') }}">
        @csrf
        @isset($task)
            @method('PUT')
        @endisset
        <div class="mb-4">
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" @class(['border-red-500' => $errors->has('title')])
                value="{{ $task->title ?? old('title') }}">
            @error('title')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-4">
            <label for="description">Description:</label>
            <textarea id="description" name="description" @class(['border-red-500' => $errors->has('description')])>{{ $task->description ?? old('description') }}</textarea>
            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-4">
            <label for="long_description">Long Description:</label>
            <textarea rows="5" id="long_description" name="long_description" @class(['border-red-500' => $errors->has('long_description')])>{{ $task->long_description ?? old('long_description') }}</textarea>
            @error('long_description')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <button class="btn mt-4" type="submit">{{ isset($task) ? 'Update Task' : 'Create Task' }}</button>
    </form>
@endsection