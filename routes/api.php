<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CastleController as ApiCastleController;
use App\Http\Controllers\Api\CommentController as ApiCommentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:api')->get('/passport-user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:api')->group(function () {
    Route::get('/castles', [ApiCastleController::class, 'index']);
    Route::get('/castles/{castle}', [ApiCastleController::class, 'show']);
    Route::post('/castles', [ApiCastleController::class, 'store']);
    Route::put('/castles/{castle}', [ApiCastleController::class, 'update']);

    Route::get('/comments', [ApiCommentController::class, 'index']);
    Route::post('/castles/{castle}/comments', [ApiCommentController::class, 'store']);
    Route::put('/comments/{comment}', [ApiCommentController::class, 'update']);
});
