<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class atendente extends Model
{
    use HasFactory;
    protected $table = 'atendente'; 
    protected $fillable =['nome','email','senha'];
}
