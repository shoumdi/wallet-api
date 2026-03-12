<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\AuthenticateUser;
use Illuminate\Http\Request;

class AuthenticatedUserController extends Controller
{
    public function __invoke()
    {
        return response()->json(
            data: auth()->user(),
            status: 200
        );
    }
}
