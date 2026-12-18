<?php

// Copyright 2026 eBay Inc.
//
// Licensed under the Apache License, Version 2.0 (the "License");
// you may not use this file except in compliance with the License.
// You may obtain a copy of the License at
//
//     http://www.apache.org/licenses/LICENSE-2.0
//
// Unless required by applicable law or agreed to in writing, software
// distributed under the License is distributed on an "AS IS" BASIS,
// WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
// See the License for the specific language governing permissions and
// limitations under the License.

declare(strict_types=1);

namespace EBay\ListingManagement\GraphQL\Types\Inputs;

readonly class RelistListingVariationsInput
{
    public function __construct(
        public ?RelistListingVariationImagesVaryByTraitInput $imagesVaryByTrait = null,
        /** @var RelistListingVariationTraitRenameInput[] */
        public ?array $variationTraitRenames = null,
        /** @var NameValuesPairInput[] */
        public ?array $variationTraits = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            imagesVaryByTrait: isset($data['imagesVaryByTrait']) ? RelistListingVariationImagesVaryByTraitInput::fromArray($data['imagesVaryByTrait']) : null,
            variationTraitRenames: array_map(fn($item) => RelistListingVariationTraitRenameInput::fromArray($item), $data['variationTraitRenames'] ?? []),
            variationTraits: array_map(fn($item) => NameValuesPairInput::fromArray($item), $data['variationTraits'] ?? []),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return array_filter(
            [
                'imagesVaryByTrait' => $this->imagesVaryByTrait !== null ? (object)$this->imagesVaryByTrait->toArray() : null,
                'variationTraitRenames' => $this->variationTraitRenames !== null ? array_map(fn(RelistListingVariationTraitRenameInput $item) => $item->toArray(), $this->variationTraitRenames) : null,
                'variationTraits' => $this->variationTraits !== null ? array_map(fn(NameValuesPairInput $item) => $item->toArray(), $this->variationTraits) : null,
            ],
            static fn($value) => $value !== null,
        );
    }
}
