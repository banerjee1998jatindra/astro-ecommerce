<?php


namespace App\Integrations;

use Illuminate\Support\Facades\Http;

class ApiClient
{
    protected function client($token = null)
    {
        $http = Http::baseUrl(config('app.base_url'))
            ->timeout(config('app.timeout'))
            ->acceptJson();

        if ($token) {
            $http = $http->withToken($token);
        }

        return $http;
    }

    protected function get(string $url, array $params = [], $token = null)
    {
        return $this->client($token)->get($url, $params)->throw()->json();
    }

    protected function post(string $url, array $data = [], $token = null)
    {
        return $this->client($token)->post($url, $data)->throw()->json();
    }
}
