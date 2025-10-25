<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recompensas</title>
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
        h1 {
            text-shadow: 0 0 10px #00ffff;
        }
    </style>
</head>
<body>
    <h1 class="text-center mb-4">🏆 Recompensas Obtenidas</h1>

    <div class="container">
        @foreach($recompensas as $recompensa)
            <div class="card p-3 text-center">
                <h3>{{ $recompensa['nombre'] }}</h3>
                <p>{{ $recompensa['descripcion'] }}</p>
            </div>
        @endforeach

        <a href="{{ route('jugadores.dashboard') }}" class="btn btn-danger w-100 mt-3">⬅ Volver al Dashboard</a>
    </div>
</body>
</html>
