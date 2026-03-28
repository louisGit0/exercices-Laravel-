@extends('layouts.app')

@section('content')
    <h1>Liste des tâches</h1>
    @forelse($tasks as $task)
        <li>{{ $task }}</li>
    @empty
        <p>Aucune tâche</p>
    @endforelse
@endsection
