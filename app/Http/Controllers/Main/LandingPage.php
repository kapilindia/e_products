<?php

namespace App\Http\Controllers\Main;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LandingPage extends Controller
{
   public function index(){
    return view('main.index');
   } 

      public function about(){
    return view('main.about');
   } 

      public function faq(){
    return view('main.faq');
   } 

      public function product(){
    return view('main.shop');
   } 
         public function product2(){
    return view('main.shop_list');
   } 
   
}
