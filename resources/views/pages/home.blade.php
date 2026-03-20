@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <h1>Bienvenue sur le Blog</h1>
            <p class="lead">Un blog créé avec Laravel pour apprendre le framwork</p>
            <a href="{{ route('articles.index') }}" class="btn btn-primary">
                Voir les articles
            </a>
        </div>
    </div>
@endsection

