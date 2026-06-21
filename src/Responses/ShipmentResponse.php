<?php

namespace Shipsa\DhlSdk\Responses;

class ShipmentResponse
{
    public function __construct(
        protected string $trackingNumber,
        protected string $dispatchConfirmationNumber,
        protected ?string $trackingUrl,
        protected ?string $cancelPickupUrl,
        protected ?string $labelPdf,
        protected array $packages = [],
        protected array $rawResponse = [],
    ) {
    }

    public function getTrackingNumber(): string
    {
        return $this->trackingNumber;
    }

    public function getDispatchConfirmationNumber(): string
    {
        return $this->dispatchConfirmationNumber;
    }

    public function getTrackingUrl(): ?string
    {
        return $this->trackingUrl;
    }

    public function getLabelPdf(): ?string
    {
        return $this->labelPdf;
    }

    public function getPackages(): array
    {
        return $this->packages;
    }

    public function toArray(): array
    {
        return $this->rawResponse;
    }
}