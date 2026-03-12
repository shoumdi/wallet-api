<?php

namespace App\Services\Auth;

use App\Dto\Auth\RegiseterUserDto;
use App\Dto\Auth\RegisterUserDto;
use App\Models\User;
use DomainException;

class RegisterUserService
{

    public function execute(
        RegisterUserDto $dto
    ) {


        if (User::where('email', $dto->email)->exists())
            throw new DomainException('This email already esists');

        $user = User::create([
            'username' => $dto->username,
            'password' => $dto->password,
            'email' => $dto->email,
        ]);
        $jwt = auth()->guard('api')->login($user);
        return json_decode(json_encode($jwt));
    }
}
