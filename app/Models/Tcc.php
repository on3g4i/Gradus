<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tcc extends Model
{
    use HasFactory;
    protected $table = 'tcc';
    protected $fillable = [
        'termo_url',
        'historico_url',
        'solicitacao_url',
    ];
    public function aluno()
    {
        return $this->belongsTo(Aluno::class);
    }
    public function orientador()
    {
        return $this->belongsTo(Orientador::class);
    }
    public function documentos()
    {
        return $this->hasMany(Documento::class);
    }
    public function defesas()
    {
        return $this->hasMany(Defesa::class);
    }
}
