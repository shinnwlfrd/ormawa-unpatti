<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SSOService
{
    protected string $baseUrl;
    protected string $clientId;
    protected string $clientSecret;
    protected string $redirectUri;

    public function __construct()
    {
        $this->baseUrl = config('sso.base_url');
        $this->clientId = config('sso.client_id');
        $this->clientSecret = config('sso.client_secret');
        $this->redirectUri = config('sso.redirect_uri');
    }

    /**
     * Build authorization URL for SSO redirect.
     */
    public function getAuthorizationUrl(string $state): string
    {
        $params = http_build_query([
            'client_id' => $this->clientId,
            'redirect_uri' => $this->redirectUri,
            'response_type' => 'code',
            'scope' => '',
            'state' => $state,
            'prompt' => 'login',
        ]);

        return $this->baseUrl . config('sso.endpoints.authorize') . '?' . $params;
    }

    /**
     * Exchange authorization code for access token.
     */
    public function getAccessToken(string $code): ?array
    {
        try {
            $response = Http::asForm()->post($this->baseUrl . config('sso.endpoints.token'), [
                'grant_type' => 'authorization_code',
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'redirect_uri' => $this->redirectUri,
                'code' => $code,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('SSO Token Exchange Failed', ['response' => $response->body()]);
            return null;
        } catch (\Exception $e) {
            Log::error('SSO Token Error', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Get user info from SSO using access token.
     * Hits /api/me/roles with client_id parameter.
     */
    public function getUserInfo(string $accessToken): ?array
    {
        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $accessToken,
            ])->get($this->baseUrl . config('sso.endpoints.user_info'), [
                'client_id' => $this->clientId,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('SSO User Info Failed', ['response' => $response->body()]);
            return null;
        } catch (\Exception $e) {
            Log::error('SSO User Info Error', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Logout from SSO (GET request to /api/logmeout).
     */
    public function logout(string $accessToken): bool
    {
        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $accessToken,
            ])->get($this->baseUrl . config('sso.endpoints.logout'));

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('SSO Logout Error', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Get the SSO logout URL for browser redirect.
     */
    public function getLogoutUrl(): string
    {
        return $this->baseUrl . config('sso.endpoints.logout');
    }

    /**
     * Check if an email is a valid SSO UNPATTI account.
     * Used when superadmin adds org admin emails.
     */
    public function checkUser(string $email): ?array
    {
        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
            ])->get($this->baseUrl . config('sso.endpoints.check_user'), [
                'email' => $email,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            return null;
        } catch (\Exception $e) {
            Log::error('SSO Check User Error', ['error' => $e->getMessage()]);
            return null;
        }
    }
}
