<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\usercontroller;
use App\Http\Controllers\emailcontroller;
use App\Http\Controllers\AdminsController;
use App\Http\Controllers\sadmincontroller;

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
    // return view('welcome');

});

Route::get('/Register',[AdminsController::class,'Register']);

// Route::get('/Register',[AdminsController::class,'Register']);


Route::post('/registers',[AdminsController::class,'registers']);
 Route::get('/registers',[AdminsController::class,'registers']);

Route::get('/dashboard',[AdminsController::class,'dashboard']);
Route::get('/loginsuser',[AdminsController::class,'loginsuser']);
Route::post('/Loginsusers',[AdminsController::class,'Loginsusers']);
Route::get('/logout',[AdminsController::class,'logout']);
Route::get('/adduser',[userController::class,'adduser']);
Route::post('/addUserdata',[userController::class,'addUserdata']);
Route::get('/userview',[userController::class,'userview']);
Route::get('/AdminRegister',[sadmincontroller::class,'AdminRegister']);
Route::post('/AdminRegisters',[sadmincontroller::class,'AdminRegisters']);
Route::get('/adminview',[sadmincontroller::class,'adminview']);
Route::get('/deletes/{id}',[userController::class,'userdestroy']);
Route::get('/useredit/{id}',[userController::class,'useredit']);

Route::post('/updates/{id}',[userController::class,'userupdate']);

Route::get('/Usercheck/{id}',[userController::class,'Usercheck']);
Route::get('/delete/{id}',[sadmincontroller::class,'admindestroy']);
Route::get('/Adminviews/{id}',[sadmincontroller::class,'Adminviews']);
Route::get('/adminedit/{id}',[sadmincontroller::class,'adminedit']);
Route::post('/update/{id}',[sadmincontroller::class,'adminupdate']);
Route::get('/Viewprofile/{id}',[sadmincontroller::class,'Viewprofile']);

Route::get('/crud',[sadmincontroller::class,'crud']);
Route::post('/crudregister',[sadmincontroller::class,'crudregister']);
Route::get('/crudview',[sadmincontroller::class,'crudview']);
Route::get('/crudedit/{id}',[sadmincontroller::class,'crudedit']);
Route::post('/crudupdate/{id}',[sadmincontroller::class,'crudupdate']);

Route::get('/cruddelete/{id}',[sadmincontroller::class,'cruddestroy']);

Route::get('/search',[userController::class,'search']);

Route::post('/searchs',[userController::class,'searchs'])->name('search');




Route::controller(userController::class)->group(function(){
    Route::get('image-upload', 'index');
    Route::post('image-upload', 'store')->name('image.store');
});
  
Route::get('forget-password', [sadmincontroller::class, 'showForgetPasswordForm'])->name('forget.password.get');
Route::post('forget-passwordss', [sadmincontroller::class, 'submitForgetPasswordForm'])->name('forget.passwordss.post');
Route::get('reset-password/{token}', [sadmincontroller::class, 'showResetPasswordForm'])->name('reset.password.get');
Route::post('reset-password', [sadmincontroller::class, 'submitResetPasswordForm'])->name('reset.password.post');

