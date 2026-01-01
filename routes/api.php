<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\LoanController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Semua endpoint API didefinisikan di sini
| Autentikasi menggunakan JWT
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| AUTHENTICATION (TANPA TOKEN)
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (WAJIB TOKEN JWT)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:api')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Ambil data user login
    Route::get('/me', function (Request $request) {
        return response()->json([
            'status' => true,
            'data' => $request->user()
        ]);
    });

    /*
    |--------------------------------------------------------------------------
    | BOOK RESOURCE
    |--------------------------------------------------------------------------
    | GET    /books
    | POST   /books
    | GET    /books/{id}
    | PUT    /books/{id}
    | DELETE /books/{id}
    */
    Route::apiResource('books', BookController::class);

    /*
    |--------------------------------------------------------------------------
    | MEMBER RESOURCE
    |--------------------------------------------------------------------------
    | GET    /members
    | POST   /members
    | GET    /members/{id}
    | PUT    /members/{id}
    | DELETE /members/{id}
    */
    Route::apiResource('members', MemberController::class);

    /*
    |--------------------------------------------------------------------------
    | LOAN RESOURCE
    |--------------------------------------------------------------------------
    | GET    /loans
    | POST   /loans
    | GET    /loans/{id}
    | PUT    /loans/{id}
    | DELETE /loans/{id}
    */
    Route::apiResource('loans', LoanController::class);

});