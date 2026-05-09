<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AddController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ParentController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeachersController;


Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('pages.dashboard');
// })->middleware(['auth', 'verified'])->name('admin');

Route::middleware('auth')->group(function () {
    // Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Route::middleware(['auth', 'role:admin'])->group(function () {
//     Route::get('/admin/dashboard', function () {
//         return "Admin Dashboard";
//     });
// });



Route::get('/dashboard', function () {
    return view('pages.dashboard');
})->middleware(['auth', 'verified'])
  ->name('dashboard');

// Route::get('/students', function () {
//     return view('student.dashboard');
// })->middleware(['auth'])
//   ->name('student.dashboard');


//   Route::get('/parent', function () {
//     return view('parent.dashboard');
// })->middleware(['auth'])
//   ->name('parent.dashboard');

  Route::get('/students', [StudentController::class, 'index'])->middleware(['auth'])
  ->name('students');

  Route::get('/teacher', [TeachersController::class, 'index'])->middleware(['auth'])
  ->name('teachers');

  Route::get('/parents', [ParentController::class, 'index'])->middleware(['auth'])
  ->name('parents');



// / Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('/home', [AppController::class, 'index']);
// Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin');
// Route::get('/AddNew', [AddController::class, 'AddNew'])->name('AddNew');
// Students Route
Route::get('/students', [StudentController::class, 'index'])->name('students');
// Add Student //
Route::post('/students/store', [StudentController::class, 'store'])->name('students.store');
// Show Stundets In Table //
Route::get('/students/{id}', [StudentController::class, 'show'])->name('student.view');
// Route::get('/StudentsAll', [StudentController::class, 'StudentsAll'])->name('StudentsAll');
Route::get('/StudentView/{id}', [StudentController::class, 'StudentView'])->name('StudentView');
Route::get('/EditStudent/{id}', [StudentController::class, 'EditStudent'])->name('EditStudent');
Route::PUT('/UpdateStudent/{id}', [StudentController::class, 'update'])->name('UpdateStudent');
Route::delete('/DeleteStudent/{id}', [StudentController::class, 'DeleteStudent'])->name('DeleteStudent');
Route::get('/AddStudents', [StudentController::class, 'AddStudents'])->name('AddStudents');


// Class Route //
Route::get('class', [ClassController::class, 'index'])->name('class');


// Subject  Route//


Route::get('/parents', [ParentController::class, 'index'])->name('parents');

// Teachers Route
// Route::get('/teacher', [TeachersController::class, 'index'])->name('teachers');
Route::get('/teacherview/{id}', [TeachersController::class, 'teacherview'])->name('teachersview');
Route::get('/addteacher', [TeachersController::class, 'addteacher'])->name('Addteacher');
Route::post('/teacheradd', [TeachersController::class, 'teacherstore'])->name('storeteacher');
Route::get('/editteacher', [TeachersController::class, 'editteacher'])->name('editteacher');




require __DIR__ . '/auth.php';
