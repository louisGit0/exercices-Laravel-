@extends('layouts.app')

@section('title', 'Modifier : ' . $article->title)

@section('content')
    <div class="my-4">
        <h1>Modifier l'article</h1>

        <form action="{{ route('articles.update', $article->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="title" class="form-label">Titre</label>
                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title', $article->title) }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="body" class="form-label">Contenu</label>
                <textarea name="body" id="body" rows="6"
                    class="form-control @error('body') is-invalid @enderror" required>{{ old('body', $article->body) }}</textarea>
                @error('body')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tags</label><br>
                @foreach($tags as $tag)
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="tags[]"
                            id="tag_{{ $tag->id }}" value="{{ $tag->id }}"
                            {{ $article->tags->contains($tag->id) ? 'checked' : '' }}>
                        <label class="form-check-label" for="tag_{{ $tag->id }}">{{ $tag->name }}</label>
                    </div>
                @endforeach
            </div>

            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="{{ route('articles.show', $article->id) }}" class="btn btn-outline-secondary">Retour</a>
        </form>
    </div>
@endsection
