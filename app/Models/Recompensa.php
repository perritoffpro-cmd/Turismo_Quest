<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recompensa extends Model
{
    protected $table = 'recompensas';
    protected $guarded = [];

    /**
     * Relación N:M con Jugador
     */
    public function jugadores()
    {
        return $this->belongsToMany(Jugador::class, 'jugador_recompensa')
                    ->withPivot('desbloqueada')
                    ->withTimestamps();
    }

    /**
     * Relación inversa opcional con Mision
     */
    public function misiones()
    {
        return $this->hasMany(Mision::class, 'recompensa_id');
    }
}
