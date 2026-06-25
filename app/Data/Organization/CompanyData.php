<?php

namespace App\Data\Organization;

final readonly class CompanyData
{
    public function __construct(
        public string $code,
        public string $name,
        public ?string $legalName,
        public ?string $registrationNumber,
        public ?string $taxNumber,
        public string $baseCurrency,
        public string $timezone,
        public string $locale,
        public string $status,
        public ?string $addressLine1,
        public ?string $addressLine2,
        public ?string $city,
        public ?string $state,
        public ?string $postalCode,
        public ?string $country,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromArray(array $payload): self
    {
        return new self(
            code: strtoupper((string) $payload['code']),
            name: (string) $payload['name'],
            legalName: $payload['legal_name'] ?? null,
            registrationNumber: $payload['registration_number'] ?? null,
            taxNumber: $payload['tax_number'] ?? null,
            baseCurrency: strtoupper((string) ($payload['base_currency'] ?? 'PHP')),
            timezone: (string) ($payload['timezone'] ?? 'Asia/Manila'),
            locale: (string) ($payload['locale'] ?? 'en'),
            status: (string) ($payload['status'] ?? 'active'),
            addressLine1: $payload['address_line_1'] ?? null,
            addressLine2: $payload['address_line_2'] ?? null,
            city: $payload['city'] ?? null,
            state: $payload['state'] ?? null,
            postalCode: $payload['postal_code'] ?? null,
            country: $payload['country'] ?? null,
        );
    }
}
