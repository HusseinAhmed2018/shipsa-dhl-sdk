<?php

namespace Shipsa\DhlSdk\Responses;

class ShipmentResponse
{
    public function __construct(
        protected string $trackingNumber,
        protected string $dispatchConfirmationNumber,
        protected ?string $trackingUrl,
        protected ?string $labelPdf,
        protected array $packages = [],
        protected array $rawResponse = [],
    ) {
    }

    public static function fromArray(array $response): self
    {
        return new self(
            trackingNumber: data_get($response,'shipmentTrackingNumber'),
            dispatchConfirmationNumber: data_get($response,'dispatchConfirmationNumber'),
            trackingUrl: data_get($response,'trackingUrl'),
            labelPdf: data_get($response,'documents.0.content'),
            packages: data_get($response,'packages',[]),
            rawResponse: $response
        );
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