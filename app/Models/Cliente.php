<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model


{
    //
    protected $table = 'clientes';

protected $fillable = [
    'nombres',
    'email',
    'telefono',
    'direccion',
    'saldo'
];
protected $hidden = [
];

}
