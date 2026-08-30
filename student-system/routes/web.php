<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
// Route::post('/student/store',[StudentController::class,'store'])->name('student.import.store');
// Route::get('/users', [StudentController::class, 'index'])->name('users.index');
// Route::view('/users','users');
Route::get('/users', [StudentController::class, 'index'])->name('users.index');
Route::post('/store-user', [StudentController::class, 'storeUser'])->name('store.user');
Route::post('/update-user', [StudentController::class, 'updateUser'])->name('update.user');
Route::post('/delete-user', [StudentController::class, 'deleteUser'])->name('delete.user');

Route::get('/records',[StudentController::class,'show_records'])->name('records');
Route::get('/create_student',[StudentController::class,'create_student'])->name('student.create');

Route::post('/student/store',[StudentController::class,'store']);
Route::post('/import',[StudentController::class,'import'])->name('importStudent');
Route::post('/export',[StudentController::class,'export'])->name('exportStudent');
Route::get('/marksheet',[StudentController::class,'showMarksheet']);
Route::post('/download_marksheet',[StudentController::class,'showMarksheet']);
Route::post('/download-page', [StudentController::class, 'downloadPage'])->name('page.download');
Route::post('/student/delete', [StudentController::class, 'delete']);
