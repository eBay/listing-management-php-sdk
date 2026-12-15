# ChangeLog

## 0.4.0 (12/15/2026)

### Breaking changes

- GraphQL input classes' `fromArray()` no longer unwraps data nested under an `input` key. Pass the input object's fields directly.

- The following operations changed signature on `ListingGraphQLClient`:
| Operation | Previous signature | New signature |
| --- | --- | --- |
| `sellerListingSearch` | `sellerListingSearch(?string accessToken, ?RequestOptions requestOptions)` | `sellerListingSearch(?SellerActiveListingSearchInput activeListingsSearchInput, ?SellerEndedListingSearchInput endedListingsSearchInput, ?SellerScheduledListingSearchInput scheduledListingsSearchInput, ?string accessToken, ?RequestOptions requestOptions)` |

### Fixed

- `sellerListingSearch()` took no search criteria and always sent empty GraphQL variables. It now takes `$activeListingsSearchInput`, `$endedListingsSearchInput` and `$scheduledListingsSearchInput` and sends the ones you pass.
- GraphQL fields typed as an interface now decode as the concrete class named by `__typename`, for example `ListingWarning` as `ListingValidationWarning`, `StandardListingWarning` or `SubsidiaryListingWarning`. This covers `ListingV2`, `ListingValidationRuleViolation`, `ListingWarning` and `SellerListingSearchInputError`. Data without `__typename`, or with a type the SDK does not know, still decodes as the base class.

## 0.3.1 (12/11/2026)

### Security

- Upgraded `guzzlehttp/guzzle` to `^7.16.5` to fix [CVE-2026-145603](https://www.cve.org/CVERecord?id=CVE-2026-145603), where Guzzle's cURL handlers could silently skip a malformed proxy URL and send requests directly.

## 0.3.0 (11/26/2026)

### Breaking changes

- The following operations changed signature on `MediaClient`:
| Operation | Previous signature | New signature |
| --- | --- | --- |
| `uploadVideo` | `uploadVideo(string videoId, ?string contentLength, ?string contentRange, ?string accessToken, ?RequestOptions requestOptions)` | `uploadVideo(string videoId, mixed body, ?string contentLength, ?string contentRange, ?string accessToken, ?RequestOptions requestOptions)` |

### Security

- `KiotaAuthProvider` created with an empty `$allowedHosts` list no longer returns the access token for every host. It now requires the URL's host to be in the list.

### Added

- Local mock servers: a base URL may use plain `http` when its host is a loopback host (`127.0.0.1`, `::1` or `localhost`) that you also pass in `$allowedHosts`, for example `allowedHosts: ['127.0.0.1']`. Every other host still requires `https`. `ListingManagementConfiguration::LOOPBACK_HOSTS` lists the loopback hosts.
- `ListingManagementConfiguration::untrustedReason()` says why a URL may not receive the access token, and `ListingManagementConfiguration::normalizeHost()` normalizes a host the same way the SDK compares hosts.

### Changed

- Updated the `inventory`, `media` OpenAPI documents to the latest definitions.
- Updated the GraphQL schema to the latest definitions.
- Hosts are compared lowercased and without IPv6 brackets, so `[::1]` and `::1` match.
- A rejected base URL now says whether the scheme or the host is not trusted.
- Fixed multipart uploads so `createImageFromFile`, `uploadDocument`, `uploadPostOrderDocument` and `uploadFile` send the file through Kiota.
- Multipart upload methods accept a string or a PSR-7 stream and require `microsoft/kiota-abstractions` 2.3 or later.

## 0.2.0 (09/14/2026)

### Breaking changes

#### Changed signatures

`FeedClient`:

| Operation | Previous parameters | Current parameters |
| --- | --- | --- |
| `createCustomerServiceMetricTask` | `(CreateServiceMetricsTaskRequest $body, ?string $accessToken, ?RequestOptions $requestOptions)` | `(CreateServiceMetricsTaskRequest $body, ?string $acceptLanguage, ?string $accessToken, ?RequestOptions $requestOptions)` |
| `createTask` | `(CreateTaskRequest $body, ?string $accessToken, ?RequestOptions $requestOptions)` | `(CreateTaskRequest $body, ?string $xEBAYCMARKETPLACEID, ?string $acceptLanguage, ?string $accessToken, ?RequestOptions $requestOptions)` |
| `getCustomerServiceMetricTasks` | `(?string $dateRange, ?string $feedType, ?string $limit, ?string $lookBackDays, ?string $offset, ?string $accessToken, ?RequestOptions $requestOptions)` | `(?string $dateRange, ?string $feedType, ?int $limit, ?int $lookBackDays, ?int $offset, ?string $accessToken, ?RequestOptions $requestOptions)` |
| `getInventoryTasks` | `(?string $dateRange, ?string $feedType, ?string $limit, ?string $lookBackDays, ?string $offset, ?string $scheduleId, ?string $accessToken, ?RequestOptions $requestOptions)` | `(?string $feedType, ?string $scheduleId, ?int $lookBackDays, ?string $dateRange, ?int $limit, ?int $offset, ?string $accessToken, ?RequestOptions $requestOptions)` |
| `getOrderTasks` | `(?string $dateRange, ?string $feedType, ?string $limit, ?string $lookBackDays, ?string $offset, ?string $scheduleId, ?string $accessToken, ?RequestOptions $requestOptions)` | `(?string $dateRange, ?string $feedType, ?int $limit, ?int $lookBackDays, ?int $offset, ?string $scheduleId, ?string $accessToken, ?RequestOptions $requestOptions)` |
| `getSchedules` | `(?string $feedType, ?string $limit, ?string $offset, ?string $accessToken, ?RequestOptions $requestOptions)` | `(?string $feedType, ?int $limit, ?int $offset, ?string $accessToken, ?RequestOptions $requestOptions)` |
| `getScheduleTemplates` | `(?string $feedType, ?string $limit, ?string $offset, ?string $accessToken, ?RequestOptions $requestOptions)` | `(?string $feedType, ?int $limit, ?int $offset, ?string $accessToken, ?RequestOptions $requestOptions)` |
| `getTasks` | `(?string $dateRange, ?string $feedType, ?string $limit, ?string $lookBackDays, ?string $offset, ?string $scheduleId, ?string $accessToken, ?RequestOptions $requestOptions)` | `(?string $dateRange, ?string $feedType, ?int $limit, ?int $lookBackDays, ?int $offset, ?string $scheduleId, ?string $accessToken, ?RequestOptions $requestOptions)` |

`InventoryClient`:

| Operation | Previous parameters | Current parameters |
| --- | --- | --- |
| `bulkCreateOffer` | `(mixed $body, ?string $accessToken, ?RequestOptions $requestOptions)` | `(BulkEbayOfferDetailsWithKeys $body, ?string $accessToken, ?RequestOptions $requestOptions)` |
| `bulkPublishOffer` | `(mixed $body, ?string $accessToken, ?RequestOptions $requestOptions)` | `(BulkOffer $body, ?string $accessToken, ?RequestOptions $requestOptions)` |
| `createOrReplaceSkuLocationMapping` | `(string $listingId, string $sku, mixed $body, ?string $accessToken, ?RequestOptions $requestOptions)` | `(string $listingId, string $sku, LocationMapping $body, ?string $accessToken, ?RequestOptions $requestOptions)` |
| `updateInventoryLocation` | `(string $merchantLocationKey, mixed $body, ?string $accessToken, ?RequestOptions $requestOptions)` | `(string $merchantLocationKey, InventoryLocation $body, ?string $accessToken, ?RequestOptions $requestOptions)` |

`ListingGraphQLClient`:

| Operation | Previous parameters | Current parameters |
| --- | --- | --- |
| `videosByIds` | `(VideosByIdsInput $input, ?string $accessToken, ?RequestOptions $requestOptions)` | `(?VideosByIdsInput $input, ?string $accessToken, ?RequestOptions $requestOptions)` |

`MediaClient`:

| Operation | Previous parameters | Current parameters |
| --- | --- | --- |
| `createImageFromFile` | `(?string $accessToken, ?RequestOptions $requestOptions)` | `(mixed $body, ?string $accessToken, ?RequestOptions $requestOptions)` |
| `uploadDocument` | `(string $documentId, ?string $accessToken, ?RequestOptions $requestOptions)` | `(string $documentId, mixed $body, ?string $accessToken, ?RequestOptions $requestOptions)` |
| `uploadVideo` | `(string $videoId, StreamInterface $body, ?string $accessToken, ?RequestOptions $requestOptions)` | `(string $videoId, ?string $contentLength, ?string $contentRange, ?string $accessToken, ?RequestOptions $requestOptions)` |

### Added

#### `ListingGraphQLClient`

- `userSavedSearches`
#### `MediaClient`

- `downloadPostOrderDocument`
- `removePostOrderDocument`
- `uploadPostOrderDocument`
