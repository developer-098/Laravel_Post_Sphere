<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\Login;
use App\Models\Post;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $posts = Post::all();
    $posts=  Post::latest()->paginate(5);
    return view('dashboard',compact('posts'));
})->middleware(['auth','verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



Route::get('/index/{id}',[PostController::class,'index'])->middleware(login::class)->name('post.index');
Route::get('/create/{id}',[PostController::class,'create'])->name('post.create')->middleware(login::class);
Route::post('/store',[PostController::class,'store'])->name('post.store')->middleware(login::class);
Route::get('/edit/{id}',[PostController::class,'edit'])->name('post.edit')->middleware(login::class);
Route::post('/update/{id}',[PostController::class,'update'])->name('post.update')->middleware(login::class);
Route::get('/delete/{id}',[PostController::class,'destroy'])->name('post.delete')->middleware(login::class);


require __DIR__.'/auth.php';
 