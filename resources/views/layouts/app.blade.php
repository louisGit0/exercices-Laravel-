<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mon Blog') — Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<header>
    @include('partials.navbar')
</header>


<body>
    
    <main class="container">
        @yield('content')
    </main>

    <footer class="bg-dark text-light text-center py-3 mt-5">
        <p class="mb-0">&copy; {{ date('Y') }} Mon Blog — Laravel</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>