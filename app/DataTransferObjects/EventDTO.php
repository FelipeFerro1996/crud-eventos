<?php

namespace App\DataTransferObjects;

class EventDTO
{
    public function __construct(
        public readonly string $title,
        public readonly ?string $description,
        public readonly string $event_datetime,
        public readonly string $location,
        public readonly ?int $capacity = null,
        public readonly string $status = 'active',
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            title: $data['title'],
            description: $data['description'] ?? null,
            event_datetime: $data['event_datetime'],
            location: $data['location'],
            capacity: $data['capacity'] ?? null,
            status: $data['status'] ?? 'active',
        );
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
