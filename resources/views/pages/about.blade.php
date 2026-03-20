@extends('layouts.app')

@section('title', 'À propos')

@section('content',)
    <div class="row">
        <div class="col-lg-8">
            <h1>À propos de ce blog</h1>
            <p class="lead">Ce blog a été créé pour apprendre le framework Laravel et partager des articles sur le développement web.</p>
            <p>Vous y trouverez des tutoriels, des astuces et des ressources pour vous aider à progresser dans votre apprentissage de Laravel et du développement web en général.</p>
            <a href="{{ route('articles.index') }}" class="btn btn-primary">
                Voir les articles
            </a>
        </div>
    </div>
@endsection


