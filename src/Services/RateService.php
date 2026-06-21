<?php

namespace Shipsa\DhlSdk\Services;

use DateTimeImmutable;
use DateTimeInterface;
use Shipsa\DhlSdk\DTO\Package;
use Shipsa\DhlSdk\DTO\RateAddress;
use Shipsa\DhlSdk\Exceptions\DHLException;
use Shipsa\DhlSdk\Http\DHLClient;
use Shipsa\DhlSdk\ResponseParsers\RateResponseParser;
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
    protected string $unitOfMeasurement = 'metric';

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
        $response = $this->client->get('rates',$this->prepareQuery());

        return (new RateResponseParser($response))->parse();
    }

    public function getCheapestRate(?string $currency = null): ?RateResponse
    {
        return collect($this->getRates())
            ->filter(function (RateResponse $rate) use ($currency) {

                if ($rate->getTotalPrice() <= 0) {
                    return false;
                }

                if ($currency !== null && $rate->getCurrency() !== $currency) {
                    return false;
                }

                return true;

            })
            ->sortBy(fn (RateResponse $rate) => $rate->getTotalPrice())
            ->first();
    }

    protected function prepareQuery(): array
    {
        return [
            'accountNumber'     => $this->accountNumber,
            'originCountryCode' => $this->originAddress->countryCode,
            'originCityName' => $this->originAddress->cityName,
            'originPostalCode' => $this->originAddress->postalCode,
            'destinationCountryCode' => $this->destinationAddress->countryCode,
            'destinationCityName' => $this->destinationAddress->cityName,
            'destinationPostalCode' => $this->destinationAddress->postalCode,
            'weight' => (string) $this->package->weight,
            'length' => (string) $this->package->length,
            'height' => (string) $this->package->height,
            'width' => (string) $this->package->width,
            'plannedShippingDate' => $this->plannedShippingDate->format('Y-m-d'),
            'isCustomsDeclarable' => $this->customsDeclarable ? 'true' : 'false',
            'unitOfMeasurement' => $this->unitOfMeasurement,
            'nextBusinessDay' => $this->nextBusinessDay ? 'true' : 'false',
        ];
    }
}
