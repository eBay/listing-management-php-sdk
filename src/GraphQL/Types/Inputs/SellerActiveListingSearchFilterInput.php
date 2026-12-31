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

readonly class SellerActiveListingSearchFilterInput
{
    public function __construct(
        public ?SellerListingDateTimeRangeInput $endAtRange = null,
        public ?string $formatType = null,
        /** @var array<int, mixed> */
        public ?array $listingIds = null,
        /** @var array<int, mixed> */
        public ?array $marketplaces = null,
        public ?SellerListingDateTimeRangeInput $modifiedAtRange = null,
        public ?bool $onHold = null,
        public ?SellerListingPriceRangeInput $priceRange = null,
        /** @var array<int, mixed> */
        public ?array $primaryCategoryIds = null,
        /** @var array<int, mixed> */
        public ?array $skus = null,
        public ?SellerListingDateTimeRangeInput $startAtRange = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            endAtRange: isset($data['endAtRange']) ? SellerListingDateTimeRangeInput::fromArray($data['endAtRange']) : null,
            formatType: $data['formatType'] ?? null,
            listingIds: $data['listingIds'] ?? [],
            marketplaces: $data['marketplaces'] ?? [],
            modifiedAtRange: isset($data['modifiedAtRange']) ? SellerListingDateTimeRangeInput::fromArray($data['modifiedAtRange']) : null,
            onHold: $data['onHold'] ?? null,
            priceRange: isset($data['priceRange']) ? SellerListingPriceRangeInput::fromArray($data['priceRange']) : null,
            primaryCategoryIds: $data['primaryCategoryIds'] ?? [],
            skus: $data['skus'] ?? [],
            startAtRange: isset($data['startAtRange']) ? SellerListingDateTimeRangeInput::fromArray($data['startAtRange']) : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return array_filter(
            [
                'endAtRange' => $this->endAtRange !== null ? (object)$this->endAtRange->toArray() : null,
                'formatType' => $this->formatType,
                'listingIds' => $this->listingIds,
                'marketplaces' => $this->marketplaces,
                'modifiedAtRange' => $this->modifiedAtRange !== null ? (object)$this->modifiedAtRange->toArray() : null,
                'onHold' => $this->onHold,
                'priceRange' => $this->priceRange !== null ? (object)$this->priceRange->toArray() : null,
                'primaryCategoryIds' => $this->primaryCategoryIds,
                'skus' => $this->skus,
                'startAtRange' => $this->startAtRange !== null ? (object)$this->startAtRange->toArray() : null,
            ],
            static fn($value) => $value !== null,
        );
    }
}
