<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Misiones Culturales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Press Start 2P', cursive;
            background: radial-gradient(circle at top, #1a1a40, #000000);
            color: white;
            padding: 20px;
        }
        .card {
            background: rgba(0,0,60,0.8);
            border: 2px solid #00ffff;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,255,255,0.4);
            margin-bottom: 20px;
        }
        .card img {
            border-radius: 10px;
        }
        .btn-option {
            background: #007bff;
            border: none;
            color: white;
            width: 100%;
            margin-top: 5px;
        }
        .btn-option:hover {
            background: #00ffff;
            color: black;
        }
        h1 {
            text-shadow: 0 0 10px #00ffff;
        }
    </style>
</head>
<body>
    <h1 class="text-center mb-4">🧭 Misiones Culturales</h1>

    <div class="container">

        {{-- Mensajes de éxito --}}
        @if(session('success'))
            <div class="alert alert-success text-center">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger text-center">{{ $errors->first() }}</div>
        @endif

        @foreach($misiones as $mision)
            <div class="card p-3">
                <h3>{{ $mision['titulo'] }}</h3>
                <img src="{{ asset($mision['imagen']) }}" class="img-fluid my-3" alt="Imagen de {{ $mision['titulo'] }}">
                <p>{{ $mision['pregunta'] }}</p>

                {{-- Botones como formularios --}}
                @foreach($mision['opciones'] as $opcion)
                    <form method="POST" action="{{ route('jugadores.misiones.responder') }}">
                        @csrf
                        <input type="hidden" name="titulo" value="{{ $mision['titulo'] }}">
                        <input type="hidden" name="respuesta" value="{{ $opcion }}">
                        <button type="submit" class="btn btn-option">{{ $opcion }}</button>
                    </form>
                @endforeach
            </div>
        @endforeach

        <a href="{{ route('jugadores.dashboard') }}" class="btn btn-danger w-100 mt-3">⬅ Volver al Dashboard</a>
    </div>
</body>
</html>
