<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\DesignationController;
use App\Http\Controllers\Backend\DepertmentController;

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

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

Route::get('/', [App\Http\Controllers\Backend\LoginController::class, 'index']);

// Route::get('/login', [App\Http\Controllers\Backend\LoginController::class, 'index'])->name('login');
// Route::post('/login-match', [App\Http\Controllers\Backend\LoginController::class, 'login_match']);


Route::group(['middleware' => 'guest'], function(){
    Route::get('/login', [App\Http\Controllers\Backend\LoginController::class, 'index'])->name('login');
    Route::post('/login-match', [App\Http\Controllers\Backend\LoginController::class, 'login_match'])->name('login_match');
});
// Route::get('/dashboard', [App\Http\Controllers\Backend\DashboardController::class, 'dashboard'])->middleware('auth')->name('dashboard');
// Route::get('/logout', [App\Http\Controllers\Backend\DashboardController::class, 'logout']) ->middleware('auth')->name('logout');
Route::group(['middleware' => ['auth','prevent-back-history']], function(){
// <============= DashboardController ==============>
Route::get('/dashboard', [App\Http\Controllers\Backend\DashboardController::class, 'dashboard'])->name('dashboard'); 
Route::get('logout',[App\Http\Controllers\Backend\DashboardController::class, 'logout'])->name('logout');


// Route::get('employee',[App\Http\Controllers\Backend\EmployeeController::class, 'employee'])->name('employee');


// Designation Controller
Route::get('designation',[App\Http\Controllers\Backend\DesignationController::class, 'designation'])->name('designation');
Route::get('/designation-list', [DesignationController::class, 'list']);
Route::post('/designation-save', [DesignationController::class, 'store']);
Route::post('/designation-edit', [DesignationController::class, 'edit']);
Route::post('/designation-update', [DesignationController::class, 'update']);


// Depertment Controller
Route::get('depertment',[App\Http\Controllers\Backend\DepertmentController::class, 'depertment'])->name('depertment');
Route::get('/depertment-list', [DepertmentController::class, 'depertment_list']);
Route::post('/depertment-save', [DepertmentController::class, 'depertment_store']);
Route::post('/depertment-edit', [DepertmentController::class, 'depertment_edit']);
Route::post('/depertment-update', [DepertmentController::class, 'depertment_update']);

});

require __DIR__.'/auth.php';
