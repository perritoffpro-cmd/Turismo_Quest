<?php

namespace App\Http\Controllers\Jugador;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;
use App\Models\Jugador;
use App\Models\Mision;
use App\Models\Recompensa;

class JugadorController extends Controller
{
    // Vista principal (login/registro)
    public function index()
    {
        return view('auth.index');
    }

    // Registrar nuevo jugador
    public function register(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'genero' => 'required|in:Masculino,Femenino',
            'correo' => 'required|email|unique:usuarios,correo',
            'telefono' => 'required|string|max:20',
            'password' => 'required|string|min:6',
        ]);

        $usuario = Usuario::create([
            'nombre' => $request->nombre,
            'genero' => $request->genero,
            'correo' => $request->correo,
            'telefono' => $request->telefono,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($usuario);

        return redirect()->route('jugadores.dashboard')->with('success', '✅ Registro exitoso. ¡Bienvenido a Turismo Quest!');
    }

    // Iniciar sesión
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'correo' => 'required|email',
            'password' => 'required|string',
        ]);

        $usuario = Usuario::where('correo', $credentials['correo'])->first();

        if (!$usuario || !Hash::check($credentials['password'], $usuario->password)) {
            return back()->withErrors(['correo' => '❌ Credenciales incorrectas.']);
        }

        Auth::login($usuario);

        return redirect()->route('jugadores.dashboard')->with('success', '🔓 Sesión iniciada correctamente.');
    }

    // Dashboard principal
    public function dashboard()
    {
        $usuario = Auth::user();
        return view('jugadores.dashboard', compact('usuario'));
    }

    // 🔹 Misiones tipo trivia cultural (array estático)
    public function misiones()
    {
        $usuario = Auth::user();

        $misiones = [
            [
                'titulo' => 'Templo de Kotosh',
                'imagen' => 'img/misiones/kotosh.jpg',
                'pregunta' => '¿Qué representa el famoso “Templo de las Manos Cruzadas”?',
                'opciones' => [
                    'La unión del cielo y la tierra',
                    'Un templo dedicado al agua',
                    'Una antigua escuela',
                    'Un monumento de guerra'
                ],
                'respuesta_correcta' => 'La unión del cielo y la tierra'
            ],
            [
                'titulo' => 'La Bella Durmiente',
                'imagen' => 'img/misiones/bella_durmiente.jpg',
                'pregunta' => '¿Por qué se llama “La Bella Durmiente” a esta formación montañosa?',
                'opciones' => [
                    'Porque su silueta parece una mujer dormida',
                    'Por una leyenda sobre una princesa',
                    'Por el color rosado de la piedra',
                    'Porque solo se ve al amanecer'
                ],
                'respuesta_correcta' => 'Porque su silueta parece una mujer dormida'
            ],
            [
                'titulo' => 'Catarata de Ahuashiyacu',
                'imagen' => 'img/misiones/ahuashiyacu.jpg',
                'pregunta' => '¿En qué región se encuentra la catarata de Ahuashiyacu?',
                'opciones' => [
                    'Cusco',
                    'Tarapoto',
                    'Huánuco',
                    'Arequipa'
                ],
                'respuesta_correcta' => 'Tarapoto'
            ],
            [
                'titulo' => 'Gastronomía regional',
                'imagen' => 'img/misiones/juanes.jpg',
                'pregunta' => '¿Qué plato típico se prepara con arroz, carne y hoja de bijao?',
                'opciones' => [
                    'Ceviche',
                    'Tacacho con cecina',
                    'Juane',
                    'Patarashca'
                ],
                'respuesta_correcta' => 'Juane'
            ],
            [
                'titulo' => 'Lenguas originarias',
                'imagen' => 'img/misiones/quechua.jpg',
                'pregunta' => '¿Cuál es la lengua ancestral más hablada en los Andes?',
                'opciones' => [
                    'Aimara',
                    'Mochica',
                    'Quechua',
                    'Shipibo'
                ],
                'respuesta_correcta' => 'Quechua'
            ],
        ];

        return view('jugadores.misiones', compact('usuario', 'misiones'));
    }

    // 🔹 Recompensas del jugador (array estático)
    public function recompensas()
    {
        $usuario = Auth::user();

        $recompensas = [
            ['nombre' => 'Medalla Cultural', 'descripcion' => 'Por responder correctamente 5 preguntas culturales.'],
            ['nombre' => 'Explorador del Saber', 'descripcion' => 'Por aprender sobre historia y naturaleza local.'],
            ['nombre' => 'Guardian del Patrimonio', 'descripcion' => 'Por demostrar conocimientos sobre sitios históricos.'],
            ['nombre' => 'Turista Legendario', 'descripcion' => 'Por completar todas las misiones culturales.'],
        ];

        return view('jugadores.recompensas', compact('usuario', 'recompensas'));
    }

    // Responder misión y guardar progreso en JSON
    public function responderMision(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string',
            'respuesta' => 'required|string',
        ]);

        $usuario = Auth::user();

        $misiones = [
            [
                'titulo' => 'Templo de Kotosh',
                'respuesta_correcta' => 'La unión del cielo y la tierra'
            ],
            [
                'titulo' => 'La Bella Durmiente',
                'respuesta_correcta' => 'Porque su silueta parece una mujer dormida'
            ],
            [
                'titulo' => 'Catarata de Ahuashiyacu',
                'respuesta_correcta' => 'Tarapoto'
            ],
            [
                'titulo' => 'Gastronomía regional',
                'respuesta_correcta' => 'Juane'
            ],
            [
                'titulo' => 'Lenguas originarias',
                'respuesta_correcta' => 'Quechua'
            ],
        ];

        $mision = collect($misiones)->firstWhere('titulo', $request->titulo);

        if (!$mision) {
            return back()->withErrors(['error' => 'Misión no encontrada']);
        }

        $data = json_decode($usuario->progreso, true) ?? [
            'misiones_completadas' => [],
            'recompensas' => []
        ];

        if (!in_array($mision['titulo'], $data['misiones_completadas'])) {
            if ($request->respuesta === $mision['respuesta_correcta']) {
                $data['misiones_completadas'][] = $mision['titulo'];

                $totalCompletadas = count($data['misiones_completadas']);

                if ($totalCompletadas >= 1 && !in_array('Medalla Cultural', $data['recompensas'])) {
                    $data['recompensas'][] = 'Medalla Cultural';
                }
                if ($totalCompletadas === 5 && !in_array('Turista Legendario', $data['recompensas'])) {
                    $data['recompensas'][] = 'Turista Legendario';
                }
            }
        }

        $usuario->progreso = json_encode($data);
        $usuario->save();

        return back()->with('success', '✅ Respuesta registrada');
    }

    // Cerrar sesión
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('jugadores.index')->with('success', '👋 Sesión cerrada.');
    }

    // 🔹 API opcional para Unity (si quieres integrar después)
    public function misionesApi()
    {
        $jugador = Auth::user();
        return response()->json([
            'misiones' => json_decode($jugador->progreso, true)['misiones_completadas'] ?? []
        ]);
    }

    public function recompensasApi()
    {
        $jugador = Auth::user();
        return response()->json([
            'recompensas' => json_decode($jugador->progreso, true)['recompensas'] ?? []
        ]);
    }
}
