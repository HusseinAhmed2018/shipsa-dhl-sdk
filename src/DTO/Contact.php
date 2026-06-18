<?php

namespace Shipsa\DhlSdk\DTO;

class Contact
{
    public function __construct(
        public readonly string $phone,
        public readonly string $companyName,
        public readonly string $fullName,
        public readonly string $email = '',
        public readonly string $mobilePhone = '',
    ) {
    }

    public function toArray(): array
    {
        return array_filter([
            'phone' => $this->phone,
            'companyName' => $this->companyName,
            'fullName' => $this->fullName,
            'email' => $this->email,
            'mobilePhone' => $this->mobilePhone,
        ], fn ($value) => $value !== '');
    }
}
