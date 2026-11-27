# Internal knowledge base

Engineer notes for `msstc4php/vo-organisations`. Team-readable, not user-facing documentation.

## Scaffold facts (Task 1)

- `Internal\Input::compact($value, $separators)` drops ASCII spaces and the given separator bytes, then ASCII-uppercases
  (`strtoupper` is locale-independent in PHP 8); any other byte, including non-ASCII, survives for the shape check.
- `Internal\Rules::fail($type, $reason)` is the only way to build the refusal; messages are `<type> <reason>.` with the
  `Internal\Reason` constants and never contain input.
- `tests/Unit/OrganisationContractTest::rows()` is the registry every later class adds one row to
  (`class => [longest accepted sample, refused sample]`); with no rows the row tests skip on a placeholder data set.
- Infection reports one escaped `Concat` mutant in `Input::compact` (`' ' . $separators` vs `$separators . ' '`): an
  equivalent mutant, the drop set is order-independent.

Related: `docs/sources/ORGANISATIONS.md` (the authority for every rule), `../vo-organisations-doctrine/.claude/docs/`.
