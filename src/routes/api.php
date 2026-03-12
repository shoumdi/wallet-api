<?php

use App\Http\Controllers\Auth\AuthenticatedUserController;
use App\Http\Controllers\Auth\AuthenticateUserController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterUserController;
use App\Http\Controllers\Transaction\TransactionController;
use App\Http\Controllers\Wallet\WalletController;
use Illuminate\Support\Facades\Route;

Route::post('/register', RegisterUserController::class);
Route::post('/login', AuthenticateUserController::class);

Route::middleware('auth:api')
    ->group(function () {
        Route::get('/me', AuthenticatedUserController::class);
        Route::get('/logout', LogoutController::class);

        Route::get('/wallets',[WalletController::class,'index']);
        Route::get('/wallets/{id}',[WalletController::class,'show']);
        Route::post('/wallets',[WalletController::class,'store']);

        Route::post('/wallets/{id}/deposit',[TransactionController::class,'deposit']);
        Route::post('/wallets/{id}/withdraw',[TransactionController::class,'withdraw']);
        Route::post('/wallets/{id}/transfer',[TransactionController::class,'transfer']);
    });

Route::get('/login',function(){
    return response()->json(
        data:['message'=>'token expired'],
        status:401
    );
})->name('login');