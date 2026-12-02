<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;

use App\Mail\Registermail;

class MailModel extends Model
{
   public static function registration($userdata){
  
    Mail::to($userdata['email'])->send(new Registermail($userdata)); 
}

public static function secondmethod($userdata)
{
    Mail::send('emails.userregsiter', ['userdata' => $userdata], function ($message) use ($userdata) {
        $message->to($userdata->email)->subject('Registration Email');
    });
    return true;
}

}