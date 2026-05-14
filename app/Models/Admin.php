<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'Admin'; 
    protected $fillable =['nome','email','password'];
    use HasFactory;
}
