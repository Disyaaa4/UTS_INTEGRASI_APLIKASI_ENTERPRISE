<?php

// File: routes/api.php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookController;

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

// Book API Routes
Route::prefix('books')->group(function () {
    Route::get('/', [BookController::class, 'index']);           // GET /api/books
    Route::post('/', [BookController::class, 'store']);          // POST /api/books
    Route::get('/{id}', [BookController::class, 'show']);        // GET /api/books/{id}
    Route::put('/{id}', [BookController::class, 'update']);      // PUT /api/books/{id}
    Route::delete('/{id}', [BookController::class, 'destroy']);  // DELETE /api/books/{id}
});

// Atau bisa menggunakan resource route (lebih simple)
// Route::apiResource('books', BookController::class);
