<?php

namespace Shipsa\DhlSdk\DTO;

class Incoterm
{
    private const ALLOWED_KEYWORDS = [
        'EXW', // ExWorks
        'FCA', // Free Carrier
        'CPT', // Carriage Paid To
        'CIP', // Carriage and Insurance Paid To
        'DPU', // Delivered at Place Unloaded
        'DAP', // Delivered at Place
        'DDP', // Delivered Duty Paid
        'FAS', // Free Alongside Ship
        'FOB', // Free on Board
        'CFR', // Cost and Freight
        'CIF', // Cost, Insurance and Freight
    ];

    public function __construct(
        private string $incoterm,
    ) {
    }

    public function __toString(): string
    {
        return $this->incoterm;
    }
}