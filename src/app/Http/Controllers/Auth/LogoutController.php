<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\AuthenticateUser;
use Illuminate\Http\Request;

class LogoutController extends Controller
{
    public function __invoke()
    {
        auth()->guard()->logout();
        return response()->json(
            data: [
                'success' => true,
                'message' => 'user logged out'
            ],
            status: 200
        );
    }
}
