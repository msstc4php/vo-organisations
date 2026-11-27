# Domain model

Branches (authority: the Decision table in `docs/sources/ORGANISATIONS.md`): E enforced, R report only, F format only.

| Branch | Classes |
|---|---|
| E | `AU\Abn`, `AU\Acn`, `BR\Cnpj`, `CH\Uid`, `IT\PartitaIva`, `JP\CorporateNumber`, `RU\Ogrn`, `RU\Ogrnip` |
| F | `CN\UnifiedSocialCreditCode`, `EU\VatNumber`, `FR\Siren`, `FR\Siret`, `GB\CompanyNumber`, `GB\VatNumber`, `IN\Gstin`, `JP\QualifiedInvoiceIssuerNumber`, `MX\LegalEntityRfc`, `PL\Nip`, `PL\Regon`, `RU\LegalEntityInn`, `RU\Kpp`, `US\Ein` |
| report-only methods on F classes | `EU\VatNumber::hasValidCheckDigit(): ?bool` (IT only, null otherwise), `US\Ein::isAssignedPrefix()` |

Invariants:

- The stored value is the compact canonical string; `formatted()` (Abn, Acn, Cnpj, Uid, Siren, Siret, Ein) gives the
  print form back.
- E classes have `fromParts()` computing the check; F classes have none.
- `BR\Cnpj`: letters only in positions 1-12; a letter in a check position is refused; `0001` is not a head-office
  marker (no `isHeadOffice()`).
- `CH\Uid`: `CHE` only; a computed check of 10 is `NEVER_ISSUED`.
- `EU\VatNumber`: `EL` and `XI` kept, `GR`/`GB`/no prefix refused; IT check reported, never refused; IE accepted wider.
- `GB\CompanyNumber`: any 8 of `[0-9A-Z]`; `prefix()` returns the first two characters of a letter-led number (`R0` included) or null.
- `GB\VatNumber`: stored without `GB`.
- `JP\QualifiedInvoiceIssuerNumber`: stored with the `T`.
- `PL\Regon`: 9 or 14 digits; `parentRegon()` is the first nine of a local unit.
- `RU\Ogrnip` of a sole trader is public register data: no masking anywhere in the package.
- `MAX_LENGTH` is the longest stored value (`Regon` 14, `EU\VatNumber` 14) and is frozen for 0.x.
