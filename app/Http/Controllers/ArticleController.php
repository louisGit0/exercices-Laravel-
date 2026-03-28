<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Tag;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with(['user', 'tags'])->get();
        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        $tags = Tag::all();
        return view('articles.create', compact('tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'body'  => 'required',
        ]);

        $article = Article::create([
            'title'   => $request->title,
            'body'    => $request->body,
            'user_id' => 1,
        ]);

        if ($request->has('tags')) {
            $article->tags()->attach($request->tags);
        }

        return redirect()->route('articles.index')->with('success', 'Article créé avec succès.');
    }

    public function show(string $id)
    {
        $article = Article::with(['user', 'comments.user', 'tags'])->findOrFail($id);
        return view('articles.show', compact('article'));
    }

    public function edit(string $id)
    {
        $article = Article::with('tags')->findOrFail($id);
        $tags = Tag::all();
        return view('articles.edit', compact('article', 'tags'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required',
            'body'  => 'required',
        ]);

        $article = Article::findOrFail($id);
        $article->update([
            'title' => $request->title,
            'body'  => $request->body,
        ]);

        $article->tags()->sync($request->tags ?? []);

        return redirect()->route('articles.show', $article->id)->with('success', 'Article mis à jour.');
    }

    public function destroy(string $id)
    {
        $article = Article::findOrFail($id);
        $article->delete();

        return redirect()->route('articles.index')->with('success', 'Article supprimé.');
    }
}
