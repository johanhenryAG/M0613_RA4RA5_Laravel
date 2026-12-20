<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo', 'Movies List')</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/master.css') }}">
</head>

<body>

    <header>
            <h1>CABECERA DE LA WEB (MASTER)</h1>
            <img src="{{ asset('img/header.png') }}" 
             alt="Cabecera de la web"
             class="header-image">
    </header>

    <main class="container">
        @yield('contenido')
    </main>

    <footer>
        <h1>PIE DE PAGINA (MASTER)</h1>
        <img src="{{ asset('img/footer.png') }}" 
         alt="Pie de pagina"
         class="footer-image">
    </footer>

</body>

</html>