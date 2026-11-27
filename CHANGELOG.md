# Changelog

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
