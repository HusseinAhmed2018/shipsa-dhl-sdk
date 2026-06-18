<?php

namespace Shipsa\DhlSdk\Responses;

use DateTimeImmutable;

class RateResponse
{
    public function __construct(
        protected string $productName,
        protected float $totalPrice,
        protected string $currency,
        protected ?DateTimeImmutable $estimatedDeliveryDateAndTime,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            productName: $data['productName'],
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

    public function getTotalPrice(): float
    {
        return $this->totalPrice;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function getEstimatedDeliveryDateAndTime(): ?DateTimeImmutable
    {
        return $this->estimatedDeliveryDateAndTime;
    }
}