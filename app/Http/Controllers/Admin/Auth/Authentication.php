<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use App\Models\AdminAuthenticate;

use Illuminate\Http\Request;

class Authentication extends Controller
{

    public function register(){

        return view('admin.register');

    }

        public function registeradmin(Request $request){
      

        $request->validate([
             'name'=>'required',
             'email'=>'required',
             'password'=>'required'
        ]);
         AdminAuthenticate::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password)
                ]);
        return view('admin.register');

    }

    public function admindex(){

        return view('admin.login');

    }
        public function admindashboard(){
        // if(session()->has('Adminname')){
        return view('admin.index');
        // }else{
        //  return redirect('admindash');   
        // }
    }

    public function logout(){
         session()->flush();
        return redirect('admindash');
    }

     public function checklogin(Request $request){
       
          $request->validate([
             'name'=>'required|exists:adminlogin,name',
             'password'=>'required'
          ]); 
            $credentials = [
                'name' => $request->name,
                'password' => $request->password
            ];
 
            if (Auth::guard('admin')->attempt($credentials)) {
                session(['Adminname'=> $request->name,]);                
                return redirect()->route('Admindashboard');
            } else {
                return redirect('admindash')->with('error', 'Invalid login details');
            }
         
            // $admin = AdminAuthenticate::where('name', $request->Username)->first();

            // if ($admin && Hash::check($request->password, $admin->password)) {
            //     session([
            //       'Adminname'=>$request->Username,
            //       ]);
            //     return redirect()->route('Admindashboard');
            // }else{
            //      return redirect('admindash');
            // }
 
         return $request;
        // return view('admin.login');
    }
}
