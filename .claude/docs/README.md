# Internal knowledge base

Engineer notes for `msstc4php/vo-organisations`. Team-readable, not user-facing documentation.


| File | What it answers |
|---|---|
| [architecture.md](architecture.md) | Areas under `src/`, `Internal\` helpers, factories |
| [domain-model.md](domain-model.md) | Value objects, branches E/R/F, invariants |
| [integrations.md](integrations.md) | vo-base, the Doctrine bridge, how sources are read |
| [known-issues.md](known-issues.md) | Source gaps and decisions that cost time |
| [conventions.md](conventions.md) | Helpers, tests, source rule |

Per-task build notes follow.

## Scaffold facts (Task 1)

- `Internal\Input::compact($value, $separators)` drops ASCII spaces and the given separator bytes, then ASCII-uppercases
  (`strtoupper` is locale-independent in PHP 8); any other byte, including non-ASCII, survives for the shape check.
- `Internal\Rules::fail($type, $reason)` is the only way to build the refusal; messages are `<type> <reason>.` with the
  `Internal\Reason` constants and never contain input.
- `tests/Unit/OrganisationContractTest::rows()` is the registry every later class adds one row to
  (`class => [longest accepted sample, refused sample]`); with no rows the row tests skip on a placeholder data set.
- Infection reports one escaped `Concat` mutant in `Input::compact` (`' ' . $separators` vs `$separators . ' '`): an
  equivalent mutant, the drop set is order-independent.

## Check-digit helpers (Task 2)

- Built: `WeightedSum`, `Remainder`, `AbnCheckDigits`, `AcnCheckDigit`, `CnpjCheckDigits`, `UidCheckDigit`,
  `ItalianCheckDigit`, `CorporateNumberCheckDigit`, `RegistrationNumberCheckDigit`. Not built (format only per Task 0):
  Luhn, NIP, REGON, USCC.
- `compute()` throws `\LogicException` on a malformed body; `isValid()` is false on anything malformed. Each helper
  cites its `ORGANISATIONS.md` section with `@see`.
- `CnpjCheckDigits`: remainder 0 or 1 gives DV 0 (FAQ and ADE 41/2017 agree); `187812030001` -> `28` is the ADE example.
- `AbnCheckDigits::compute()` returns two digits `10 + (89 - S mod 89) mod 89`, S over the nine body digits with weights
  `3 5 ... 19`; `isValid()` uses `(S11 - 10 + 89) mod 89 = 0`.
- `WeightedSum::of()` and `Remainder::of()` end in `max(0, ...)` only to give PHPStan the non-negative return type; the
  Infection mutants on that constant are equivalent. `Remainder::of()` takes `numeric-string`, so a test passing a
  non-digit numeric value (`1e3`, `-12`) goes through the regex guard.
- A class under test that calls `WeightedSum` / `Remainder` needs `#[UsesClass]` for them, else PHPUnit flags it risky.

Related: `docs/sources/ORGANISATIONS.md` (the authority for every rule), `../vo-organisations-doctrine/.claude/docs/`.

## Australia (Task 3)

- `AU\Abn` and `AU\Acn` are branch E: wrong check refused, `fromParts()` computes it (ABN body 9 digits, ACN body 8).
  Only spaces are separators; hyphens are refused. Leading zeros of an ACN are kept.
- `AU\BusinessIdentifierFactory` decides by length after `Input::compact` (11 -> Abn, 9 -> Acn); the chosen class then
  enforces its own check, so its message (`ACN has a wrong check digit.`) is the refusal for a bad 9-digit value; any
  other length gives `Australian business identifier has an invalid format.`
- ASIC's page is an archive copy (2022-11-10); the live URL no longer carries the algorithm.
- `formatted()` uses open-ended `substr(.., 8)` / `substr(.., 6)` for the last group: a fixed length there is an
  equivalent Infection mutant.
