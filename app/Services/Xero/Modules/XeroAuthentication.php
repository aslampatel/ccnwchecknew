<?php

namespace App\Services\Xero\Modules;

use App\Models\XeroTenant;
use App\Models\XeroToken;
use Calcinai\OAuth2\Client\Provider\Xero;
use League\OAuth2\Client\Token\AccessTokenInterface;

class XeroAuthentication
{
    protected $provider;

    public function __construct()
    {
        $this->provider = new Xero([
            'clientId' => env('XERO_CLIENT_ID'),
            'clientSecret' => env('XERO_CLIENT_SECRET'),
            'redirectUri' => env('XERO_REDIRECT_URI'),
        ]);
    }

    public function getToken($xeroCode)
    {
        $token = $this->provider->getAccessToken('authorization_code', [
            'code' =>  $xeroCode->code,
        ]);

        self::createXeroToken($token);
        $this->getTenants($token);
    }


    public function getTenants(AccessTokenInterface $token)
    {
        $tenants = $this->provider->getTenants($token);
        // the might be 2 different tenants
        foreach ($tenants as $tenant) {
            XeroTenant::firstOrCreate(
                [
                    'xero_tenant_id' => $tenant->tenantId,
                ],
                [
                    'name' => null,
                ]
            );
        }
    }


    public function generateNewAccessToken(XeroToken $xeroToken): XeroToken
    {
        $token = $this->provider->getAccessToken('refresh_token', [
            'refresh_token' => $xeroToken->refresh_token
        ]);

        return self::createXeroToken($token);
    }


    private static function createXeroToken(AccessTokenInterface $token): XeroToken
    {
        return XeroToken::create([
            'refresh_token' => $token->getRefreshToken() ?? null,
            'access_token' => $token->getToken(),
            'expires_in' => $token->getExpires(),
            'scope' => $token->getValues()['scope'],
            'token_type' => $token->getValues()['token_type'],
            'id_token' => $token->getValues()['id_token'],
            // 'company_id' => $companyId ?? 1,
        ]);
    }
}
