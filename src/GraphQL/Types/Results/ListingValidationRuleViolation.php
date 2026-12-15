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

readonly class ListingValidationRuleViolation
{
    public function __construct(
        public ?string $violationCode = null,
        public ?string $violationDescription = null,
        /** @var array<int, mixed> */
        public array $inputPath = [],
        /** @var NameValuePair[] */
        public array $additionalInformation = [],
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self|StandardListingValidationRuleViolation|SubsidiaryListingViolation
    {
        return match ($data['__typename'] ?? null) {
            'StandardListingValidationRuleViolation' => StandardListingValidationRuleViolation::fromArray($data),
            'SubsidiaryListingViolation' => SubsidiaryListingViolation::fromArray($data),
            default => new self(
                violationCode: $data['violationCode'] ?? null,
                violationDescription: $data['violationDescription'] ?? null,
                inputPath: $data['inputPath'] ?? [],
                additionalInformation: array_map(fn($item) => NameValuePair::fromArray($item), $data['additionalInformation'] ?? []),
            ),
        };
    }
}
