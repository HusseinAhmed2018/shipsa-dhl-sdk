<?php

namespace Shipsa\DhlSdk;

use Shipsa\DhlSdk\Http\DHLClient;
use Shipsa\DhlSdk\Services\RateService;
use Shipsa\DhlSdk\Services\ShipmentService;

class DHL
{
    private DHLClient $client;

    public function __construct(
        private string $apiKey,
        private string $secret,
        private bool $sandbox = true
    ) {
        $this->client = new DHLClient($this->apiKey, $this->secret, $this->sandbox);
    }

    public function rate(): RateService
    {
        return new RateService($this->client);
    }

    public function shipment(): ShipmentService
    {
        return new ShipmentService($this->client);
    }
}
