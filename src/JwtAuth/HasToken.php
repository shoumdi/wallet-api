<?php

namespace JwtAuth;

use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

trait HasToken
{

    public function encode(Authenticatable $user, int $ttl = 3600)
    {
        $payload = [
            'jti' => Str::random(5),
            'sub' => $user->id,
            'iat' => time(),
            'exp' => time() + $ttl,
        ];
        return JWT::encode(
            payload: $payload,
            key: env('JWT_SECRET', 'Bearer'),
            alg: 'HS256'
        );
    }

    public function decode(string $token)
    {
        return JWT::decode(
            jwt: $token,
            keyOrKeyArray: new Key(env('JWT_SECRET', 'Bearer'), 'HS256'),
        );
    }
    public function verify($token)
    {
        try {

            $data = JWT::decode(
                jwt: $token,
                keyOrKeyArray: new Key(env('JWT_SECRET', 'Bearer'), 'HS256')
            );

            if (isset($data->exp) && $data->exp < time()) return false;

            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    function blacklist(string $token)
    {
        $this->verify($token);
        $payload = $this->decode($token);
        Cache::add("blacklist:$payload->jti", $payload->exp);
    }
}
