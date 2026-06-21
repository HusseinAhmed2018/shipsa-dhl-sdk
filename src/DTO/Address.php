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
        $result = [
            'addressLine1' => $this->addressLine1,
            'countryCode' => $this->countryCode,
            'postalCode' => $this->postalCode,
            'cityName' => $this->cityName,
        ];

        if ($this->addressLine2 !== '') {
            $result['addressLine2'] = $this->addressLine2;
        }

        if ($this->addressLine3 !== '') {
            $result['addressLine3'] = $this->addressLine3;
        }

        if ($this->countyName !== '') {
            $result['countyName'] = $this->countyName;
        }

        if ($this->provinceCode !== '') {
            $result['provinceCode'] = $this->provinceCode;
        }

        return $result;
    }
}