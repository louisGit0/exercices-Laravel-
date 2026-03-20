<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = [
            ['id' => 1, 'title' => 'Premier article', 'excerpt' => 'Lorem ipsum...'],
            ['id' => 2, 'title' => 'Deuxième article', 'excerpt' => 'Dolor sit amet...'],
            ['id' => 3, 'title' => 'Troisième article', 'excerpt' => 'Consectetur...'],
        ];

        $html = '<h1>Articles</h1>';
        $html .= '<a href="' . route('articles.create') . '">Nouvelle article</a>';
        $html .= '<ul>';

        foreach ($articles as $article) {
            $url = route('articles.show', $article['id']);
            $html .= "<li><a href='{$url}'>{$article['title']}</a> - {$article['excerpt']}</li>";
        }

        $html .= '</ul>';
        $html .= '<a href="' . route('home') . '">Retour</a>';
        return $html;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return '<h1>Nouvel article</h1>
                <form method="POST" action="' . route('articles.store') . '">
                    <input type="hidden" name="_token" value="' . csrf_token() . '">
                    <p>
                        <label>Titre :</label><br>
                        <input type="text" name="title" required>
                    </p>
                    <p>
                        <label>Contenu :</label><br>
                        <textarea name="content" rows="5" required></textarea>
                    </p>
                    <button type="submit">Créer</button>
                </form>
                <a href="' . route('articles.index') . '">Retour</a>';
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $title =$request->input('title');
        $content = $request->input('content');
        //dd($content);
        return redirect()
            ->route('articles.index')
            ->with('success', "Article '{$title}' créé.");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $article = $id;
        return "<h1>Article #{$article}</h1>
                <p>Contenu de l'article...</p>
                <div>
                    <a href='" . route('articles.edit', $article) . "'>Modifier</a> |
                    <a href='" . route('articles.index') . "'>Retour</a>
                </div>";
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $article = $id;
        return "<h1>Modifier l'article #{$article}</h1>
                <form method='POST' action='" . route('articles.update', $article) . "'>
                    <input type='hidden' name='_token' value='" . csrf_token() . "'>
                    <input type='hidden' name='_method' value='PUT'>
                    <p>
                        <label>Titre :</label><br>
                        <input type='text' name='title' value='Titre article {$article}' required>
                    </p>
                    <p>
                        <label>Contenu :</label><br>
                        <textarea name='content' rows='5' required>Contenu existant...</textarea>
                    </p>
                    <button type='submit'>Mettre à jour</button>
                </form>
                <a href='" . route('articles.show', $article) . "'>Annuler</a>";
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        return redirect()
            ->route('articles.index')
            ->with('success', "Article '{$id}' mis à jour.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        return redirect()
            ->route('articles.index')
            ->with('success', "Article '{$id}' supprimé.");
    }
}
