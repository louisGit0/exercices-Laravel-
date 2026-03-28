<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/bonjour', function () {
    return '<h1>Bonjour tout le monde </h1><p>Première route Laravel</p>';
});

Route::get('/api-test', function () {
    return [
        'message' => 'Hello from Laravel',
        'version' => app()->version(),
        'timestamp' => now()->toDateTimeString(),
    ];
});


Route::get('/salut/{prenom}', function (string $prenom) {
    return "<h1>Bonjour,  {$prenom} </h1><p>Première route Laravel</p>";
});


Route::get('/article/{id}', function (string $id) {
    return "Article #{$id}";
})->whereNumber('id');


Route::get('/utilisateur/{id}/article/{articleId}', function (string $id, string $articleId) {
    return "Utilisateur # {$id}, Article #{$articleId}";
});


// Route::get('/a-propos', function () {
//     return '<h1>A propos </h1><p>Notre blog Laravel</p>';
// })->name('about');

// Route::get('/contact/{sujet?}', function (string $sujet = 'general') {
//     return "<h1>Contact </h1><p>Sujet: {$sujet}</p>";
// })->name('contact');

Route::get('/test-noms', function () {
    $urlAbout = route('about');
    $urlContact = route('contact', ['sujet' => 'partenariat']);

    return "
        <h2> URLs générées à partir du nom de la route :<h2>
        <ul>
            <li>About : <a href='{$urlAbout}'>{$urlAbout}<a/></li>
            <li>Contact : <a href='{$urlContact}'>{$urlContact}<a/></li>
        </ul>
    ";
});

Route::get('/accueil', [PageController::class, 'home'])->name('home');
Route::get('/a-propos-v2', [PageController::class, 'about'])->name('about.page');
Route::get('/contact-v2', [PageController::class, 'contact'])->name('contact.page');


Route::resource('/articles', ArticleController::class);

Route::get('/taches', [TaskController::class, 'index'])->name('tasks.index');
Route::post('/taches', [TaskController::class, 'store'])->name('tasks.store');