<?php

namespace App\DTOs;

class UpdateTaskDTO
{
    public function __construct(
        public ?string $name,
        public ?string $description,
        public ?string $priority
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            description: $data['description'] ?? null,
            priority: $data['priority'] ?? null,
        );
    }
}
