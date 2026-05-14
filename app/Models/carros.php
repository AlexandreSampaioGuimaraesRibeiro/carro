<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class carros extends Model
{
    protected $table = 'carros';
    protected $fillable = ['modelo','placa','marca','ano','status'];
    use HasFactory;
}
