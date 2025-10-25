<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mision extends Model
{
    protected $table = 'misiones';
    protected $guarded = [];

    /**
     * Relación N:M con Jugador
     */
    public function jugadores()
    {
        return $this->belongsToMany(Jugador::class, 'jugador_mision')
                    ->withPivot('estado', 'progreso')
                    ->withTimestamps();
    }

    /**
     * Relación opcional con Recompensa
     */
    public function recompensa()
    {
        return $this->belongsTo(Recompensa::class, 'recompensa_id');
    }
}
