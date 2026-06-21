<?php

namespace Shipsa\DhlSdk\ResponseParsers;

use DateTimeImmutable;
use RuntimeException;
use Shipsa\DhlSdk\Responses\RateResponse;

class RateResponseParser
{
    public const DEFAULT_CURRENCY = 'EUR';

    public function __construct(
        protected array $response
    ) {
    }

    public function parse(): array
    {
        $rates = [];

        if (! isset($this->response['products']) || ! is_iterable($this->response['products'])) {
            return $rates;
        }

        foreach ($this->response['products'] as $product) {
            $rates[] = $this->parseRate($product);
        }

        return $rates;
    }

    protected function parseRate(array $rate): RateResponse
    {
        [$totalPrice, $currency] = $this->parseTotalPrice(
            $rate['totalPrice']
        );

        return new RateResponse(
            productName: (string) $rate['productName'],
            productCode: (string) $rate['productCode'],
            localProductCode: (string) $rate['localProductCode'],
            localProductCountryCode: (string) $rate['localProductCountryCode'],
            isCustomerAgreement: (bool) $rate['isCustomerAgreement'],
            weightVolumetric: (float) $rate['weight']['volumetric'],
            weightProvided: (float) $rate['weight']['provided'],
            totalPrice: $totalPrice,
            currency: $currency,
            estimatedDeliveryDateAndTime: new DateTimeImmutable(
                $rate['deliveryCapabilities']['estimatedDeliveryDateAndTime']
            ),
            pricingDate: new DateTimeImmutable(
                $rate['pricingDate']
            ),
        );
    }

    protected function parseTotalPrice(array $prices): array
    {
        foreach ($prices as $price) {

            if ($price['currencyType'] !== 'BILLC') {
                continue;
            }

            $amount = (float) $price['price'];

            if (! isset($price['priceCurrency']) && $amount == 0.0) {
                return [0.0, self::DEFAULT_CURRENCY];
            }

            return [
                $amount,
                (string) $price['priceCurrency'],
            ];
        }

        throw new RuntimeException(
            'Total price of type BILLC not found.'
        );
    }
}