@extends('layouts.app')

@section('title', 'Liste des articles')

@section('content')
    <div class="d-flex justify-content-between align-items-center my-4">
        <h1>Articles</h1>
        <a href="{{ route('articles.create') }}" class="btn btn-primary">Nouvel article</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @foreach($articles as $article)
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">
                    <a href="{{ route('articles.show', $article->id) }}">{{ $article->title }}</a>
                </h5>
                <p class="text-muted mb-1">Par {{ $article->user->name }}</p>
                <div class="mb-2">
                    @foreach($article->tags as $tag)
                        <span class="badge bg-secondary">{{ $tag->name }}</span>
                    @endforeach
                </div>
                <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                <form action="{{ route('articles.destroy', $article->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"
                        onclick="return confirm('Supprimer cet article ?')">Supprimer</button>
                </form>
            </div>
        </div>
    @endforeach
@endsection
