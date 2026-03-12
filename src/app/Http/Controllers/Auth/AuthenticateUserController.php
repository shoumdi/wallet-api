<?php

namespace App\Http\Controllers\Auth;
use App\Http\Requests\Auth\AuthenticateUser;
use App\Services\Auth\AuthenticateUserService;
use DomainException;
use Exception;
use Symfony\Component\HttpFoundation\Cookie;

class AuthenticateUserController
{
    public function __invoke(AuthenticateUser $user, AuthenticateUserService $authenticate)
    {
        try {
            $jwt = $authenticate->execute($user->dto());

            return response()->json(
                data: [
                    'token' => $jwt->token,
                ],
                status: 201
            )->cookie(
                new Cookie(
                    name: 'refresh_token',
                    expire: env('JWT_REFRESH_EXP', 604800) * 1000,
                    value: $jwt->refresh_token,
                    sameSite: 'none'
                )
            );
        } catch (DomainException $e) {
            return response()->json(
                data: [
                    'error' => $e->getMessage()
                ],
                status: 422
            );
        } catch (Exception $e) {
            return response()->json(
                data: [
                    'error' => 'something went wrong please try again latter',
                    'err'=> $e->getMessage()
                ],
                status: 500
            );
        }
    }
}
