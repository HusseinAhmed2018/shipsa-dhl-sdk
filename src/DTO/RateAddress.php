<?php

namespace Shipsa\DhlSdk\DTO;

class RateAddress
{
    public function __construct(
        public string $countryCode,
        public string $cityName,
        public string $postalCode,
        public ?string $addressLine1 = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'countryCode'   =>$this->countryCode,
            'cityName'      =>$this->cityName,
            'postalCode'    =>$this->postalCode,
            'addressLine1'  =>$this->addressLine1,
        ];
    }
}