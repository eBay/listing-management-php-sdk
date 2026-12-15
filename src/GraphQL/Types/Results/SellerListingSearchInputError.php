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

namespace EBay\ListingManagement\GraphQL\Types\Results;

readonly class SellerListingSearchInputError
{
    public function __construct(
        public ?string $errorDescription = null,
        public ?string $remedy = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self|ListingIdsExceedMaxError|MinPriceExceedsMaxPriceError|PaginationPageSizeExceedError|PaginationTotalFetchLimitExceedError|PrimaryCategoryExceedMaxError|PrimaryStoreCategoryExceedMaxError|SellerListingSearchInvalidPageCursorError|SkusExceedMaxCountError|SkusExceedMaxLengthError|StartDateAfterEndDateError
    {
        return match ($data['__typename'] ?? null) {
            'ListingIdsExceedMaxError' => ListingIdsExceedMaxError::fromArray($data),
            'MinPriceExceedsMaxPriceError' => MinPriceExceedsMaxPriceError::fromArray($data),
            'PaginationPageSizeExceedError' => PaginationPageSizeExceedError::fromArray($data),
            'PaginationTotalFetchLimitExceedError' => PaginationTotalFetchLimitExceedError::fromArray($data),
            'PrimaryCategoryExceedMaxError' => PrimaryCategoryExceedMaxError::fromArray($data),
            'PrimaryStoreCategoryExceedMaxError' => PrimaryStoreCategoryExceedMaxError::fromArray($data),
            'SellerListingSearchInvalidPageCursorError' => SellerListingSearchInvalidPageCursorError::fromArray($data),
            'SkusExceedMaxCountError' => SkusExceedMaxCountError::fromArray($data),
            'SkusExceedMaxLengthError' => SkusExceedMaxLengthError::fromArray($data),
            'StartDateAfterEndDateError' => StartDateAfterEndDateError::fromArray($data),
            default => new self(
                errorDescription: $data['errorDescription'] ?? null,
                remedy: $data['remedy'] ?? null,
            ),
        };
    }
}
