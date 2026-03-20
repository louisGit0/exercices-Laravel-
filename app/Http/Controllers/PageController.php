<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home() {
        return view('pages.home');
        return '<h1>Bienvenu sur le Blog</h1>
            <nav>
                <a href="' . route('about.page') . '">A propos</a>|
                <a href="' . route('contact.page') . '">Contact</a>|
                <a href="' . route('articles.index') . '">Articles</a>
            </nav>
        ';
    }

    public function about()
    {
        return view('pages.about');
        return '<h1>A propos</h1>
                <p>Blog créé avec laravel.</p>
                <a href="' . route('home') . '">Retour</a>';
    }

    public function contact(Request $request)
    {
        $sujet = $request->query('sujet', 'Général');
        return view('pages.contact', ['sujet' => $sujet]);
        return "<h1>Contact</h1>
                <p>Sujet : <strong>{$sujet}</strong></p>
                <p>Essayer : <a href='" . route('contact.page') . "?sujet=partenariat'>?sujet=partenariat</a></p>
                <a href='" . route('home') . "'>Retour</a>";
    }
}
