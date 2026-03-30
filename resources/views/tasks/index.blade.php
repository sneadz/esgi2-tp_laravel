@extends('layouts.app')

@section('title', 'Liste des tâches')

@section('content')
    <h1>Liste des tâches</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('tasks.store') }}" method="POST" class="mb-4">
        @csrf
        <div class="input-group">
            <input type="text" name="title" class="form-control" placeholder="Nouvelle tâche..." required>
            <button type="submit" class="btn btn-primary">Ajouter</button>
        </div>
        @error('title')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
    </form>

    <ul class="list-group">
        @forelse ($tasks as $task)
            <li class="list-group-item">{{ $task->title }}</li>
        @empty
            <li class="list-group-item text-muted">Aucune tâche</li>
        @endforelse
    </ul>
@endsection
