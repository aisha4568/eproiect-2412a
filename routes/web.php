<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ChildrecordController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

 Route::get('/', function () {
    return view('users.index');
 })->name('index');
 Route::get('/about', function () {
     return view('users.about');
 })->name('about');
 Route::get('/vaccineinfo', function () {
     return view('users.vaccineinfo');
 })->name('vaccineinfo');
 Route::get('/shedule', function () {
     return view('users.shedule');
 })->name('shedule');

   Route::get('/doctor', function () {
     return view('users.doctor');
 })->name('doctor');

  Route::get('/blog', function () {
     return view('users.blog');
 })->name('blog');


 Route::get('/faqs', function () {
     return view('users.faqs');
 })->name('faqs');
 Route::get('/contact', function () {
     return view('users.contact');
 })->name('contact');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
      if(Auth::check()){
if(auth::User()->user_role=='0'){
    return view('admin.index');
}
if(auth::User()->user_role=='1'){
    return view('parent.index');
      }
    }
     else {
        return redirect()->back();
    }
    })->name('dashboard');
});

//admin dashboard work
 Route::get('/childreport', function () {
    return view('admin.childreport');
 })->name('childreport');

  Route::get('/showrecord', function () {
    return view('admin.showRecord');
 })->name('showrecord');


 Route::get('/showrecord', [ChildrecordController::class, 'childs'])->name('showrecord');
 

  Route::get('/vaccinationdate', function () {
    return view('admin.vaccinationdate');
 })->name('vaccinationdate'); 

 
  Route::get('/listofvaccine', function () {
    return view('admin.listofvaccine');
 })->name('listofvaccine'); 

   Route::get('/addhospital', function () {
    return view('admin.addhospital');
 })->name('hospital'); 

    Route::get('/listofhospital', function () {
    return view('admin.listofhospital');
 })->name('hospitallist'); 

// parent dashbord work
   Route::get('/childprofile', function () {
    return view('parent.childprofile');
 })->name('childprofile'); 

 Route::post('/record_data', [ChildrecordController::class, 'record_data'])->name('record_data');;

   Route::get('/bookhospital', function () {
    return view('parent.bookhospital');
 })->name('bookhospital');

    Route::get('/reportofvaccination', function () {
    return view('parent.reportofvaccination');
 })->name('vaccinationreport'); 


