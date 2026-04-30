<?php

use App\Http\Controllers\API\CommentController;
use App\Http\Controllers\API\PostController;
use App\Http\Controllers\API\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/teste', function () {
    return response()->json(['message' => 'Bom Dia']);
});

route::get('/users/search/', [UserController::class, 'search']);
route::get('/users', [UserController::class, 'index']);
route::get('/users/{user}', [UserController::class, 'show']);
route::post('/users', [UserController::class, 'store']);
route::delete('/users/{user}', [UserController::class, 'destroy']);
route::patch('/users/{user}', [UserController::class, 'update']);


route::get('/posts/search/', [PostController::class, 'search']);
route::post('/posts', [PostController::class, 'store']);
route::get('posts/', [PostController::class, 'index']);
route::get('/posts/{post}', [PostController::class, 'show']);
route::delete('/posts/{post}', [PostController::class, 'destroy']);
route::patch('/posts/{post}', [PostController::class, 'update']);

route::post('/comments', [CommentController::class, 'store']);
route::get('comments/', [CommentController::class, 'index']);
route::get('/comments/{comment}', [CommentController::class, 'show']);
route::delete('/comments/{comment}', [CommentController::class, 'destroy']);
route::patch('/comments/{comment}', [CommentController::class, 'update']);
