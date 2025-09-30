<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | GF Team Arena</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
</head>
<body class="bg-dark text-white">

    {{-- Navbar Bootstrap --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('index') }}">GF Team Arena</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="{{ route('index') }}" class="nav-link">Início</a></li>
                    <li class="nav-item"><a href="{{ route('sobre') }}" class="nav-link">Sobre</a></li>
                    <li class="nav-item"><a href="{{ route('aulas') }}" class="nav-link">Aulas</a></li>
                    <li class="nav-item"><a href="{{ route('contato') }}" class="nav-link">Contato</a></li>
                    @auth
                        <li class="nav-item"><a href="{{ route('dashboard') }}" class="btn btn-warning ms-3">{{ Auth::user()->name }} </a></li>
                    @else
                        <li class="nav-item"><a href="{{ route('login') }}" class="btn btn-outline-warning ms-3">Entrar</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container mt-5 pt-5">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
