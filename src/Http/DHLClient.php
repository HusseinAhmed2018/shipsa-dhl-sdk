<?php

namespace Shipsa\DhlSdk\Http;

use GuzzleHttp\Client;
use Ramsey\Uuid\Uuid;

class DHLClient
{
    protected const URI_PRODUCTION = 'https://express.api.dhl.com/mydhlapi/';
    protected const URI_TEST = 'https://express.api.dhl.com/mydhlapi/test/';

    protected string $baseUri;

    protected string $lastMessageReference;

    protected Client $client;
    public function __construct(
        protected string $username,
        protected string $password,
        protected bool $testMode
    ) {
        $this->baseUri = $this->testMode ? self::URI_TEST : self::URI_PRODUCTION;

        $this->client = new Client([
            'base_uri' => $this->baseUri,
            'auth' => [$this->username, $this->password],
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    public function get(string $endpoint, array $query): array
    {
        $response = $this->client->get($endpoint, [
            'query' => $query,
        ]);

        return json_decode($response->getBody()->getContents(), true);
    }

    public function post(string $endpoint, array $payload): array
    {
        $response = $this->client->post($endpoint, [
            'json' => $payload,
        ]);

        return json_decode($response->getBody()->getContents(), true);
    }

    protected function generateMessageReference(): string
    {
        $this->lastMessageReference = Uuid::uuid6()->toString();

        return $this->lastMessageReference;
    }

    protected function getRequestOptions(string $queryType, array $query): array
    {
        $requestOptions = [
            'base_uri' => $this->baseUri,
            'auth' => [$this->username, $this->password],
            'headers' => [
                'Content-Type' => 'application/json',
                'Message-Reference' => $this->generateMessageReference(),

            ],
        ];

        if ($queryType === "GET") {
            $requestOptions['query'] = $query;
        } else {
            $requestOptions['json'] = $query;
        }

        return $requestOptions;
    }
}
