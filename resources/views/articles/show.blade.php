@extends('layouts.app')

@section('title', $article->title)

@section('content')
    <div class="my-4">
        <h1>{{ $article->title }}</h1>
        <p class="text-muted">Par {{ $article->user->name }}</p>

        <div class="mb-3">
            @foreach($article->tags as $tag)
                <span class="badge bg-secondary">{{ $tag->name }}</span>
            @endforeach
        </div>

        <p>{{ $article->body }}</p>

        <div class="mb-4">
            <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-outline-primary">Modifier</a>
            <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary">Retour à la liste</a>
        </div>

        <h3>Commentaires ({{ $article->comments->count() }})</h3>
        @forelse($article->comments as $comment)
            <div class="card mb-2">
                <div class="card-body">
                    <strong>{{ $comment->user->name }}</strong>
                    <p class="mb-0">{{ $comment->body }}</p>
                </div>
            </div>
        @empty
            <p class="text-muted">Aucun commentaire.</p>
        @endforelse
    </div>
@endsection
