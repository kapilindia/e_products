<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MainAuth;
use Illuminate\Http\Request;

class Dashboard extends Controller
{
  //  public function index(){
  //    return view('admin.login');
  //  }

  public function list(){
    $users = MainAuth::all();
    return view('admin.userlist',compact('users'));
  }

  public function delete($id){
    
       $user = MainAuth::find($id);
       if ($user) {
            $user->delete();
        }
        return redirect()->back();
  }


  public function view($id){
    
      $userrecord = MainAuth::findOrFail($id);
      return view('admin.userdetail', compact('userrecord'));
  }

  public function edit($id){
    $userrecord = MainAuth::findOrFail($id);
    return view('admin.useredit',compact('userrecord'));
  }

    public function updateuser(Request $request , $id){
   
    $userfind = MainAuth::find($id);
     $userfind->name = $request->name;
      $userfind->address = $request->address;
       $userfind->email = $request->email;
        $userfind->phone = $request->mobile;
        $userfind->save();
        return redirect()->route('List');      
   

    return view('admin.useredit',compact('userrecord'));
  }




}
