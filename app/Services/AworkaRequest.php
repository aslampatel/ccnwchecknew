<?php


namespace App\Services;


class AworkaRequest
{
    protected $client;


    protected $provider;

    protected $accessToken;

    public function __construct()
    {
        $this->provider = new \League\OAuth2\Client\Provider\GenericProvider([
            'clientId'                => '66fac6e3064ea1634b062480c25316fa9cadded6541de5df2001800130668f48',    // The client ID assigned to you by the provider
            'clientSecret'            => 'd2f7eecc3373d9726a18882791baf94b6171d895252ae41789dbd81e3837f064',   // The client password assigned to you by the provider
            'redirectUri'             => 'http://captya.2mm.io',
            'urlAuthorize'            => 'https://app.aworka.com/oauth/authorize',
            'urlAccessToken'          => 'https://app.aworka.com/oauth/token',
            'urlResourceOwnerDetails' => ''
        ]);

        $this->accessToken = json_decode(json_encode($this->provider->getAccessToken('password', [
            'username' => 'receivable@ccnw.com.au',
            'password' => 'ccnwpword1'
        ])));


        $this->client = new \GuzzleHttp\Client();
    }

    /**
     * @param $response
     * @return mixed
     */
    public function parseResponse($response)
    {
        return json_decode($response->getBody()->getContents());
    }

    public function getHeaders(): array
    {
        return [
            'Authorization' => "Bearer {$this->accessToken->access_token}",
            'Accept' => 'application/json',
        ];
    }

    public function get(string $endpoint)
    {
        $http_attributes = [
            'headers' => $this->getHeaders(),
        ];

        $response = $this->client->get(env('AWORKA_API_URL') . $endpoint, $http_attributes);

        return $this->parseResponse($response);
    }
}
