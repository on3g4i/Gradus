<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tcc extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'tcc';
    protected $fillable = [
        'termo_url',
        'historico_url',
        'solicitacao_url',
    ];
    public function aluno()
    {
        return $this->belongsTo(Aluno::class)->first();
    }
    public function orientador()
    {
        return $this->belongsTo(Orientador::class)->first();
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
