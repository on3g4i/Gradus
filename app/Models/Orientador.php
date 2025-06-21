<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orientador extends User
{
    protected $table = 'orientador';

    public function getUser()
    {
        return $this->hasMany(User::class)->first();
    }
}
