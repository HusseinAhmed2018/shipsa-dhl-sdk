<?php

namespace Shipsa\DhlSdk\DTO;

class Package
{
    public function __construct(
        public float $weight,
        public float $height,
        public float $length,
        public float $width
    ) {}

    public function toArray(): array
    {
        return [
            'weight' => $this->weight,
            'dimensions' => [
                'length' => $this->length,
                'width' => $this->width,
                'height' => $this->height,
            ],
        ];
    }
}