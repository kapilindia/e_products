<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Main\LandingPage;
use App\Http\Controllers\Main\Authantication;

use App\Http\Controllers\Admin\Dashboard;
use App\Http\Controllers\Admin\Auth\Authentication;
use App\Http\Middleware\validadmin;

// Route::get('/', function () {
//     return view('main.index');
// });

Route::get('/', [LandingPage::class,'index'])->name('home');

Route::prefix('main')->controller(LandingPage::class)->group(function(){

Route::get('about', 'about')->name('about_us');
Route::get('faqs', 'faq')->name('faqes');
Route::get('product', 'product')->name('ourproduct');
Route::get('shop', 'product2')->name('shopproduct');

});

Route::prefix('main')->controller(Authantication::class)->group(function(){

Route::get('signup', 'registeruser')->name('signup');
Route::post('signup', 'registered')->name('register');

Route::get('signin', 'loginuser')->name('signin');
Route::post('signin', 'userlogin')->name('login');

});



Route::get('adminreg', [Authentication::class, 'register'])->name('adsignup');
Route::post('adminsignup', [Authentication::class, 'registeradmin'])->name('adminsignup');

Route::get('admindash', [Authentication::class, 'admindex'])->name('dashboard');
Route::post('adminlogin', [Authentication::class, 'checklogin'])->name('adminlogin');

Route::get('dashboard', [Authentication::class, 'admindashboard'])->name('Admindashboard')->middleware('validadmin');

Route::get('Adminlogout', [Authentication::class, 'logout'])->name('Logout');



Route::prefix('admin')->middleware(validadmin::class)->controller(Dashboard::class)->group(function(){
    Route::get('userlist','list')->name('List');
    Route::get('viewuser/{id}','view')->name('View');
    Route::get('edituser/{id}','edit')->name('Edit');
    Route::post('updateuser/{id}','updateuser')->name('Update');
    Route::get('deleteuser/{id}','delete')->name('Delete');

});


