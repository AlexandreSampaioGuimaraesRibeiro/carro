<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class aluguel extends Model
{
    protected $table = 'aluguel';
    protected $fillable =['data_fim','data_inicio','carro_id','cliente_id','status'];
    use HasFactory;
}
