<?php

namespace App\Traits;

use App\Models\OClient;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Symfony\Component\HttpKernel\Exception\HttpException;

trait GeneratesApiToken
{

    public function requestAccessToken(string $username, string $password)
    {
        $http = new Client();
        $oClient = OClient::where(['password_client' => 1])->first();
        try {
            $response = $http->post(url('/oauth/token'), [
                'form_params' => [
                    'grant_type' => 'password',
                    'client_id' => $oClient->id,
                    'client_secret' => $oClient->secret,
                    'username' => $username,
                    'password' => $password,
                    'scope' => '*',
                ],
            ]);
            return json_decode((string) $response->getBody(), true);
        } catch (GuzzleException $exception) {
            return $exception->getMessage();
        }
    }

    public function refreshAuthToken(string $refreshToken)
    {
        $http = new Client();
        $oClient = OClient::where('password_client', 1)->first();
        try {
            $response = $http->post(url('oauth/token'), [
                'form_params' => [
                    'grant_type' => 'refresh_token',
                    'refresh_token' => $refreshToken,
                    'client_id' => $oClient->id,
                    'client_secret' => $oClient->secret,
                ],
            ]);
            return json_decode((string) $response->getBody(), true);
        } catch (GuzzleException $e) {
            if ($e->getCode() === 401) {
                throw new HttpException($e->getCode(), 'Either refresh token is expired or revoked');
            }
        }
    }
}
