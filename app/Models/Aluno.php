<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aluno extends User
{
    protected $table = 'aluno';
    protected $fillable = ['registro'];

    public function getUser()
    {
        return $this->hasMany(User::class)->first();
    }

}
