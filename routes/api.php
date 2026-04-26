<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\PublicPostController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::get('/filterByParam/{author}/{year}',[BookController::class, 'filterBooksByParam'])->middleware('validate.year');

Route::get('/filterByQuery', [BookController::class, 'filterBooksByQuery']);

Route::prefix('books')->group(function(){

    Route::get('/',[BookController::class,'getAll'])->name('books.all');

Route::get('/{id}',[BookController::class,'getOne']);

Route::post('/',[BookController::class,'create']);

Route::put('/{id}',[BookController::class,'update']);

Route::delete('/{id}',[BookController::class,'delete']);

});

Route::prefix('posts')->group(function () {
    Route::post('/', [PostController::class, 'createPost']);
    Route::get('/{id}', [PostController::class, 'getPostById']);
    Route::put('/{id}/tag/{tagId}', [PostController::class,'addTag']);});

Route::prefix('comments')->group(function () {
    Route::post('/', [CommentController::class, 'createComment']);});

Route::prefix('tags')->group(function () {
    Route::post('/', [TagController::class, 'createTag']);});


Route::get('/public-posts', [PublicPostController::class, 'getAllPosts']);
