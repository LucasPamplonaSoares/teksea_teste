<?php

namespace App\Services;

use GuzzleHttp\Client;

class GoogleAnalyticsService
{
    protected $client;
    protected $accessToken;
    protected $propertyId;

    public function __construct()
    {
        $this->client = new Client();
        $this->propertyId = env('ANALYTICS_PROPERTY_ID'); // Coloque no .env

        $this->accessToken = $this->getAccessToken();
    }

    protected function getAccessToken()
    {
        $serviceAccountPath = storage_path('app/analytics/service-account-credentials.json');
        $credentials = json_decode(file_get_contents($serviceAccountPath), true);

        $jwtHeader = ['alg' => 'RS256','typ' => 'JWT'];
        $jwtClaim = [
            'iss' => $credentials['client_email'],
            'scope' => 'https://www.googleapis.com/auth/analytics.readonly',
            'aud' => $credentials['token_uri'],
            'exp' => time() + 3600,
            'iat' => time(),
        ];

        $jwtHeaderEncoded = $this->base64urlEncode(json_encode($jwtHeader));
        $jwtClaimEncoded  = $this->base64urlEncode(json_encode($jwtClaim));

        $signature = '';
        openssl_sign($jwtHeaderEncoded.'.'.$jwtClaimEncoded, $signature, $credentials['private_key'], 'SHA256');

        $jwt = $jwtHeaderEncoded.'.'.$jwtClaimEncoded.'.'.$this->base64urlEncode($signature);

        $response = $this->client->post($credentials['token_uri'], [
            'form_params' => [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $jwt,
            ]
        ]);

        $tokenData = json_decode($response->getBody(), true);

        return $tokenData['access_token'];
    }

    protected function base64urlEncode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    public function getLast30DaysVisits()
    {
        $response = $this->client->post(
            "https://analyticsdata.googleapis.com/v1beta/properties/{$this->propertyId}:runReport",
            [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->accessToken,
                    'Content-Type'  => 'application/json',
                ],
                'json' => [
                    "dimensions" => [
                        ["name" => "date"]
                    ],
                    "metrics" => [
                        ["name" => "activeUsers"]
                    ],
                    "dateRanges" => [
                        ["startDate" => "30daysAgo", "endDate" => "today"]
                    ]
                ]
            ]
        );

        $data = json_decode($response->getBody(), true);

        $visits = [];
        if (!empty($data['rows'])) {
            foreach ($data['rows'] as $row) {
                $visits[$row['dimensionValues'][0]['value']] = $row['metricValues'][0]['value'];
            }
        }

        return $visits;
    }

    public function getTotalLast30DaysVisits()
    {
        $visits = $this->getLast30DaysVisits();
        return array_sum($visits);
    }
}
