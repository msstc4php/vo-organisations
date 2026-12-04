# Known issues

- ABN: ABR step 1 subtracts 1 from the first digit, which has no result for 0, so a first digit 0 is refused as
  `WRONG_CHECK_DIGIT` (`AbnCheckDigits::isValid`); `fromParts()` always yields 10-98 in front.
- ACN: ASIC's live page no longer carries the algorithm; read from the Internet Archive copy of 2022-11-10.
- CNPJ: the RFB FAQ is silent on remainder 0 or 1; the ADE COFIS 41/2017 text and the FAQ weights agree on DV 0 (see
  the CNPJ section). FAQ q. 25: `0001` stops being a permanent head-office marker, so no `isHeadOffice()`.
- UID: eCH-0097 is withdrawn (2021-07-02) but free of licence limits; it names an `ADM` prefix UIDV Art. 5 does not, so
  `ADM` is refused.
- GB 32100-2015 (USCC check) is unreachable (viewer needs a browser with a verification step): format only.
- VIES: the FAQ page is a JavaScript app; the table is read from `.../vies/rest-api/translations?lang=en`. The data has a
  legacy `GB` row identical to `XI`. IE is accepted wider than the two printed shapes.
- Partita IVA: the text equating it with the numeric codice fiscale was not read (the Agenzia delle Entrate brochure
  answered 403 on 2026-11-27 UTC); the E branch rests on DM 23.12.1976 art. 8-9. The same rule backs the IT report in
  `EU\VatNumber`.
- FR SIREN/SIRET, PL REGON: INSEE and the regulations name a check digit without an algorithm; secondary sources only,
  so F. PL NIP's check comes from the Austrian BMF text only (no Polish text with the weights found). `isap.sejm.gov.pl` blocks bots.
- JP: NTA's own sample invoice numbers fail the 法人番号 check, so `QualifiedInvoiceIssuerNumber` has no check.
- MX: the SAT host answered 504; the pattern is read from an archive copy (2026-10-31). `Ñ` is not ASCII, so
  `MAX_LENGTH` counts characters.
- RU OGRN/OGRNIP: only п. 7 of Минфин 165н (a scan on the official portal) gives the mod 11 / mod 13 rule.
- Infection reports equivalent mutants in `Input::compact` (`' ' . $separators` order), `WeightedSum::of` and
  `Remainder::of` (`max(0, ...)`).
- BMF UID rules (`www.bmf.gv.at`, Stand November 2020; the bare `bmf.gv.at` host returns an empty body): the only official
  text with the national checks of 17 prefixes. Quirks: the IE old-style sample prints "R=12" then "Check Character(11) = L"
  (12 = L, the rule passes); the IT office-code range contradicts the sample ("< 101" vs "< 151"); the GB/XI excluded
  ranges are allocation rows tied to a method, not applied like every Range row; HMRC withholds the GB formula (EM3058). The NL modulo 11 is tried first and
  modulo 97 only when it fails, as the text orders; NL `B`, suffix `>00` and the control pair `02`-`98` are not applied.
