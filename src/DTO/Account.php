<?php

namespace Shipsa\DhlSdk\DTO;

class Account
{
    public function __construct(
        protected string $typeCode,
        protected string $number,
    ) {}

    public function toArray(): array
    {
        return [
            'typeCode'  =>  $this->typeCode,
            'number'    =>  $this->number,
        ];
    }
}