<?php

namespace App\Services\Auth;

use App\Dto\Auth\AuthenticateUserDto;

class AuthenticateUserService
{

    public function execute(
        AuthenticateUserDto $dto
    ) {
        $jwt = auth()->guard('api')->attempt($dto->credentials());
        return json_decode(json_encode($jwt));
    }
}
