<?php

namespace Shipsa\DhlSdk\DTO;

class LineItem
{
    public function __construct(
        protected int $number,
        protected string $description,
        protected float $price,
        protected int|float $quantity,
        protected float $netWeight,
        protected float $grossWeight,
        protected string $commodityCode = '711300000000', // قيمة افتراضية لو أحببت
        protected string $manufacturerCountry = 'SA',
        protected string $unitOfMeasurement = 'PCS'
    ) {}

    public function toArray(): array
    {
        return [
            'number'        => $this->number,
            'description'   => $this->description,
            'price'         => $this->price,
            'weight' => [
                'netValue'   => $this->netWeight,
                'grossValue' => $this->grossWeight,
            ],
            'quantity' => [
                'value'             => $this->quantity,
                'unitOfMeasurement' => $this->unitOfMeasurement,
            ],
            'commodityCodes' => [
                ["typeCode" => "outbound", "value" => $this->commodityCode],
                ["typeCode" => "inbound", "value" => $this->commodityCode]
            ],
            'manufacturerCountry' => $this->manufacturerCountry,
        ];
    }
}