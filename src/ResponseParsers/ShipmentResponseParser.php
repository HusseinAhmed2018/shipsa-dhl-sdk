<?php

namespace Shipsa\DhlSdk\ResponseParsers;

use Shipsa\DhlSdk\Responses\ShipmentResponse;

class ShipmentResponseParser
{
    public function __construct(private array $response)
    {
    }

    public function parse(): ShipmentResponse
    {
        return new ShipmentResponse(
            trackingNumber: $this->response['shipmentTrackingNumber'],
            dispatchConfirmationNumber: $this->response['dispatchConfirmationNumber'],
            trackingUrl: $this->response['trackingUrl'],
            cancelPickupUrl: $this->response['cancelPickupUrl'],
            labelPdf: $this->getLabelPdf($this->response),
            packages: $this->response['packages'] ?? [],
            rawResponse: $this->response,
        );
    }

    public function getLabelPdf(array $response): string
    {
        $labelPdf = '';
        foreach ($response['documents'] as $document) {
            if ($document['typeCode'] === 'label' && $document['imageFormat'] === 'PDF') {
                $labelPdf = base64_decode($document['content'], true);
            }
        }

        return $labelPdf;
    }
}