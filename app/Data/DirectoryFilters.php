<?php

namespace App\Data;

final readonly class DirectoryFilters
{
    public function __construct(public ?string $query, public ?string $area, public ?string $designation) {}

    public static function from(array $input): self
    {
        $clean = static fn ($value) => filled($value) ? preg_replace('/\s+/u', ' ', trim((string) $value)) : null;

        return new self($clean($input['q'] ?? null), $clean($input['area'] ?? null), $clean($input['designation'] ?? null));
    }

    public function queryString(): array
    {
        return array_filter(['q' => $this->query, 'area' => $this->area, 'designation' => $this->designation]);
    }
}
