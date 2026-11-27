# Conventions

- Source rule: a check or structural rule is enforced only with an official text quoted in
  `docs/sources/ORGANISATIONS.md`; each class cites it with `@see` (cs-fixer rewrites `@link`).
- Messages are `<type> <reason>.` built by `Internal\Rules::fail()`; never `excerpt()`, never any part of the input.
- Tests use the source's own examples; `tests/Unit/OrganisationContractTest::rows()` has one row per class
  (`class => [longest accepted sample, refused sample]`). `ApiAbsenceTest` pins methods that are deliberately absent
  (`hasValidCheckDigit` on F classes, `fromParts` where no check exists).
- Tool configs are byte-identical to bundle-standard `php84` templates; never edit them.
- Infection: `--threads=8`, never `make infection`.

- Refusal tests assert the exact message (`expectExceptionMessageMatches` with `\A...\z`); `OrganisationContractTest` rows list one refused sample per reason for the no-leak check. Every refusal, the RU factory's included, goes through `Rules::fail()` with a `Reason`.
