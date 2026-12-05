<?php 

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;


//CONTROLLER ROUTES
Route::get('/', [StudentController::class, 'home']);
Route::get('login', [StudentController::class, 'login']);
Route::get('student-result', [StudentController::class, 'studentResult'])->name('student.result');
Route::get('dashboard-student', [StudentController::class, 'dashboard'])->name('dashboard');

Route::get('index/{name}', [StudentController::class,'index']);
Route::get('getstudent', [StudentController::class,'getStudent'])


?>