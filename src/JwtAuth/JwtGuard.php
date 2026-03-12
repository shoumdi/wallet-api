<?php

namespace JwtAuth;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use JwtAuth\Exceptions\InvalidTokenException;
use JwtAuth\Exceptions\RequiredTokenException;

class JwtGuard implements IJwtGuard
{
    use HasToken;
    private Authenticatable | null $user = null;
    public function __construct(
        private UserProvider $provider,
        private Request $request
    ) {}
    public function attempt(array $credentials): null | array
    {
        $user = $this->provider->retrieveByCredentials($credentials);

        if (!$user) return null;

        return $this->login($user);
    }
    public function login(Authenticatable $user): array
    {
        return [
            'token' => $this->encode($user),
            'refresh_token' => $this->encode($user, env('JWT_REFRESH_EXP', 604800))
        ];
    }
    public function logout(): bool
    {
        $token = $this->request->bearerToken();
        $refreshToken = $this->request->cookie('refresh_token');
        if($token)
            $this->blacklist($token);
        if($refreshToken)
            $this->blacklist($refreshToken);
        return true;
    }

    public function check()
    {
        $token = $this->request->bearerToken();
        return $this->verify($token);
    }

    /**
     * Get the currently authenticated user.
     * @return $user or null if not found
     * @throws InvalidTokenException if token is not valid
     */
    public function user()
    {

        if ($this->user) return $this->user;

        $token = $this->request->bearerToken();

        if (!$token) throw new RequiredTokenException();

        if (!$this->verify($token)) throw new InvalidTokenException('invalid token'); 

        $payload = $this->decode($token);

        return $this->provider->retrieveById($payload->sub);
    }

    public function guest()
    {
        $token = $this->request->bearerToken();
        if (!$token) return true;
        return $this->verify($token);
    }
    public function id()
    {
        return $this->user->id ?? null;
    }
    public function validate(array $credentials = [])
    {
        $validCredentials = Schema::getColumnListing('users');
        return count(array_intersect($validCredentials)) === count($credentials);
    }
    public function setUser(Authenticatable $user)
    {
        $this->user = $user;
    }
    public function hasUser()
    {
        return $this->user !== null;
    }
}
