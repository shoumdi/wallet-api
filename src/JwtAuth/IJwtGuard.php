<?php

namespace JwtAuth;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Guard;

interface IJwtGuard extends Guard
{
    public function attempt(array $credentials): null | array;
    public function login(Authenticatable $user): array;
    public function logout(): bool;
}
