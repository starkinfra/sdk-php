# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/)
and this project adheres to the following versioning pattern:

Given a version number MAJOR.MINOR.PATCH, increment:

- MAJOR version when the **API** version is incremented. This may include backwards incompatible changes;
- MINOR version when **breaking changes** are introduced OR **new functionalities** are added in a backwards compatible manner;
- PATCH version when backwards compatible bug **fixes** are implemented.


## [Unreleased]
### Changed
- nominalAmount and amount parameters to conditionally required to CreditNotePreview sub-resource

## [0.23.0] - 2026-12-18
### Changed
- core to v0.11.0, which uses starkbank/ecdsa v3.0.0 (P-256 and P-384 support, hedged RFC 6979 nonces and low-S signatures; secp256k1 keys keep working as before)

## [0.22.0] - 2026-12-15
### Added
- PublicKey resource with query and page methods
### Changed
- core to v0.10.0, which verifies signatures against every Stark public key the API lists (up to 10), not only the newest

## [0.21.0] - 2026-12-01
### Added
- templateReplacements parameter to CreditNote, to fill the placeholders of the contract template
- CreditNote\TemplateReplacements sub-resource, which keeps every key sent or returned by the API. A raw associative array is still accepted and sends the same payload
- IssuingCard.updateMulti method, to update several cards in one request (PATCH /v2/issuing-card)
- holderName, holderTaxId and holderExternalId options to IssuingCard.update, to assign a holder to a pending card
### Changed
- holderName, holderTaxId and holderExternalId are optional in IssuingCard, so a physical card can be created without a holder

## [0.20.0] - 2026-11-12
### Added
- disputeId attribute to PixRequest resource
- PixKeyHolmes.Log sub-resource
- PixKeyHolmes.get method

## [0.19.0] - 2026-10-30
### Added
- email, deliveryMethod, proofs, phone, validatorLink, sourceId, sourceType, workspaceId and updated attributes to IndividualIdentity resource
### Changed
- IndividualIdentity.update now receives taxId instead of status, matching the API
### Fixed
- IndividualIdentity and IndividualIdentity.Log status and type options in docstrings
- PixInfraction.update fraudType is now optional, as it is only required when result is "agreed"
- BusinessAttachment file size limit in docstrings, from 64 MB to 8 MB

## [0.18.0] - 2026-10-26
### Added
- PixSubscriptionBacenId utility to generate Pix subscription bacenIds
- CreditNote.pdf and CreditNote.payment methods
- CreditSigner.resendToken method
- IssuingBillingInvoice resource
- IssuingBillingTransaction resource
- limit and maxLimit attributes to IssuingBalance resource
- isPinDefined attribute to IssuingCard resource
- customerType attribute to IssuingProduct resource
- installmentCount, merchantCategoryNumber and confirmed attributes to IssuingPurchase resource
- schedule and purposes attributes to IssuingRule resource
- embosserName attribute to IssuingStock resource
- walletDeviceScore and walletAccountScore attributes to IssuingToken resource
- group attribute to MerchantCategory resource
- BusinessAccountRequest resource
- update method to IssuingPurchase resource
- data, description, expired and jws attributes to BrcodePreview resource
- birthDate attribute to IndividualAccountRequest resource
- bacenId attribute to PixClaim resource
- description attribute to PixReversal resource
- chunkCount attribute to PixStatement resource
- type attribute to StaticBrcode resource
### Changed
- IssuingToken created and updated attributes are parsed as DateTime
- core to v0.8.0. Text outside Latin-1 (em dash, euro sign, emoji, CJK) in request fields such as externalIds and tags is now sent verbatim instead of as "?", so a retry spanning the upgrade is not caught as a repeated externalId
- PHP requirement to `~8.2.35 || ~8.3.36 || ~8.4.27 || >=8.5.12`. Earlier PHP versions can no longer install this SDK
- Distributions that backport the fix without changing the PHP version number may be blocked by this requirement; use `--ignore-platform-req=php` only after confirming the fix in the distribution's advisory
### Removed
- IndividualDocument resource and its Log: no API route serves them
### Fixed
- PixPullSubscription::parse method
- transactionIds attribute name in CreditNote resource, which was misspelled transactionsIds and never populated
- BacenId, EndToEndId, ReturnId and PixSubscriptionBacenId date generated in UTC instead of the PHP default timezone
### Security
- Require PHP versions that fix CVE-2026-109618 and CVE-2026-109619 (PHP2Shell), which affect PHP 5.4 through 8.5.11 and allow unauthenticated remote code execution

## [0.17.0] - 2026-06-30
### Added
- BusinessIdentity and BusinessAttachment resources
- PixPullSubscription resource
- PixPullRequest resource
- IssuingStockRule resource
- PixFraud.Log resource
- PixKeyHolmes resource
- PixInternalTransactionReport resource
- PixInternalTransactionReport.Log resource
- priority and reason attributes to PixRequest resource
- rules and debtorWorkspaceId parameters to CreditNote resource
- Ledger resource
- LedgerLog resource
- LedgerTransaction resource

## [0.16.0] - 2026-06-01
### Added
- IndividualAccountRequest and IndividualAccountAttachment resources for the individual account-approval flow
- Deprecated create pix infraction

## [0.15.0] - 2026-01-12
### Added
- PixDispute resource
- new fields to PixChargeback and PixInfraction resources

## [0.14.2] - 2025-09-29
### Fixed
- event parse isDelivered parameter

## [0.14.1] - 2025-08-04
### Fixed
- subscription import in BrcodePreview resource

## [0.14.0] - 2025-06-27
### Added
- subscription and due attribute to BrcodePreview resource

## [0.13.1] - 2025-04-17
### Added
- status param check in construction function

## [0.13.0] - 2025-03-26
### Added
- operatorEmail and operatorPhone to PixInfraction resource

## [0.12.1] - 2024-10-15
### Changed
- core version

## [0.12.0] - 2024-07-18
### Added
- request methods
### Changed
- core version

## [0.11.0] - 2024-05-08
### Added
- IssuingToken resource
- IssuingTokenLog resource
- IssuingTokenDesign resource
- IssuingTokenRequest sub-resource
- IssuingTokenActivation sub-resource

## [0.10.0] - 2023-11-14
### Added
- PixUser resource
- PixFraud resource
- method, fraudType and fraudId parameters to PixInfraction resource
- merchantCategoryType, description and holderId attributes to IssuingPurchase resource
### Changed
- senderTaxId and receiverTaxId parameters to DynamicBrcode resource
- type parameter to PixInfraction resource

## [0.9.0] - 2023-06-19
### Added
- metadata attributes to IssuingPurchase resource

## [0.8.0] - 2023-05-11
### Added
- payerId and endToEndId parameter to BrcodePreview resource
- description parameter to StaticBrcode resource
### Changed
- change nominalAmount and amount parameter to conditionally required to CreditNote resource

## [0.7.0] - 2023-04-28
### Added
- IssuingEmbossingKit resource
- pin parameter to update method in IssuingCard resource
- cashierBankCode attribute to StaticBrcode resource
### Removed
- cardDesignId and envelopeDesignId attributes to IssuingEmbossingRequest resource

## [0.6.0] - 2023-03-31
### Added
- CreditHolmes resource
- CreditHolmes.Log resource
- IndividualDocument resource
- IndividualDocument.Log resource
- IndividualIdentity resource
- IndividualIdentity.Log resource
- IssuingDesign resource
- IssuingEmbossingRequest resource
- IssuingEmbossingRequest.Log resource
- IssuingRestock resource
- IssuingRestock.Log resource
- IssuingStock resource
- IssuingStock.Log resource
- pin parameter to update method in IssuingCard resource
- productId attribute to IssuingPurchase resource
- issuingTransactionId attribute to IssuingPurchase.Log
### Changed
- binId attribute to productId in IssuingCard resource
### Removed
- CreditNote.Signer sub-resource to CreditSigner sub-resource

## [0.5.2] - 2022-10-27
### Fixed
- ecdsa dependency missing classmap

## [0.5.1] - 2022-10-26
### Fixed
- repeated autoload requirement

## [0.5.0] - 2022-10-25
### Changed
- internal structure to use starkcore as a dependency
- PixDirector from resource to sub-resource

## [0.4.0] - 2022-08-26
### Changed
- settlement parameter to fundingType in IssuingProduct resource
- client parameter to holderType in IssuingProduct resource
- CreditNotePreview sub-resource to CreditPreview.CreditNotePreview sub-resource
- agent parameter to flow in PixInfraction and PixChargeback resources
- agent parameter to flow on query and page methods in PixInfraction and PixChargeback
- bankCode parameter to claimerBankCode in PixClaim resource
### Added
- brcode, link and due attributes to IssuingInvoice resource
- code attribute to IssuingProduct resource
- expand parameter to create method in IssuingHolder resource
- CreditPreview sub-resource
- default to fee, externalId and tags to parse method in PixRequest and PixReversal resources
- BrcodePreview resource
- tags parameter to PixClaim, PixInfraction, Pix Chargeback, DynamicBrcode and StaticBrcode resources
- flow parameter to PixClaim resource
- flow parameter to query and page methods in PixClaim resource
- tags parameter to query and page methods in PixChargeback, PixClaim and PixInfraction resources
- zipCode, purchase, isPartialAllowed, cardTags and holderTags attributes to IssuingPurchase resource
### Removed
- updated and category parameters from IssuingProduct resource
- bacenId parameter from PixChargeback and PixInfraction resources
- agent parameter from PixClaim\Log resource

## [0.3.1] - 2022-08-04
### Fixed
- responseDue method of DynamicBrcode resource

## [0.3.0] - 2022-08-02
### Changed
- fineAmount to fine, interestAmount to interest and discountAmount to discounts on DynamicBrcode::responseDue
- amount to nominalAmount on DynamicBrcode::responseDue
### Fixed
- JSON body returned from PixRequest::response() method
- JSON body returned from PixReversal::response() method

## [0.2.0] - 2022-07-07
### Added
- StaticBrcode resource
- DynamicBrcode resource 
- CreditNotePreview resource
- CardMethod sub-resource
- MerchantCountry sub-resource
- MerchantCategory sub-resource
- Event\Attempt sub-resource to allow retrieval of information on failed webhook event delivery attempts
- parse method for IssuingPurchase resource
- get, query, page, delete and update methods to the Event resource.
- response method to PixRequest, PixReversal and IssuingPurchase resources
### Changed
- resource name from IssuingBin to IssuingProduct
- Creditnote\Signer sub-resource to CreditSigner resource
### Removed 
- IssuingAuthorization resource
- bankCode attribute from PixReversal resource

## [0.1.0] - 2022-06-03
### Added
- credit receiver's billing address on CreditNote

## [0.0.4] - 2022-05-24
### Added
- PixChargeback resource for Direct Participants
- PixClaim resource for Direct Participants
- PixDirector resource for Direct Participants
- PixDomain resource for Indirect and Direct Participants
- PixInfraction resource for Indirect and Direct Participants
- PixKey resource for Indirect and Direct Participants
- CreditNote resource for money lending with Stark Infra's endorsement
- Webhook resource to receive Events 
### Changed
- delete methods name to cancel

## [0.0.3] - 2022-03-24
### Added
- PixRequest resource for Indirect and Direct Participants
- PixReversal resource for Indirect and Direct Participants
- PixBalance resource for Indirect and Direct Participants
- PixStatement resource for Direct Participants
- Event resource for webhook receptions

## [0.0.2] - 2022-03-15
### Added
- Key resource

## [0.0.1] - 2022-03-15
### Added
- IssuingAuthorization resource
- IssuingBalance resource
- IssuingBin resource
- IssuingCard resource
- IssuingHolder resource
- IssuingInvoice resource
- IssuingPurchase resource
- IssuingRule resource
- IssuingTransaction resource
- IssuingWithdrawal resource

