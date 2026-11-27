# Integrations

- `msstc4php/vo-base ^1.4` (`dev-main as 1.4.0` in `composer-local.json`); no `ext-bcmath`, no dependency on
  vo-documents or vo-finance (the Russian INN of a person is named in a message only).
- Bridge: `msstc4php/vo-organisations-doctrine` (types `org_<cc>_<snake_name>`); column lengths read the public
  `MAX_LENGTH` constants, frozen for 0.x.
- No online lookups (VIES, ABN Lookup, Receita, NTA API): an adapter's job.
- Source documents are read through `curl` for allowed hosts and WebFetch; the Internet Archive needs curl.
  `docs/sources/ORGANISATIONS.md` records what was reached, what is an archive copy and what was unreachable.
