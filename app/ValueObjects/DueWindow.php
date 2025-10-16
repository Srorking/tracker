<?php

namespace App\ValueObjects;

final class DueWindow
{
    public function __construct(
        public readonly ?string $start = null,
        public readonly ?string $end = null
    ){}

    public static function fromArray(array $data): self
    {
        return new self(
            $data['start'] ?? null,
            $data['end'] ?? null
        );
    }

    public function toArray(): array
    {
        return ['start' => $this->start, 'end' => $this->end];
    }

    public function __toString(): string
    {
        return json_encode($this->toArray());
    }
}
