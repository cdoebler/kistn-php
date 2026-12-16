<?php

namespace Kistn\Dto;

class Package
{
    public function __construct(
        public readonly string $name,
        public readonly string $version,
        public readonly string $ecosystem,
        public readonly bool $isDirect,
        public readonly bool $isDev = false,
        public readonly ?int $depth = null,
        public readonly ?string $availableVersion = null,
    ) {}

    /**
     * The package as sent in the inventory push. HashComputer hashes this same array,
     * because the server hashes the packages exactly as received.
     *
     * @return array{name: string, version: string, is_direct: bool, is_dev: bool, depth: int|null, available_version: string|null}
     */
    public function toPayload(): array
    {
        return [
            'name'              => $this->name,
            'version'           => $this->version,
            'is_direct'         => $this->isDirect,
            'is_dev'            => $this->isDev,
            'depth'             => $this->depth,
            'available_version' => $this->availableVersion,
        ];
    }
}
