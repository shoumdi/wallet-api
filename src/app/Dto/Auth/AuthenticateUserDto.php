<?php

namespace App\Dto\Auth;

use Illuminate\Support\Arr;

class AuthenticateUserDto
{
    public function __construct(
        readonly string $email,
        readonly string $password
    ) {}
    public function credentials():array{
        return [
            'email' => $this->email,
            'password' => $this->password
        ];
    }
}
