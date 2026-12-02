<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use App\Models\MainAuth;
use App\Mail\Registermail;
use App\Models\MailModel;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

class Authantication extends Controller
{
    // register section
       function registeruser(){
            return view('main.registration');
    
       }
       function registered(Request $request){

        $validate = $request->validate([
            'name'=>'required|string',
            'email'=>'required|email',
            'mobile'=>'required|string|max:10',
            'address'=>'required',
            'password'=>'required|min:6'
        ]);

        $user = MainAuth::create([
            'name'=> $validate['name'],
            'email'=> $validate['email'],
            'phone'=>$validate['mobile'],
            'address'=>$validate['address'],
            'pwd_dect'=>$validate['password'],
            'pwd_ency'=> Hash::make($validate['password'])

        ]);

        // $resutl = MailModel::registration($user);
          $resutl2 =  MailModel::secondmethod($user);

        if($resutl2){
            return redirect('main/signin');
            echo"User Register Succesfully";
        }else{
            echo"Registration Failed";
        }

        // return $request; 
            
    
       }


       


    //    login section
       function loginuser(){
          return view('main.loginuser');
       }

       function userlogin(Request $request){
 
          $validate = $request->validate([
            'email'=>'required|email',
            'password'=>'required|min:6'
          ]);
           $credential = [
              'useremail'=>$request->email,
              'password' =>$request->password
           ];

          if(Auth::guard('vendor')->attempt($credential)){
             
             echo"User Login succesfully";
          }else{
               echo"Invalid Credential";
          }

          // $user = MainAuth::where('email',$request->email)->first();
          // if ($user && Hash::check($request->password, $user->pwd_ency)) {
          //   echo"User Login succesfully";
          // }else{
          //   echo"Invalid Credential";
          // }


       }       
}
