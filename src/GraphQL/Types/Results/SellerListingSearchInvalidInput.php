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

readonly class SellerListingSearchInvalidInput
{
    public function __construct(
        public ?string $displayableErrorMessage = null,
        public ?string $errorCode = null,
        public ?string $errorMessage = null,
        /** @var (SellerListingSearchInputError|ListingIdsExceedMaxError|MinPriceExceedsMaxPriceError|PaginationPageSizeExceedError|PaginationTotalFetchLimitExceedError|PrimaryCategoryExceedMaxError|PrimaryStoreCategoryExceedMaxError|SellerListingSearchInvalidPageCursorError|SkusExceedMaxCountError|SkusExceedMaxLengthError|StartDateAfterEndDateError)[] */
        public array $validationErrors = [],
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            displayableErrorMessage: $data['displayableErrorMessage'] ?? null,
            errorCode: $data['errorCode'] ?? null,
            errorMessage: $data['errorMessage'] ?? null,
            validationErrors: array_map(fn($item) => SellerListingSearchInputError::fromArray($item), $data['validationErrors'] ?? []),
        );
    }
}
