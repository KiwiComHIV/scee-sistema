<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipamento extends Model
{
    use HasFactory;

    // Define a tabela caso o Laravel não identifique automaticamente o plural
    protected $table = 'equipamentos';

    // Campos que podem ser preenchidos (RF02 e RF03)
    protected $fillable = [
        'nome',
        'descricao',
        'status',
        'requerente',
        'data_emprestimo'
    ];

    /**
     * Helper para verificar se está disponível
     * Útil para a lógica dinâmica da interface (RF03)
     */
    public function estaDisponivel()
    {
        return $this->status === 'Disponível';
    }
}