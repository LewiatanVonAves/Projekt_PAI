<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Moja Biblioteka')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>

<body>

<nav class="navbar">
    <div class="container navbar-content">
        <a class="logo" href="{{ route('books.index') }}">Moja Biblioteka</a>

        <div class="menu">
            <a href="{{ route('books.index') }}">Książki</a>
            <a href="{{ route('categories.index') }}">Kategorie</a>
        </div>
    </div>
</nav>

<div class="container">

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')

</div>

</body>
</html>