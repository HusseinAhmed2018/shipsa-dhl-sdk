<?php

namespace Shipsa\DhlSdk\DTO;

class Address
{
    public function __construct(
        protected string $addressLine1,
        protected string $countryCode,
        protected string $postalCode,
        protected string $cityName,
        protected string $addressLine2 = '',
        protected string $addressLine3 = '',
        protected string $countyName = '',
        protected string $provinceCode = ''
    ) {}

    public function toArray(): array
    {
        return [
            'countryCode'=>$this->countryCode,
            'cityName'=>$this->cityName,
            'postalCode'=>$this->postalCode,
            'addressLine1'=>$this->addressLine1,
        ];
    }
}