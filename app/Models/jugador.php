<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable; // Si usas Auth
use Illuminate\Notifications\Notifiable;

class Jugador extends Authenticatable
{
    use Notifiable;

    protected $table = 'jugadores';
    protected $guarded = []; // O usa $fillable si quieres controlar campos

    /**
     * Relación con misiones (N:M)
     */
    public function misiones()
    {
        return $this->belongsToMany(Mision::class, 'jugador_mision')
                    ->withPivot('estado', 'progreso')
                    ->withTimestamps();
    }

    /**
     * Relación con recompensas (N:M)
     */
    public function recompensas()
    {
        return $this->belongsToMany(Recompensa::class, 'jugador_recompensa')
                    ->withPivot('desbloqueada')
                    ->withTimestamps();
    }
}
