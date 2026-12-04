# Changelog

## [0.2.0] - 2026-12-04

### Changed

- `EU\VatNumber::hasValidCheckDigit()` now returns true or false instead of null for AT, BE, DE, DK, EE, FI, HU, IE, LT,
  LU, NL, PL, PT, SE, SI, SK and XI (null still means that no check is published for the prefix). `GB\VatNumber` and
  `PL\Nip` move from F to R. No value is refused.

### Added

- `EU\VatNumber::hasValidCheckDigit(): ?bool` reports the national check of AT, BE, DE, DK, EE, FI, HU, IE, LT, LU, NL,
  PL, PT, SE, SI, SK and XI (besides IT), from the Austrian BMF's "Konstruktionsregeln der Umsatzsteuer-Identifikationsnummern
  (UID)", Stand November 2020, published with each state's consent. Report only: no value is refused. Null for the
  prefixes whose publication was not agreed, and for an `XI` number of the `GD` / `HA` form.
- `PL\Nip::hasValidCheckDigit(): bool` (weights 6 5 7 2 3 4 5 6 7, modulo 11).
- `GB\VatNumber::hasValidCheckDigit(): ?bool` (MOD97 / MOD9755, a branch number on its first nine digits; null for the
  `GD` / `HA` forms).
- `docs/sources/ORGANISATIONS.md`: the BMF source, per-prefix rules and samples, and the format facts that are not applied.

## [0.1.0] - 2026-11-27

### Added

- Package scaffold: `Exception\InvalidOrganisationIdentifierException`, the `Internal\` input, reason and check-digit
  helpers, `docs/sources/ORGANISATIONS.md` (the official source of every rule, with quotes).
- Australia: `AU\Abn` (mod 89), `AU\Acn` (mod 10), `AU\BusinessIdentifierFactory` (11 digits give `Abn`, 9 give `Acn`).
- Brazil: `BR\Cnpj`, numeric and alphanumeric (ASCII - 48, mod 11).
- Switzerland: `CH\Uid` (`CHE`, mod 11; a check of 10 is refused).
- China: `CN\UnifiedSocialCreditCode` (format only).
- EU: `EU\VatNumber` (VIES shapes per Member State, `EL` and `XI` kept, `GR` and `GB` refused; the Italian check is
  reported by `hasValidCheckDigit(): ?bool`, never refused).
- France: `FR\Siren`, `FR\Siret` (format only).
- United Kingdom: `GB\CompanyNumber` (any 8 alphanumerics, `prefix()`), `GB\VatNumber` (format only).
- India: `IN\Gstin` (format only).
- Italy: `IT\PartitaIva` (check enforced).
- Japan: `JP\CorporateNumber` (check enforced), `JP\QualifiedInvoiceIssuerNumber` (format only).
- Mexico: `MX\LegalEntityRfc` (the SAT pattern).
- Poland: `PL\Nip`, `PL\Regon` (format only).
- Russia: `RU\Ogrn`, `RU\Ogrnip` (check enforced), `RU\LegalEntityInn`, `RU\Kpp` (format only),
  `RU\RegistrationNumberFactory` (one fixed refusal message).
- United States: `US\Ein` (format only; `isAssignedPrefix()` reports the IRS table).
