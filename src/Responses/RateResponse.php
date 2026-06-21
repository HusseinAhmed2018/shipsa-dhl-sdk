<?php

namespace Shipsa\DhlSdk\Responses;

use Carbon\Carbon;
use DateTimeImmutable;

class RateResponse
{
    public function __construct(
        protected string $productName,
        protected string $productCode,
        protected string $localProductCode,
        protected string $localProductCountryCode,
        protected bool $isCustomerAgreement,
        protected float $weightVolumetric,
        protected float $weightProvided,
        protected float $totalPrice,
        protected string $currency,
        protected DateTimeImmutable $estimatedDeliveryDateAndTime,
        protected DateTimeImmutable $pricingDate,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            productName: $data['productName'],
            productCode: $data['productCode'],
            totalPrice: $data['totalPrice'][0]['price'],
            currency: $data['totalPrice'][0]['currencyType'],
            estimatedDeliveryDateAndTime: new DateTimeImmutable(
                $data['deliveryCapabilities']['estimatedDeliveryDateAndTime']
            )
        );
    }

    public function getProductName(): string
    {
        return $this->productName;
    }

    public function getProductCode(): string
    {
        return $this->productCode;
    }

    public function getLocalProductCode(): string
    {
        return $this->localProductCode;
    }

    public function getLocalProductCountryCode(): string
    {
        return $this->localProductCountryCode;
    }

    public function isCustomerAgreement(): bool
    {
        return $this->isCustomerAgreement;
    }

    public function getWeightVolumetric(): float
    {
        return $this->weightVolumetric;
    }

    public function getWeightProvided(): float
    {
        return $this->weightProvided;
    }

    public function getTotalPrice(): float
    {
        return $this->totalPrice;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function getEstimatedDeliveryDateAndTime(): DateTimeImmutable
    {
        return $this->estimatedDeliveryDateAndTime;
    }

    public function getEstimatedDays(): int
    {
        return max(
            1,
            now()->diffInDays(
                Carbon::instance($this->estimatedDeliveryDateAndTime),
                false
            )
        );
    }

    public function getPricingDate(): DateTimeImmutable
    {
        return $this->pricingDate;
    }
}