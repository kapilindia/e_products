<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MainAuth extends Authenticatable
{
   use HasFactory;
   protected $table = 'users';
   protected $fillable = [ 'name', 'useremail', 'phone', 'address', 'pwd_ency', 'pwd_dect'];
   protected $hidden = ['pwd_ency'];

   public function getAuthPassword()
    {
     return $this->pwd_ency;
    }
    
}
