<?php

declare(strict_types=1);

namespace App\DTOs;

final readonly class CreateListingData
{
    public function __construct(
        public int $propertyId,
        public string $price,
        public ?string $description,
        public string $status,
        public int $sellerId,
    ) {}

    public static function fromArray(array $data, int $sellerId): self
    {
        return new self(
            propertyId: (int) $data['property_id'],
            price: (string) $data['price'],
            description: $data['description'] ?? null,
            status: $data['status'] ?? 'draft',
            sellerId: $sellerId,
        );
    }

    public function toArray(): array
    {
        return [
            'property_id' => $this->propertyId,
            'price' => $this->price,
            'description' => $this->description,
            'status' => $this->status,
            'seller_id' => $this->sellerId,
        ];
    }
}
