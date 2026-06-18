<?php

namespace Shipsa\DhlSdk\Services;

use DateTimeImmutable;
use DateTimeInterface;
use Shipsa\DhlSdk\DTO\Account;
use Shipsa\DhlSdk\DTO\Address;
use Shipsa\DhlSdk\DTO\Contact;
use Shipsa\DhlSdk\DTO\Incoterm;
use Shipsa\DhlSdk\DTO\Package;
use Shipsa\DhlSdk\Exceptions\DHLException;
use Shipsa\DhlSdk\Http\DHLClient;
use Shipsa\DhlSdk\Responses\ShipmentResponse;

class ShipmentService
{
    protected bool $pickupRequested = false;

    protected ?Address $pickupAddress = null;
    protected ?Contact $pickupContact = null;

    protected ?Address $shipperAddress = null;
    protected ?Contact $shipperContact = null;

    protected ?Address $receiverAddress = null;
    protected ?Contact $receiverContact = null;

    protected array $packages = [];

    protected array $accounts = [];

    protected ?string $description = null;

    protected ?Incoterm $incoterm = null;

    protected ?string $productCode = null;

    protected bool $customsDeclarable = false;

    protected ?DateTimeInterface $plannedShippingDate = null;

    public function __construct(protected DHLClient $client)
    {
    }

    public function createShipment(): ShipmentResponse
    {
        $response = $this->client->post('/shipments', $this->prepareQuery());

        return ShipmentResponse::fromArray($response);
    }

    public function setPickup(
        bool $isRequested,
        string $closeTime = '16:00',
        string $location = 'reception'
    ): self {

        $this->pickupRequested = $isRequested;

        return $this;
    }

    public function setPlannedShippingDateAndTime(
        DateTimeInterface $date
    ): self {

        $this->plannedShippingDate = $date;

        return $this;
    }

    public function setPickupDetails(
        Address $address,
        Contact $contact
    ): self {

        $this->pickupAddress = $address;
        $this->pickupContact = $contact;

        return $this;
    }

    public function setShipperDetails(
        Address $address,
        Contact $contact
    ): self {

        $this->shipperAddress = $address;
        $this->shipperContact = $contact;

        return $this;
    }

    public function setReceiverDetails(
        Address $address,
        Contact $contact
    ): self {

        $this->receiverAddress = $address;
        $this->receiverContact = $contact;

        return $this;
    }

    public function setPackages(array $packages): self
    {
        $this->packages = $packages;

        return $this;
    }

    public function setAccounts(array $accounts): self
    {
        $this->accounts = $accounts;

        return $this;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function setProductCode(string $code): self
    {
        $this->productCode = $code;

        return $this;
    }

    public function setIncoterm(Incoterm $incoterm): self
    {
        $this->incoterm = $incoterm;

        return $this;
    }

    public function isCustomsDeclarable(
        bool $value
    ): self {

        $this->customsDeclarable = $value;

        return $this;
    }

    protected function prepareQuery(): array
    {
        return [

            'plannedShippingDateAndTime' =>
                $this->plannedShippingDate?->format('Y-m-d\TH:i:s\GMTP'),

            'pickup' => [
                'isRequested' => $this->pickupRequested
            ],

            'productCode' => $this->productCode,

            'accounts' => collect($this->accounts)
                ->map(fn($a) => $a->toArray())
                ->values()
                ->all(),

            'customerDetails' => [

                'shipperDetails' => [
                    'postalAddress' => $this->shipperAddress->toArray(),
                    'contactInformation' => $this->shipperContact->toArray(),
                ],

                'receiverDetails' => [
                    'postalAddress' => $this->receiverAddress->toArray(),
                    'contactInformation' => $this->receiverContact->toArray(),
                ],

            ],

            'content' => [
                'packages' => collect($this->packages)
                    ->map(fn($p) => $p->toArray())
                    ->values()
                    ->all(),

                'description' => $this->description,

                'isCustomsDeclarable' => $this->customsDeclarable,
            ],

            'valueAddedServices' => [],
        ];
    }
}
