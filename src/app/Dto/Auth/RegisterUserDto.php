<?php

namespace App\Dto\Auth;

class RegisterUserDto
{
    public function __construct(
        readonly string $email,
        readonly string $username,
        readonly string $password
    ) {}
}
