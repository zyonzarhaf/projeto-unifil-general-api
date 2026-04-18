<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Papel extends TenantModel
{
    use HasFactory;

    protected $table = 'papeis';

    protected $fillable = ['descricao'];
}
