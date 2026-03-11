<?php

namespace App\Integrations;

class AuthService extends ApiClient
{
    public function login(array $credentials)
    {
        return $this->post('login', $credentials);
    }

    public function profile(string $token)
    {
        return $this->get('profile', [], $token);
    }

    public function logout(string $token)
    {
        return $this->post('logout', [], $token);
    }

    public function refresh(string $token)
    {
        return $this->post('refresh', [], $token);
    }

    public function addressSave(array $data, string $token)
    {
        return $this->post('address-save', $data, $token);
    }
    public function register(array $data)
    {
        return $this->post('register', $data);
    }

    public function addressGet(string $token)
    {
        return $this->get('address-get',[], $token);
    }
}
