<?php

namespace Shipsa\DhlSdk\Services;

use DateTimeImmutable;
use DateTimeInterface;
use Shipsa\DhlSdk\DTO\Package;
use Shipsa\DhlSdk\DTO\RateAddress;
use Shipsa\DhlSdk\Exceptions\DHLException;
use Shipsa\DhlSdk\Http\DHLClient;
use Shipsa\DhlSdk\Responses\RateResponse;

class RateService
{
    protected ?string $accountNumber = null;

    protected ?RateAddress $originAddress = null;

    protected ?RateAddress $destinationAddress = null;

    protected ?DateTimeInterface $plannedShippingDate = null;

    protected ?Package $package = null;

    protected bool $nextBusinessDay = false;

    protected bool $customsDeclarable = false;

    public function __construct(
        protected DHLClient $client
    ) {}

    public function setAccountNumber(string $number): self
    {
        $this->accountNumber = $number;

        return $this;
    }

    public function setOriginAddress(RateAddress $address): self
    {
        $this->originAddress = $address;

        return $this;
    }

    public function setDestinationAddress(RateAddress $address): self
    {
        $this->destinationAddress = $address;

        return $this;
    }

    public function setPlannedShippingDate(DateTimeInterface $date): self
    {
        $this->plannedShippingDate = $date;

        return $this;
    }

    public function setPackage(Package $package): self
    {
        $this->package = $package;

        return $this;
    }

    public function setNextBusinessDay(bool $value): self
    {
        $this->nextBusinessDay = $value;

        return $this;
    }

    public function setCustomsDeclarable(bool $value): self
    {
        $this->customsDeclarable = $value;

        return $this;
    }

    public function getRates(): array
    {
        $response = $this->client->post('/rates',$this->prepareQuery());

        return $response;
    }

    public function getRates2(): array
    {
        $response = $this->client->post('/rates',$this->prepareQuery());

        return collect($response['products'] ?? [])->map(fn ($rate) => RateResponse::fromArray($rate))->all();
    }

    protected function prepareQuery(): array
    {
        return [
            'customerDetails' => [
                'shipperDetails' => [
                    'postalCode' => $this->originAddress->postalCode,
                    'cityName' => $this->originAddress->cityName,
                    'countryCode' => $this->originAddress->countryCode,
                ],
                'receiverDetails' => [
                    'postalCode' => $this->destinationAddress->postalCode,
                    'cityName' => $this->destinationAddress->cityName,
                    'countryCode' => $this->destinationAddress->countryCode,
                ],
            ],

            'accounts' => [
                [
                    'typeCode' => 'shipper',
                    'number' => $this->accountNumber,
                ]
            ],

            'plannedShippingDateAndTime' =>
                $this->plannedShippingDate?->format('Y-m-d\TH:i:s\GMTP'),

            'unitOfMeasurement' => 'metric',

            'isCustomsDeclarable' => $this->customsDeclarable,

            'nextBusinessDay' => $this->nextBusinessDay,

            'packages' => [
                $this->package->toArray()
            ],
        ];
    }
}
