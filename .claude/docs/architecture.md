# Architecture

One area directory per country under `src/`, namespace `MSSTC4PHP\ValueObject\Organisations\<CC>\`: `AU`, `BR`, `CH`,
`CN`, `EU`, `FR`, `GB`, `IN`, `IT`, `JP`, `MX`, `PL`, `RU`, `US`. Every value object is a `final` string value object
(`AbstractStringValueObject`); the canonical string is the unformatted identifier, so `ValueObjectMapper` and every
bridge handle it with no codec. `Exception\InvalidOrganisationIdentifierException` is the single exception family.

`src/Internal/` holds `@internal final` helpers:

- `Input::compact()` (strip spaces and the class's separators, ASCII-uppercase), `Rules::fail()` + `Reason` (the refusal
  and its fixed reasons), `Slice` (non-empty substring).
- Primitives: `WeightedSum` (ASCII - 48 weighted sum) and `Remainder` (digit-by-digit mod, no bcmath).
- Checks, one per source: `AbnCheckDigits`, `AcnCheckDigit`, `CnpjCheckDigits`, `UidCheckDigit`, `ItalianCheckDigit`
  (partita IVA, also used by `EU\VatNumber`), `CorporateNumberCheckDigit`, `RegistrationNumberCheckDigit` (OGRN, OGRNIP).
- BMF checks (report only, 0.2.0), each citing the BMF page: `BmfVatCheckDigits` (dispatch by VIES prefix, null where no rule
  is published; simple rules inline), `DutchVatCheckDigit` (mod 11 then mod 97), `IrishVatCheckDigit`,
  `LithuanianVatCheckDigit`, `PolishTaxNumberCheckDigit` (shared by `PL\Nip` and the EU `PL` branch), `UkVatCheckDigit`
  (shared by `GB\VatNumber` and the EU `XI` branch; null for `GD` / `HA`).
- Tables: `EinPrefixes` (IRS), `ViesFormats` (VIES shape per prefix).

Factories: `AU\BusinessIdentifierFactory` (length 11 Abn, 9 Acn) and `RU\RegistrationNumberFactory` (13 Ogrn, 15 Ogrnip,
10 LegalEntityInn, 9 Kpp). No global factory. `deptrac.yaml` forbids every framework namespace; Doctrine lives in
`vo-organisations-doctrine`.
