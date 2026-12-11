<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SSOService
{
    protected string $baseUrl;

    protected string $clientId;

    protected string $clientSecret;

    protected string $redirectUri;

    protected array $scopes;

    public function __construct()
    {
        $this->baseUrl = config('sso.siakad.base_url');
        $this->clientId = config('sso.siakad.client_id');
        $this->clientSecret = config('sso.siakad.client_secret');
        $this->redirectUri = config('sso.siakad.redirect_uri');
        $this->scopes = explode(',', config('sso.siakad.scopes', 'openid,profile,email'));
    }

    /**
     * Generate authorization URL (removed prompt=login for seamless SSO)
     */
    public function getAuthorizationUrl(): array
    {
        $state = Str::random(40);

        $params = http_build_query([
            'client_id' => $this->clientId,
            'redirect_uri' => $this->redirectUri,
            'response_type' => 'code',
            'scope' => implode(' ', $this->scopes),
            'state' => $state,
            // 'prompt' => 'login', // REMOVED for seamless SSO
        ]);

        $url = $this->baseUrl.config('sso.siakad.authorize_endpoint').'?'.$params;

        return [
            'url' => $url,
            'state' => $state,
        ];
    }

    /**
     * Exchange authorization code for tokens
     */
    public function exchangeCodeForTokens(string $code): ?array
    {
        try {
            $response = Http::asForm()->post(
                $this->baseUrl.config('sso.siakad.token_endpoint'),
                [
                    'grant_type' => 'authorization_code',
                    'client_id' => $this->clientId,
                    'client_secret' => $this->clientSecret,
                    'redirect_uri' => $this->redirectUri,
                    'code' => $code,
                ]
            );

            if ($response->failed()) {
                Log::error('SSO token exchange failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            }

            return $response->json();
        } catch (\Exception $e) {
            Log::error('SSO token exchange exception', ['error' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * Get the provider userinfo profile from `/api/me` using the same
     * access token.
     *
     * This endpoint is separate from `/api/me/roles`, which returns the
     * per-application payload (including per-application roles and
     * permissions). `/api/me` carries the LDAP identity of the account:
     * `ldapUnit` (the unit the account belongs to), `uuid`, and the source
     * account type (`role` and `type.role`, for example `mahasiswa`).
     * There is no `/oauth/userinfo` route on this provider (verified: 404),
     * so `/api/me` is the userinfo used alongside `/api/me/roles`.
     */
    public function getMeProfile(string $accessToken): ?array
    {
        try {
            $response = Http::acceptJson()
                ->withToken($accessToken)
                ->get($this->baseUrl.'/api/me');

            if ($response->failed()) {
                Log::error('SSO /api/me profile failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            }

            return $response->json();
        } catch (\Exception $e) {
            Log::error('SSO /api/me profile exception', ['error' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * Get user info from SSO using access token
     */
    public function getUserInfo(string $accessToken): ?array
    {
        try {
            $response = Http::withToken($accessToken)
                ->get($this->baseUrl.config('sso.siakad.userinfo_endpoint'), [
                    'client_id' => $this->clientId,
                ]);

            if ($response->failed()) {
                Log::error('SSO userinfo failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            }

            return $response->json();
        } catch (\Exception $e) {
            Log::error('SSO userinfo exception', ['error' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * Refresh access token
     */
    public function refreshToken(string $refreshToken): ?array
    {
        try {
            $response = Http::asForm()->post(
                $this->baseUrl.config('sso.siakad.token_endpoint'),
                [
                    'grant_type' => 'refresh_token',
                    'client_id' => $this->clientId,
                    'client_secret' => $this->clientSecret,
                    'refresh_token' => $refreshToken,
                ]
            );

            if ($response->failed()) {
                return null;
            }

            return $response->json();
        } catch (\Exception $e) {
            Log::error('SSO refresh token exception', ['error' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * Back-channel logout to invalidate SSO session
     */
    public function logout(string $accessToken): bool
    {
        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.$accessToken,
            ])->get($this->baseUrl.config('sso.siakad.logout_endpoint'));

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('SSO back-channel logout exception', ['error' => $e->getMessage()]);

            return false;
        }
    }

    /**
     * Get logout URL for front-channel redirect
     */
    public function getLogoutUrl(?string $redirectUrl = null): string
    {
        $params = $redirectUrl ? '?redirect_uri='.urlencode($redirectUrl) : '';

        return $this->baseUrl.config('sso.siakad.logout_endpoint').$params;
    }

    /**
     * Validate state parameter (CSRF protection)
     */
    public function validateState(?string $state, ?string $sessionState): bool
    {
        return $state && $sessionState && hash_equals($sessionState, $state);
    }

    /**
     * Get this application's registration and defined roles/permissions
     * from the SSO provider (`GET /api/apps/{client_id}/access`).
     *
     * The response carries the registered app (`app`), the roles defined
     * for it in SSO (`roles`, each `{id, name}`), and its permissions
     * (`permissions`, each `{id, name, roles}`). This is the catalogue the
     * per-user payload of `/api/me/roles` is drawn from; both are currently
     * empty for this application until an SSO admin defines and assigns
     * roles there.
     *
     * @return array{app: mixed, roles: mixed, permissions: mixed}|null
     */
    public function getAppAccess(string $accessToken): ?array
    {
        try {
            $response = Http::acceptJson()
                ->withToken($accessToken)
                ->get($this->baseUrl.'/api/apps/'.$this->clientId.'/access', [
                    'client_id' => $this->clientId,
                ]);

            if ($response->failed()) {
                Log::error('SSO app access failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            }

            return $response->json();
        } catch (\Exception $e) {
            Log::error('SSO app access exception', ['error' => $e->getMessage()]);

            return null;
        }
    }
}
