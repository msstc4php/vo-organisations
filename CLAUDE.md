# CLAUDE.md

Guidance for Claude Code in this repository. Deep references live under `.claude/docs/`.

## What this is

`msstc4php/vo-organisations`: value objects for company, tax and business registration numbers (AU, BR, CH, CN, the EU VAT
area, FR, GB, IN, IT, JP, MX, PL, RU, US). PHP >= 8.4. Namespace `MSSTC4PHP\ValueObject\Organisations\`.
Framework-agnostic; Doctrine storage is the separate `vo-organisations-doctrine` bridge. 0.1.0 released; 0.2.0 adds the BMF
report-only checks. Requirements live in `../vo-base/docs/brainstorms/2026-11-27-organisations-requirements.md`; the source notes,
the authority for every rule, are in `docs/sources/ORGANISATIONS.md`.

## Common commands

Local install against the sibling `../vo-base`: `COMPOSER=composer-local.json composer update
--ignore-platform-req=php`. In CI the install is `composer-ci.json`.

`composer-local.json` is gitignored. Create it from `composer-ci.json`: copy the file and add a `repositories` array with the path repository
`{"type": "path", "url": "../vo-base", "options": {"symlink": true}}`, and require `msstc4php/vo-base` as
`dev-main as 1.4.0`.

- `COMPOSER=composer-local.json make check`, `make test`, `make fix`.
- Infection: `XDEBUG_MODE=coverage vendor/bin/infection --threads=8 --no-interaction --min-msi=75 --min-covered-msi=75`
  (`php -d memory_limit=-1` if the reporter runs out of memory).

`composer-ci.lock` (written by `make install-ci`) is not ignored, because `.gitignore` is a byte-identical template;
delete it after a CI-profile install and never commit it.

## Standard

Tool configuration is byte-identical to the `php84` templates of `msstc4symfony/bundle-standard`; CI's `templates` job
enforces it. Do not edit `.php-cs-fixer.dist.php`, `rector.php`, `phpstan*.neon`, `phpunit.xml.dist`,
`infection.json5`, `Makefile` or `.gitignore` here. The hex layout of that standard does not apply.

A check digit or structural rule is enforced only when `docs/sources/ORGANISATIONS.md` quotes an official source for it;
otherwise format only. No bcmath (digit-by-digit integer arithmetic). Exception messages never contain the input or any
part of it, not even its length; never call `InvalidValueObjectException::excerpt()`. A value that is still valid is never
refused: a later-found check becomes a report-only `hasValid...()`.

Input: each class strips ASCII spaces and its printed form's separators only (`Internal\Input::compact()`), uppercases
ASCII, and never zero-pads. Every refusal is `Internal\Rules::fail()` with a `Internal\Reason` constant.

## Decision table

`docs/sources/ORGANISATIONS.md` ("Decision table") is the authority for each class's branch: E enforced, R report only,
F format only. Implement the branch recorded there; change a branch only after reading an official text and updating that
file in the same commit. Built branches: E `AU\Abn`, `AU\Acn`, `BR\Cnpj`, `CH\Uid`, `IT\PartitaIva`, `JP\CorporateNumber`,
`RU\Ogrn`, `RU\Ogrnip`; R `PL\Nip`, `GB\VatNumber` (0.2.0, BMF text); every other class is F.

## Gotchas

- `RU\RegistrationNumberFactory` gives ONE message for every refusal, so it leaks nothing about the input length; a fitting
  length gets the chosen class's own message. There is no global factory for nine digits.
- `EU\VatNumber`: `EL` (Greece) and `XI` (Northern Ireland) are kept; `GR`, `GB` and a bare number are refused. The national
  check (IT, and the BMF rules of AT BE DE DK EE FI HU IE LT LU NL PL PT SE SI SK XI) is only reported
  (`hasValidCheckDigit(): ?bool`, null for other prefixes and for `XIGD`/`XIHA`). IE is accepted
  wider than VIES prints.
- No zero padding: a 7-digit company number or a 10-digit partita IVA is refused.
- `BR\Cnpj` has no `isHeadOffice()` (RFB FAQ q. 25). `PL\Regon`, `FR\Siren`, `FR\Siret`, `RU\LegalEntityInn`,
  `RU\Kpp`, `US\Ein` and `CN\UnifiedSocialCreditCode` are format only. `GB\CompanyNumber` accepts any 8 alphanumerics;
  `prefix()` returns the first two characters of a letter-led number (`R0` included), else null.
- `JP\QualifiedInvoiceIssuerNumber` is built F: NTA's own sample numbers fail the corporate-number check.
- Never-refuse rule: a value accepted once stays accepted; a newly sourced check is a `hasValid...()`.
