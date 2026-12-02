<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movies List</title>

    <!-- Add Bootstrap CSS link -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

    <!-- Include any additional stylesheets or scripts here -->
</head>

<body class="container">

    <h1 class="mt-4">Lista de Peliculas</h1>
    <ul>
        <li><a href=/filmout/oldFilms>Pelis antiguas</a></li>
        <li><a href=/filmout/newFilms>Pelis nuevas</a></li>
        <li><a href=/filmout/films>Pelis</a></li>
        <li><a href="/filmout/sortFilms">Pelis ordenadas por año mas reciente a menos reciente</a></li>
        <li><a href="/filmout/countFilms">Contador de Pelis</a></li>
        <li><a href="/filmout/filmsbyGenre">Pelis por Género</a></li>

    </ul>

    <h2 class="mt-4">Añadir Película</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('film') }}" method="POST">
        @csrf
            <label for="name">Nombre</label>
            <input type="text" id="name" name="name" required>
        <br>
            <label for="year">Año</label>
            <input type="number" id="year" name="year" required>
        <br>
            <label for="genre">Género</label>
            <input type="text" id="genre" name="genre" required>
        <br>
            <label for="country">País</label>
            <input type="text" id="country" name="country" required>
        <br>
            <label for="duration">Duración</label>
            <input type="number" id="duration" name="duration" required>
        <br>
            <label for="img_url">Imagen URL</label>
            <input type="text" id="img_url" name="img_url" required>
        <br>
        
        <button type="submit">Enviar</button>
    </form 


    <!-- Add Bootstrap JS and Popper.js (required for Bootstrap) -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

    <!-- Include any additional HTML or Blade directives here -->

</body>

</html>
