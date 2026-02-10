<?php

use Illuminate\Support\Facades\Route;
// 
use App\Http\Controllers\TodoController;
use App\Http\Controllers\CategoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

// Todo一覧表示
Route::get('/', [TodoController::class, 'index']);
// 検索ボタンを押した時の飛び先
Route::get('/todos/search', [TodoController::class, 'search']);
// Todo追加
Route::post('/todos', [TodoController::class, 'store']);
// Todo更新
Route::patch('/todos/update', [TodoController::class, 'update']);
// Todo削除
Route::delete('/todos/delete', [TodoController::class, 'destroy']);



// --- カテゴリ管理用のルート (ここを追加！) ---
Route::get('/categories', [CategoryController::class, 'index']); 

Route::post('/categories', [CategoryController::class, 'store']); 
Route::patch('/categories/update', [CategoryController::class, 'update']); 
Route::delete('/categories/delete', [CategoryController::class, 'destroy']);