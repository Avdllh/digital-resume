<?php

declare(strict_types=1);

namespace App\DataObjects;

use Illuminate\Support\Collection;

readonly class Basics
{
    public function __construct(
        public string $name = '',
        public string $label = '',
        public string $image = '',
        public string $email = '',
        public string $phone = '',
        public string $url = '',
        public string $summary = '',
        public Location $location,
        public array $profiles = []
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? '',
            label: $data['label'] ?? '',
            image: $data['image'] ?? '',
            email: $data['email'] ?? '',
            phone: $data['phone'] ?? '',
            url: $data['url'] ?? '',
            summary: $data['summary'] ?? '',
            location: Location::fromArray($data['location'] ?? []),
            profiles: array_map(fn($profile) => SocialProfile::fromArray($profile), $data['profiles'] ?? [])
        );
    }
}
