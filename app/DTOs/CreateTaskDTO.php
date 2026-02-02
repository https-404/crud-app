<?php

namespace App\DTOs;

class CreateTaskDTO
{
    public function __construct(
        public string $name,
        public ?string $description,
        public string $priority
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            description: $data['description'] ?? null,
            priority: $data['priority'] ?? 'medium',
        );
    }
}
