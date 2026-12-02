<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class AdminAuthenticate extends Authenticatable
{
       use HasFactory;
    protected $table = 'adminlogin';
    protected  $fillable = ['name', 'email', 'password'];
}   
   
   
