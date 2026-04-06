<?php

namespace App\DataTransferObjects;

class RegisterForEventDTO
{
    public function __construct(
        public int $event_id,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            event_id: $data['event_id'],
        );
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
