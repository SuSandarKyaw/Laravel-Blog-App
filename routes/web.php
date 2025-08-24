<?php

use App\Http\Controllers\AdminBlogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;
use App\Models\Blog;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\DB;

Route::get('/',[BlogController::class,'index'] );
Route::get('/blogs/{blog:slug}',[BlogController::class,'show']);
Route::post('/blogs/{blog:slug}/comments',[CommentController::class,'store']);


Route::get('/register',[AuthController::class,'create'])->middleware('guest');
Route::post('/register',[AuthController::class,'store'])->middleware('guest');
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth');

Route::get('/login',[AuthController::class,'login'])->middleware('guest');
Route::post('/login',[AuthController::class,'post_login'])->middleware('guest');

Route::post('/blogs/{blog:slug}/subscription',[BlogController::class,'subscriptionHandler']);

//admin routes group
Route::middleware('can:admin')->group(function(){Route::get('/admin/blogs',[AdminBlogController::class,'index']);
Route::get('/admin/blogs/create',[AdminBlogController::class,'create']);
Route::post('/admin/blogs/store',[AdminBlogController::class,'store']);
Route::delete('/admin/blogs/{blog:slug}/delete',[AdminBlogController::class,'destroy']);
Route::get('/admin/blogs/{blog:slug}/edit',[AdminBlogController::class,'edit']);
Route::patch('/admin/blogs/{blog:slug}/update',[AdminBlogController::class,'update']);
});

// Route::get('/categories/{category:slug}',function(Category $category){
//     return view('blogs',[
//         'blogs'=>$category->blogs,
//          'categories'=> Category::all(),
//          'currentCategory'=>$category
//     ]);
// });

// Route::get('/users/{author:username}',function (User $author){
//     return view('blogs',[
//         'blogs'=>$author->blogs,
//          'categories'=> Category::all()
//     ]);
// });
