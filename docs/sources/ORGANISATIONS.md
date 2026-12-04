# Organisation identifier sources

Every rule that `vo-organisations` enforces is quoted here from an official source: a regulator, a tax authority, a
registry, a statistics office, a standards body, an official publication portal, or an unmodified Internet Archive
copy of one of them. An aggregator is used only to find the official text, never as the authority. What could not be
read is marked **unreachable** or **not confirmed**, with what was tried; such a rule is never enforced or reported (the class is
format only).

Branches: **E** = the check is enforced (a wrong check is refused; `fromParts()` computes it); **R** = report only
(`hasValidCheckDigit(): bool`, the value is accepted whatever the check gives); **F** = format only (length and
character set, no check).

Status words: **reached** (read the source text on the official host), **archive** (Internet Archive copy of an official
page or file), **unreachable** (could not be read), **not confirmed** (only a secondary statement was found).

Read date of every source below: 2026-11-27, between 10:21Z and 10:40Z (UTC), all within Task 0; the Decision table
gives the time per row. Nothing is carried over from the earlier research (`step9-research.md`): every section was
fetched again in this task, including the "quote again" sources. Quotes are verbatim; the English line under each
quote is a translation.

Ruling on report-only checks (controller, 2026-11-27): a check whose algorithm appears only in secondary sources is
not offered at all, not even as report only (the one exception is the Italian check in `EU\VatNumber`, which rests on the
official text of [IT partita IVA](#it-partita-iva)); the class is format only (F), and a report-only `hasValidCheckDigit()`
can come in a minor once an official text with the algorithm is read. This applies to `PL\Nip`, `PL\Regon`,
`FR\Siren` and `FR\Siret`.

Ruling of 2026-12-04 (controller): an official tax authority's text, published with the issuing state's consent,
counts as an official source. The Austrian BMF document of [BMF UID construction rules](#bmf-uid-construction-rules)
is such a text, so 0.2.0 reports the checks it gives (`EU\VatNumber` for 17 more prefixes, `PL\Nip`, `GB\VatNumber`);
they are report only, so a wrong reading never refuses a value.

## Decision table

| Class | Branch | Section | Read (UTC) |
|---|---|---|---|
| `AU\Abn` | E | [AU ABN](#au-abn) | 2026-11-27 10:33Z |
| `AU\Acn` | E | [AU ACN](#au-acn) | 2026-11-27 10:22Z |
| `BR\Cnpj` | E | [BR CNPJ](#br-cnpj) | 2026-11-27 10:23Z |
| `BR\Cnpj::isHeadOffice()` | not built | [BR CNPJ](#br-cnpj) | 2026-11-27 10:22Z |
| `CH\Uid` | E | [CH UID](#ch-uid) | 2026-11-27 10:34Z |
| `CN\UnifiedSocialCreditCode` | F | [CN unified social credit code](#cn-unified-social-credit-code) | 2026-11-27 10:25Z |
| `EU\VatNumber` | F (national check reported by `hasValidCheckDigit()`, never refused: IT, and from 0.2.0 AT, BE, DE, DK, EE, FI, HU, IE, LT, LU, NL, PL, PT, SE, SI, SK, XI; null for every other prefix and for an IE shape no version covers) | [EU VAT number](#eu-vat-number-vies), [BMF UID construction rules](#bmf-uid-construction-rules) | 2026-12-04 06:05Z |
| `FR\Siren` | F | [FR SIREN and SIRET](#fr-siren-and-siret) | 2026-11-27 10:33Z |
| `FR\Siret` | F | [FR SIREN and SIRET](#fr-siren-and-siret) | 2026-11-27 10:33Z |
| `FR\Siret::hasValidCheckDigit()` (incl. SIREN `356000000`) | not built (F) | [FR SIREN and SIRET](#fr-siren-and-siret) | 2026-11-27 10:33Z |
| `GB\CompanyNumber` | F | [GB company number](#gb-company-number) | 2026-11-27 10:37Z |
| `GB\VatNumber` | R (0.2.0; null for the `GD` / `HA` forms) | [GB VAT number](#gb-vat-number), [BMF UID construction rules](#bmf-uid-construction-rules) | 2026-12-04 06:05Z |
| `IN\Gstin` | F | [IN GSTIN](#in-gstin) | 2026-11-27 10:38Z |
| `IT\PartitaIva` | E | [IT partita IVA](#it-partita-iva) | 2026-11-27 10:39Z |
| `JP\CorporateNumber` | E | [JP corporate number](#jp-corporate-number) | 2026-11-27 10:36Z |
| `JP\QualifiedInvoiceIssuerNumber` | F (built) | [JP qualified invoice issuer number](#jp-qualified-invoice-issuer-number) | 2026-11-27 10:33Z |
| `MX\LegalEntityRfc` | F | [MX RFC of a legal entity](#mx-rfc-of-a-legal-entity) | 2026-11-27 10:36Z |
| `PL\Nip` | R (0.2.0) | [PL NIP](#pl-nip), [BMF UID construction rules](#bmf-uid-construction-rules) | 2026-12-04 06:05Z |
| `PL\Regon` | F | [PL REGON](#pl-regon) | 2026-11-27 10:29Z |
| `RU\Ogrn` | E | [RU OGRN and OGRNIP](#ru-ogrn-and-ogrnip) | 2026-11-27 10:32Z |
| `RU\Ogrnip` | E | [RU OGRN and OGRNIP](#ru-ogrn-and-ogrnip) | 2026-11-27 10:32Z |
| `RU\LegalEntityInn` | F | [RU INN of an organisation and KPP](#ru-inn-of-an-organisation-and-kpp) | 2026-11-27 10:35Z |
| `RU\Kpp` | F | [RU INN of an organisation and KPP](#ru-inn-of-an-organisation-and-kpp) | 2026-11-27 10:35Z |
| `US\Ein` | F | [US EIN](#us-ein) | 2026-11-27 10:35Z |

## Summary

| Topic | Source | Status | What it fixes |
|---|---|---|---|
| ABN | ABR, "Format of the ABN" | reached | 11 digits, two leading check digits, mod 89 with weights, example |
| ACN | ASIC, "Australian Company Number digit check" | archive (2022-11-10); live URL now redirects to a page without the algorithm | 9 digits, weights 8..1, mod 10 complement, 10 → 0, examples |
| CNPJ | RFB, "CNPJ Alfanumérico — Perguntas e Respostas"; ADE COFIS nº 41/2017, Anexo II | reached | alphanumeric positions 1-12, ASCII − 48, weights, the remainder rule, examples; order `0001` is not a permanent head-office marker |
| UID | UIDV SR 431.031 Art. 5, 8 (Fedlex, Stand 15.07.2026); eCH-0097 v5.2 §2.4 | reached (eCH withdrawn 2021-07-02) | `CHE` + 8 digits + check, weights, check 10 never issued, example |
| USCC | 国发〔2015〕33号 (gov.cn); GB 32100-2015 | 33号 reached; GB 32100-2015 **unreachable** | 18 positions and their parts; no check algorithm |
| EU VAT | Commission, VIES "VAT identification number structure" (live translation data of the VIES application) | reached | prefix and body per Member State, `EL`, `XI` |
| SIREN / SIRET | INSEE definitions c2047, c1841 | reached | 9 / 14 digits, a check digit exists; **no algorithm and no La Poste rule** |
| GB company number | Companies House, URI Customer Guide v1.1 | reached (2012 document) | 8 characters, prefix list as of 2012 |
| GB VAT | VIES table (GB and XI rows); BMF UID rules (GB, XI) | reached | 9 or 12 digits, `GD` / `HA` + 3 digits; MOD97 / MOD9755 from the BMF text |
| UID construction rules | BMF (AT), "Information über die Konstruktionsregeln der Umsatzsteuer-Identifikationsnummern (UID)", Stand November 2020 | reached | national check digits of 17 prefixes, with samples |
| GSTIN | GST Council, "Registration under GST Law" flyer | reached | 15 characters: state code, PAN, entity code, check |
| Partita IVA | DM 23 dicembre 1976, art. 8-9 (GU 1999 reprint, allegato) | reached | 11 digits, 7 + 3 + check, the check rule |
| 法人番号 | NTA 「法人番号の構成」 | reached | 13 digits, check digit first, formula |
| 登録番号 (invoice) | NTA invoice leaflet; NTA 公表システム Web-API 仕様書 | reached | `T` + 13 digits; individuals get a number that is not a 法人番号 |
| RFC persona moral | SAT `tdCFDI.xsd` `t_RFC_PM` | archive (2026-10-31; live host answered 504) | 12 characters, pattern |
| NIP | MF regulation of 23.02.1999 (forms only); MP 1995 poz. 766; BMF UID rules (PL) | check: reached in the BMF text; no Polish text found | 10 digits; the check from the BMF text, report only |
| REGON | Rozporządzenie RM z 30.11.2015, § 12 | archive (Dziennik Ustaw PDF) | 9 / 14 digits, last digit is a check digit; **no algorithm** |
| ОГРН / ОГРНИП | Приказ Минфина № 165н от 30.10.2017, п. 7 | reached (official publication portal, scan) | 13 / 15 characters, first digit, mod 11 / mod 13 |
| ИНН ЮЛ / КПП | Приказ ФНС № ЕД-7-14/559@ от 26.06.2025, п. 2-3 | reached (official publication portal, scan) | 10-digit INN, unpublished check; KPP `NNNNPPXXX` |
| EIN | IRS, "How EINs are assigned and valid EIN prefixes" | reached (page reviewed 04-Nov-2026) | prefix table; no check digit |

## AU ABN

ABR, "Format of the ABN", <https://abr.business.gov.au/Help/AbnFormat>, read 2026-11-27 (reached):

> "The 11 digit ABN is structured as a 9 digit identifier with two leading check digits."

> "Subtract 1 from the first (left-most) digit of the ABN to give a new 11 digit number"; "Multiply each of the digits
> in this new number by a "weighting factor" based on its position"; "Sum the resulting 11 products"; "Divide the sum
> total by 89, noting the remainder"; "If the remainder is zero the number is a valid ABN"

Weighting table of the worked example: positions 1 to 11 weigh `10 1 3 5 7 9 11 13 15 17 19`. Example: "to check if
51 824 753 556 is a valid ABN ... Sum (Digit * weight) to give a total of 534 ... Divide 534 by 89 giving 6 with zero
remainder."

Outcome: **E**. Step 1 has no result for a first digit 0, so such a value is refused as a wrong check digit. Display form `51 824 753 556` (2-3-3-3).

## AU ACN

ASIC, "Australian Company Number digit check",
<https://asic.gov.au/for-business/registering-a-company/steps-to-register-a-company/australian-company-numbers/australian-company-number-digit-check/>.
On 2026-11-27 the live URL answers 301 and lands on the general ACN page, which has no algorithm ("An ACN is a unique
9-digit number that identifies a company"). Read from the Internet Archive copy of 2022-11-10 04:22:25 UTC
(`web.archive.org/web/20221110042225id_/…`, archive):

> "The Australian Company Number (ACN) is a nine digit number with the last digit being a check digit calculated using
> a modified modulus 10 calculation."

> "ASIC has adopted a convention of always printing and displaying the ACN in the format XXX XXX XXX; three blocks of
> three characters, each block separated by a blank. This is to assist readability and the inserted blanks do not form
> part of the ACN."

> "Step 1 - Apply weighting to digits 1 to 8." (weights `8 7 6 5 4 3 2 1`) "Step 2 - Sum the products"; "Step 3 -
> Divide by 10 to obtain remainder"; "Step 4 - Complement the remainder to 10"; "If the complement equals 10, set it to
> 0."; "the calculated check digit (6) equals the check digit (6) so ACN 004 085 616 is VALID."

Examples of valid ACNs on the page include `000 000 019`, `000 250 000`, `000 500 005`, `001 749 999`, `005 999 977`,
`010 749 961`. "Note that Australian Registered Body Numbers (ARBNs) and Australian Registered Scheme Numbers (ARSNs)
are constructed using the same formula."

Outcome: **E** (an official archive copy; the rule cannot change for numbers already issued). Display `000 000 019`.
`AU\BusinessIdentifierFactory`: a 9-digit value with a wrong ACN check is refused, as the plan says.

## BR CNPJ

1. Receita Federal, "CNPJ Alfanumérico — Perguntas e Respostas" (PDF of 2026-04-09),
   <https://www.gov.br/receitafederal/pt-br/centrais-de-conteudo/publicacoes/perguntas-e-respostas/cnpj/cnpj-alfanumerico.pdf>
   (reached):

   > (q. 1) "A nova identificação da pessoa jurídica (PJ) será composta por números de 0 a 9 e quaisquer uma das 26
   > letras de A até Z."
   >
   > The new identifier is made of the digits 0-9 and any of the 26 letters A-Z.

   > (q. 2) "mantendo os 14 dígitos atuais (14 posições): AA.AAA.AAA/AAAA-DV onde: A – Alfanumérico. Poderá ser
   > numerais de 0 a 9 e letras maiúsculas de A até Z. DV – Dígito Verificador utilizando o cálculo pelo módulo 11"
   >
   > 14 positions; positions 1-12 alphanumeric (digits, upper-case letters), the two check digits by modulus 11.

   > (q. 6) "A identificação atual do CNPJ, composta apenas por números, continuará válida"; (q. 7) "tanto o formato
   > numérico quanto o alfanumérico será válido em todos os processos"
   >
   > Existing all-digit CNPJs stay valid; both forms coexist.

   > (q. 14) "todos os caracteres que comporão a nova identificação do CNPJ numéricos e alfanuméricos, serão
   > transformados pelo código ASCII"; "Tomemos a letra "A" cujo decimal correspondente, no código ASCII, é 65.
   > Subtraindo 48 temos o valor 17 para o cálculo do módulo 11."
   >
   > Each character is replaced by its ASCII code minus 48 (`A` = 17).

   Worked example (q. 14): `12.ABC.345/01DE`, weights `5 4 3 2 9 8 7 6 5 4 3 2`, "Soma = 459", "Mod (459/11) = 8",
   "Primeiro dv = 11- 8 = 3"; second pass with weights `6 5 4 3 2 9 8 7 6 5 4 3 2`, "Soma = 424", "Mod (424/11) = 6",
   "Segundo dv = 11- 6 = 5"; result `12.ABC.345/01DE-35`.

   > (q. 25) "o sufixo 0001 continuará indicando a matriz no momento da geração do CNPJ. No entanto, essa associação
   > não será permanente. Com o tempo, uma filial pode se tornar a matriz (estabelecimento principal), mesmo possuindo
   > um número de ordem diferente de 0001. Assim, o sufixo 0001 deixa de ser um identificador definitivo de matriz"
   >
   > Order `0001` marks the head office only when the CNPJ is created; a branch can later become the head office with
   > another order number, so `0001` is no longer a definitive head-office marker.

   The FAQ does not state what happens when the remainder is 0 or 1 (it has no such example).

2. Ato Declaratório Executivo COFIS nº 41 (May 2017), Anexo II "Manual RERCT", REGRA_VALIDA_CNPJ,
   <http://sped.rfb.gov.br/estatico/27/69D86AF38819D6F10B6EE8C145B0005D5F41D2/ADE%2041_2017%20-%20Anexo%20II%20-%20Manual%20RERCT.pdf>
   (reached):

   > "No caso do CNPJ, o DV módulo 11 corresponde ao resto da divisão por 11 do somatório da multiplicação de cada
   > algarismo da base respectivamente por 9, 8, 7, 6, 5, 4, 3, 2, 9, 8, 7, 6 e 5, a partir da unidade. O resto 10 é
   > considerado 0."
   >
   > The check digit is the remainder mod 11 of the base digits weighted 9, 8, 7, ... from the units position; a
   > remainder of 10 counts as 0.

   Example: "CNPJ+DV = 18781203/0001-28".

   The ADE weights read from the right (`9 8 7 6 5 4 3 2 9 8 7 6` for 12 positions, `… 5` for 13) are, position by
   position, 11 minus the FAQ weights. So the ADE remainder is `(−S) mod 11` where S is the FAQ sum: FAQ remainder 0
   gives ADE remainder 0 (DV 0), FAQ remainder 1 gives ADE remainder 10, "considerado 0". The two official texts give
   the same digits, and together state the rule **remainder 0 or 1 → DV 0, otherwise 11 − remainder**. Check: the FAQ
   method with this rule gives `35` for `12ABC34501DE`, `28` for `187812030001` (the ADE example) and `81` for
   `112223330001`.

Outcome: **E**. Letters allowed in positions 1-12 only; positions 13-14 digits. `isHeadOffice()` is **not built**
(q. 25). Display `12.ABC.345/01DE-35`.

## CH UID

1. Verordnung über die Unternehmens-Identifikationsnummer (UIDV), SR 431.031, "vom 26. Januar 2011 (Stand am 15. Juli
   2026)", Fedlex filestore
   <https://fedlex.data.admin.ch/filestore/fedlex.data.admin.ch/eli/cc/2011/81/20260715/de/html/fedlex-data-admin-ch-eli-cc-2011-81-20260715-de-html.html>
   (reached; the `www.fedlex.admin.ch/eli/cc/2011/81/de` page needs JavaScript):

   > Art. 5 "Die UID besteht aus: a. dem Präfix «CHE»; b. einer nach dem Zufallsprinzip zugeteilten achtstelligen Zahl;
   > c. einer Prüfziffer."
   >
   > The UID consists of the prefix CHE, a randomly assigned eight-digit number and a check digit.

   > Art. 8 "1 Die UID-Ergänzung für das Handelsregister lautet: a. deutsch «HR»; b. französisch «RC»; c. italienisch
   > «RC». 2 Die UID-Ergänzung für das Mehrwertsteuerregister lautet: a. deutsch «MWST»; b. französisch «TVA»; c.
   > italienisch «IVA». 3 Die UID-Ergänzung wird der UID nachgestellt."; "5 … ist die Verwendung der UID-Ergänzung durch
   > die UID-Einheiten freiwillig."
   >
   > The supplement (HR/RC, MWST/TVA/IVA) follows the UID and is voluntary: it is not part of the value.

2. eCH-0097 "Datenstandard Unternehmensidentifikation" v5.2, status "Aufgehoben" (2021-07-02),
   <https://www.ech.ch/sites/default/files/imce/eCH-Dossier/eCH-Dossier_PDF_Publikationen/Hauptdokument/STAN_d_NUL_2021-07-02_eCH-0097_V5.2.0_Datenstandard%20Unternehmensidentifikation.pdf>
   (reached), §2.4.2:

   > "Die Prüfziffer wird nach dem Modulo11 berechnet." Multipliers "5 4 3 2 7 6 5 4"; "Der verbleibende Rest (Modulo
   > 11) wird von 11 subtrahiert und die daraus resultierende Zahl ist die Prüfziffer."; "Falls sich als Prüfziffer eine
   > "10" ergibt, so wird diese Nummer nicht vergeben. Der Code wäre also ungültig."; "Ergibt sich aus der Division der
   > Produktensumme durch 11 eine ganze Zahl ohne Rest, wird als Prüfziffer die Null (0) eingesetzt."; "Beispiel:
   > 10932255 wird zu CHE109322551"
   >
   > Mod 11 with weights 5 4 3 2 7 6 5 4, check = 11 − remainder; a check of 10 is never issued; remainder 0 gives 0.

   §2.4.1 also names a prefix `ADM` for "Administrativeinheiten" (units identified by administrations that are not
   enterprises under the UID law), numbered in the same system. UIDV Art. 5 names only `CHE`.

   Licence: "eCH-Standards sind vollständig dokumentiert und frei von lizenz- und/oder patentrechtlichen
   Einschränkungen."

Outcome: **E**; a computed check of 10 is refused as `NEVER_ISSUED`. `ADM` is not accepted (UIDV Art. 5). Display
`CHE-109.322.551`.

## CN unified social credit code

1. 国务院关于批转发展改革委等部门法人和其他组织统一社会信用代码制度建设总体方案的通知 (国发〔2015〕33号),
   <https://www.gov.cn/zhengce/content/2015-06/17/content_9858.htm> (reached):

   > 「统一代码设计为18位，由登记管理部门代码、机构类别代码、登记管理机关行政区划码、主体标识码（组织机构代码）、校验码五个部分组成」
   >
   > The code has 18 positions in five parts: registration authority, organisation type, administrative division,
   > subject identifier (organisation code), check code.

   > 「第一部分（第1位）：登记管理部门代码，使用阿拉伯数字或英文字母表示。」「第二部分（第2位）：机构类别代码，使用阿拉伯数字或英文字母表示。」
   > 「第三部分（第3—8位）：登记管理机关行政区划码，使用阿拉伯数字表示。」「第四部分（第9—17位）：主体标识码（组织机构代码），使用阿拉伯数字或英文字母表示。」
   > 「第五部分（第18位）：校验码，使用阿拉伯数字或英文字母表示。」
   >
   > Position 1 and 2: digit or letter; positions 3-8: digits (administrative division, GB/T 2260); positions 9-17:
   > digits or letters; position 18: check code, digit or letter.

2. GB 32100-2015 「法人和其他组织统一社会信用代码编码规则」, mandatory national standard, 现行, published 2015-09-17, in force
   2015-10-01 (openstd.samr.gov.cn record `hcno=24691C25985C1073D3A7C85629378AC0`, reached). **Full text
   unreachable:** the "在线预览" viewer at `c.gb688.cn` redirects a non-browser client back to the record page and needs a
   browser with a verification step (not bypassed); no browser was available (the Chrome extension was not
   connected). Searched gov.cn hosts for a copy of the standard or of its check-code clause (lingbao.gov.cn,
   fgw.sh.gov.cn, amr.sz.gov.cn results; the Shanghai copy of 33号 answered 502): none carries the alphabet or the
   weights. The alphabet without `I O Z S V` and the weights `3^(i−1) mod 31` appear only in libraries and blogs (not
   relied on).

Outcome: **F**: 18 characters; positions 3-8 digits; the other positions `[0-9A-Z]`. The restricted alphabet is not
enforced (it comes only from the unread standard). Fallback recorded: a later minor may add a report-only check once
GB 32100-2015 is read.

## EU VAT number (VIES)

European Commission, VIES, FAQ "VAT identification number structure". The page <https://ec.europa.eu/taxation_customs/vies/#/faq>
is a JavaScript application; its table is the application's own translation data,
<https://ec.europa.eu/taxation_customs/vies/rest-api/translations?lang=en> (keys `faq_label_<MS>format`,
`faq_lbl_<MS>formatdesc`, `faq_txt_notes`, `faq_lbl_remarks`), read 2026-11-27 10:37Z (reached). Rows (format;
structure, prefix excluded):

| Prefix | Format | Structure |
|---|---|---|
| AT | `ATU99999999` (note 1) | 1 block of 9 characters |
| BE | `BE0999999999`, `BE1999999999` | 1 block of 10 digits |
| BG | `BG999999999` or `BG9999999999` | 9 or 10 digits |
| CY | `CY99999999L` | 1 block of 9 characters |
| CZ | `CZ99999999`, `CZ999999999`, `CZ9999999999` | 8, 9 or 10 digits |
| DE | `DE999999999` | 9 digits |
| DK | `DK99 99 99 99` | 4 blocks of 2 digits |
| EE | `EE999999999` | 9 digits |
| EL | `EL999999999` | 9 digits |
| ES | `ESX9999999X` (note 4) | 1 block of 9 characters |
| FI | `FI99999999` | 8 digits |
| FR | `FRXX 999999999` | 1 block of 2 characters, 1 block of 9 digits |
| HR | `HR99999999999` | 11 digits |
| HU | `HU99999999` | 8 digits |
| IE | `IE9S99999L`, `IE9999999LL` | 8 or 9 characters |
| IT | `IT99999999999` | 11 digits |
| LT | `LT999999999` or `LT999999999999` | 9 or 12 digits |
| LU | `LU99999999` | 8 digits |
| LV | `LV99999999999` | 11 digits |
| MT | `MT99999999` | 8 digits |
| NL | `NLSSSSSSSSSSSS` | 1 block of 12 characters |
| PL | `PL9999999999` | 10 digits |
| PT | `PT999999999` | 9 digits |
| RO | `RO999999999` | "1 block of minimum 2 digits and maximum 10 digits" |
| SE | `SE999999999999` | 12 digits |
| SI | `SI99999999` | 8 digits |
| SK | `SK9999999999` | 10 digits |
| XI | `XI999 9999 99`, `XI999 9999 99 999` (note 5), `XIGD999` (note 6), `XIHA999` (note 7) | 3+4+2 digits; or followed by 3 digits; or 1 block of 5 characters |

The data also carries a `GB` row identical to `XI` (legacy); the plan refuses `GB` in `EU\VatNumber`.

> Remarks: "Format excludes 2 letter alpha prefix"; "9: A digit"; "X: A letter or a digit"; "S: A letter; a digit;
> "+" or "*""; "L: A letter"

> Notes: "1: The 1st position following the prefix is always "U"."; "4: The first and last characters may be alpha or
> numeric; but they may not both be numeric."; "5: Identifies branch traders."; "6: Identifies Government
> Departments."; "7: Identifies Health Authorities."; "8: All letters are case sensitive. Please follow the exact syntax
> of the VAT number shown."

Notes 2 ("The first digit following the prefix is always zero ('0').") and 3 ("The (new) 10-digit format is the
result of adding a leading zero to the (old) 9-digit format.") are attached to no row in the current data; the BE row
shows both `0` and `1` as first digit, so `BE1…` is accepted.

IE is accepted wider than the two printed formats (`[0-9][0-9A-Z+*][0-9]{5}[A-Z]{1,2}`): the row says "8 or 9 characters" and 8-character numbers of 7 digits and one letter are still issued, so none is refused.

Outcome: **F** per prefix as in the table; `hasValidCheckDigit(): ?bool` reports, never refuses, the national check: the
IT body with the partita IVA rule (shared with `IT\PartitaIva`, owner ruling 2026-11-27 UTC) and, from 0.2.0, AT, BE, DE,
DK, EE, FI, HU, IE, LT, LU, NL, PL, PT, SE, SI, SK and XI from the [BMF UID construction rules](#bmf-uid-construction-rules)
(ruling 2026-12-04 UTC). It returns null for every other prefix (BG, CY, CZ, EL, ES, FR, HR, LV, MT, RO: publication
not agreed) and for an `XI` body of the `GD` / `HA` form.

## BMF UID construction rules

Bundesministerium für Finanzen (Austria), "Information über die Konstruktionsregeln der Umsatzsteuer-Identifikationsnummern
(UID)", "Stand: November 2020" (PDF, 33 pages, footer "02.11.2020"),
<https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf>,
read 2026-12-04 06:05Z (UTC), reached on `www.bmf.gv.at` (the bare `bmf.gv.at` host returned an empty body). Every quote below
was re-read from that PDF.

> "Folgende Konstruktionsregeln wurden vom jeweiligen Mitgliedstaat aufgrund bilateraler Vereinbarungen zur
> Veröffentlichung freigegeben. Die Darstellungsform der Konstruktionsregeln wurde an die Vorgabe der EU-Kommission
> angepasst."
>
> The following construction rules were released for publication by each Member State under bilateral agreements; the
> layout follows the European Commission's template.

The publisher is a tax authority and each rule is published with the issuing state's consent (ruling of 2026-12-04, see
the top of this file). Limits: the text is dated 2020, and it is the Austrian authority's text, not each state's own. For EL, ES, FR, CY, CZ, LV, MT, BG, RO and HR it says "Einer
Veröffentlichung der Konstruktionsregeln ... wurde nicht zugestimmt" (publication not agreed), so those prefixes stay
without a check. Every rule is **report only**: `hasValidCheckDigit()` never refuses a value. The report implements the
check digit and nothing else; the other conditions of a rule (ranges, first digits, suffixes) are listed under "not
applied" below. Principle: Range-row conditions and Rules-row conditions that are not check digits (NL C11C12 / C13C14, SE C11C12, IT
office code, allocation ranges) are not applied. A body that does not have the shape a rule computes on reports false;
a shape that no published version of a rule covers (IE: nine characters with a letter at C2 or with C9 outside A-I, for
example `IE1234567TW`) reports null, because the text publishes no check for it.

| Prefix | BMF page | Rule as implemented (quote) | Samples used (all of the document's) | Not applied |
|---|---|---|---|---|
| AT | 1 | C9 = `(10 – (R + C2 + C4 + C6 + C8 + 4) modulo 10) modulo 10`, `R = S3 + S5 + S7`, `Si = INT(Ci / 5) + (Ci * 2) modulo10` | `U10223006` | C1 = `U` (already the VIES shape) |
| BE | 2 | "[C8 C9] 97 - ([C0 C1 C2 C3 C4 C5 C6 C7] modulo 97)" | `0776091951` (given for both the "bis 31.12.2019" and the "ab 01.01.2020" text) | C0 `0` until 31.12.2019, `0`-`1` from 01.01.2020 (agrees with the VIES shape); remainder 0 gives 97 |
| DE | 3 | the iteration `P = 10; S = CN + P; M = S modulo 10; if M = 0 then M = 10; P = (2*M) modulo 11`, for C1..C8; `R = 11 – P`; `if R = 10 then C9 = 0 else C9 = R` | `111111125` | C1 > 0 |
| DK | 4 | "R = (2*C1 + 7*C2 + 6*C3 + 5*C4 + 4*C5 + 3*C6 + 2*C7 + C8)", "R is divisible by 11" | `88146328` | C1 > 0 |
| EE | 22 | "A1 = 3*C1 + 7*C2 + 1*C3 + 3*C4 + 7*C5 + 1*C6 + 3*C7 + 7*C8; A2 = CEIL(A1;10); C9 = A2 - A1" | `100207415` | C1C2 = 10 |
| FI | 6 | "R = 11 - (7*C1 + 9*C2 + 10*C3 + 5*C4 + 8*C5 + 4*C6 + 2*C7) modulo11; If R = 10 then, VAT number is invalid; If R = 11 then C8 = 0; Else C8 = R" | `09853608` | none |
| HU | 23 | "A1 = 9*C1 + 7*C2 + 3*C3 + 1*C4 + 9*C5 + 7*C6 + 3*C7"; the "number in the right hand column of A1" is 0 then C8 = 0, otherwise C8 = 10 minus it | `21376414`, `10597190` | none |
| IE | 10-11 | version 1 (old style, C2 a letter, `+` or `*`): N = [0 C3 C4 C5 C6 C7 C1], weights 8..2, modulo 23; version 2 (7 digits + letter): weights 8..2 over C1..C7, modulo 23; version 3 (9 characters): the same plus `LetterToNumber(C9)*9`; the letter is "0-W, 1-A, 2-B ... 22-V" | `8Z49289F`, `3628739L`, `3628739UA` | C8 range A-W, C9 range A-I (an IE shape no version covers reports null) |
| IT | 12 | already `IT\PartitaIva` / `ItalianCheckDigit` (the BMF text gives the same rule) | `00000010215` | office code (see below) |
| LT | 24 | format 1 (9 digits): "A1 = 1*C1 + 2*C2 + ... + 8*C8; R1 = A1 modulo 11; If R1 <> 10, then C9 = R1; Else A2 = 3*C1 + 4*C2 + ... + 9*C7 + 1*C8; R2 = A2 modulo 11; If R2 = 10, then C9 = 0; Else C9 = R2"; format 2 (12 digits) the same with weights 1..9, 1, 2 and 3..9, 1, 2, 3, 4 over C1..C11, check C12 | `213179412`, `290061371314` | C8 = 1 (9 digits), C11 = 1 (12 digits) |
| LU | 13 | "[C7 C8] = ([C1 C2 C3 C4 C5 C6]) Modulo 89" | `10000356` | none |
| NL | 14-17 | modulo 11 first: "A1 = C1*9 + C2*8 + ... + C8*2; A2 = A1 modulo 11; If A2 = 10 then number is invalid else C9 = A2"; "If a VAT-ID validates for the modulo 11, no validation should be performed for the modulo 97"; only if that fails, modulo 97 over `NL` plus the body with every letter replaced by two digits (A = 10 ... Z = 35, `+` = 36, `*` = 37): "C1... C14 modulo 97 = 1" | `010000446B01` (modulo 11), `NL123456789B13` (modulo 97, 23211234567891113) | [C11 C12] > 00, [C13 C14] in 02-98 (`B` only selects the modulo 11 group) |
| PL | 27 | "A1 = 6*C1 + 5*C2 + 7*C3 + 2*C4 + 3*C5 + 4*C6 + 5*C7 + 6*C8 + 7*C9; R = A1 modulo 11; If R = 10, then VAT number is invalid; C10 = R" | `5260001246` | none; shared by `PL\Nip` |
| PT | 18 | "R = 11 – (9*C1 + 8*C2 + 7*C3 + 6*C4 + 5*C5 + 4*C6 + 3*C7 + 2*C8) modulo 11; If R= 10 or R= 11, Then R = 0; C9 = R" | `502757191` | C1 > 0 |
| SE | 19 | "C10 = (10 – (R + C2 + C4 + C6 + C8) modulo 10) modulo 10; R = S1 + S3 + S5 + S7 + S9; Si = INT(Ci/5) + (Ci*2)modulo 10" | `556188840401` | [C11 C12] 01-94 |
| SI | 28 | "A1 = C1*8 + C2*7 + C3*6 + C4*5 + C5*4 + C6*3 + C7*2; R = 11 - (A1 modulo 11); If R = 10, then C8 = 0; else if R = 11 then number is invalid; else C8 = R" | `15012557` | C1..C7 from 1000000 |
| SK | 29 | "[C1 ... C10] modulo 11 = 0" | `4030000007` (valid), `5407062531` (the document's invalid one: modulo 11 is not 0) | C1 in 1-9, C3 one of 2, 3, 4, 7, 8, 9 |
| XI | 32-33 | the GB rule below ("Der Algorithmus ... ist der gleiche") | `434031494` | as GB |
| GB | 8-9 | "R1 = (8*C1 + 7*C2 + 6*C3 + 5*C4 + 4*C5 + 3*C6 + 2*C7 + C8C9) modulo 97; R2 = ((...) + 55) modulo 97; Either R1 or R2 must equal to zero." A 12-digit branch number is checked on its first nine digits ("[C1 ... C9 C10 C11 C12] for Branches") | `434031494` | see GB below |

Readings that were not literal:

- **IE old-style sample**: the BMF prints "R=12" and then "Check Character(11) = L"; the table gives 12 = L, so the
  rule as written gives `L` and the sample passes.
- **HU**: "the number in the right hand column of A1" is read as the units digit of A1.
- **NL**: the modulo 11 test is applied to the text's modulo 11 format (nine digits, `B`, two digits); any other body is
  judged by modulo 97 only, and the result is mod 11 or mod 97, as the text concludes. The "[C13 C14] in the range 02 - 98" and "[C11 C12] > 00"
  conditions are not applied.
- **GB / XI**: the "Range" row lists C1..C7 blocks that are excluded per method (MOD97: 0100000...0999999,
  9490001...9700000, 9990001...9999999; MOD9755: 0000001...0100000, 0100001...1000000), and the sample's verdict says the
  number "does not fall into the restricted range of MOD97 (R1) and is therefore valid". The text names the method of each range ("MOD97 (R1): Not in ...", "MOD9755 (R2): Not in ..."), but they sit in the
  "Range" row, which is an allocation row; like every other Range row they are not applied, so a formula-valid number
  inside an excluded range reports true. The ranges, "[C1 C2 C3] from 000 to 009 are numbers for Isle of Man", "[C10 C11 C12]
  >000" and "[C1 ... C9] >000000000" are **not applied**; the report is the formula only. The `GD` / `HA` forms get no
  check in the text, so `GB\VatNumber::hasValidCheckDigit()` and `EU\VatNumber` (XI) report **null** for them.
- **HMRC**: the HMRC Enquiry Manual EM3058 says "the last two numbers are calculated by applying a standard formula to
  the other seven numbers" and then "(This content has been withheld because of exemptions in the Freedom of
  Information Act 2000)". HMRC itself withholds the formula; the BMF publication of the rule the UK released is the only
  official text with it (<https://www.gov.uk/hmrc-internal-manuals/enquiry-manual/em3058>, read 2026-12-04).

Narrower format facts not applied (not contradictions of the VIES shape; "not applied: never refuse a still-valid
value"):

- **GB** `GD` numbers 000-499 and `HA` numbers 500-999 (BMF p. 8); HMRC VATGPB9400 adds that health authorities "have
  registration numbers beginning with 654 followed by six digits". `GB\VatNumber` accepts any three digits.
- **RO** "Seit 5.12.2007 keine Führungsnullen!" (no leading zeros since 5 December 2007); `ViesFormats` accepts a
  leading zero. RO has no check (publication not agreed).
- **IT** office code: "[C8 C9 C10] (>000 and <101) or (=120) or (=121) or (=999) or (=888)", while the BMF's own
  sample says "< 151"; the text contradicts itself and is outdated, so it is not enforced (see `PartitaIva::officeCode()`).
- **FR** TVA key: BOFiP says two digits, VIES and the package accept two letters or digits; FR has no check
  (publication not agreed).
- **EE** `10` at the start; **SI** C1..C7 at least 1000000; **SK** C1 and C3 sets; **DE**, **PT**, **DK** first digit
  above 0; **LT** the `1` at C8 / C11; **SE** [C11 C12] 01-94; **NL** `B` at C10 and suffix above 00.

## FR SIREN and SIRET

INSEE, "Numéro Siren", <https://www.insee.fr/fr/metadonnees/definition/c2047> (reached):

> "Le numéro SIREN est un identifiant de neuf chiffres attribué à chaque unité légale. Les huit premiers chiffres n'ont
> aucune signification. Le neuvième chiffre est un chiffre de contrôle de validité du numéro."
>
> Nine digits; the ninth is a check digit.

INSEE, "Numéro Siret", <https://www.insee.fr/fr/metadonnees/definition/c1841> (reached):

> "Cet identifiant numérique de 14 chiffres est articulé en deux parties : la première est le numéro Siren de l'unité
> légale à laquelle appartient l'unité Siret ; la seconde, habituellement appelée NIC (Numéro Interne de Classement),
> se compose d'un numéro d'ordre à quatre chiffres attribué à l'établissement et d'un chiffre de contrôle, qui permet de
> vérifier la validité de l'ensemble du numéro Siret."
>
> 14 digits: the SIREN, then the NIC (4-digit order number + a check digit over the whole SIRET).

**Not confirmed:** INSEE names no algorithm. The Luhn formula and the La Poste exception (SIREN `356000000`, digit sum a
multiple of 5) appear only in libraries and third-party validators (searched insee.fr on 2026-11-27).

Outcome: **F** for both (ruling above): 9 / 14 digits, no `hasValidCheckDigit()`; the La Poste case (SIREN
`356000000`) needs no special handling. `siren()` and `nic()` follow INSEE's split. A report-only Luhn check can come in
a minor once an official text with the algorithm (and the La Poste rule) is read.

## GB company number

Companies House, "Uniform Resource Identifiers (URI) Customer Guide", version 1.1 (05/12),
<https://assets.publishing.service.gov.uk/media/5d08c0f340f0b6094a379078/uniformResourceIdentifiersCustomerGuide.pdf>
(reached):

> "e.g. under the URI scheme company number 02050399 would be represented as: …/doc/company/02050399"; "Where a company
> number contains a prefix e.g. SC, NI, FC, the prefix should be provided in upper case. e.g. company number SC002180"

"List of Company Numbers and Prefixes": England & Wales company (no prefix), `AC`, `ZC`, `FC`, `GE`, `LP`, `OC`, `SE`,
`SA`, `SZ`, `SF`, `GS`, `SL`, `SO`, `SC`, `ES`, `NA`, `NZ`, `NF`, `GN`, `NL`, `NC`, `R0` ("Northern Ireland Company
(pre partition)"), `NI`, `EN`; and, with name and number only, `IP`, `SP`, `IC`, `SI`, `NP`, `NV`, `RC`, `SR`, `NR`,
`NO`.

The list dates from 2012 and is not complete today (prefixes created later are not in it), and `R0` carries a digit.

Outcome: **F**: 8 characters `[0-9A-Z]{8}`: the guide lists `IP`, `SP`, `IC`, `SI`, `NP`, `NV`, `RC`, `SR`, `NR`, `NO` without a
layout and letter-suffixed numbers (an `IP` number ending in a letter, for example) may exist, so no finer shape is enforced; `prefix(): ?string` returns the
first two characters when the value starts with a letter (every listed prefix has two, `R0` included; null when it starts with a digit) and is never checked against the 2012 list. No
zero-padding.

## GB VAT number

Structure from the VIES table above (GB and XI rows, Commission, reached): `999 9999 99` (9 digits), `999 9999 99 999`
("Identifies branch traders"), `GD999` ("Identifies Government Departments"), `HA999` ("Identifies Health
Authorities"). HMRC's own pages on VAT number forms were **not reached** in this task (not fetched); the structure rests
on the Commission's VIES rows only. HMRC itself withholds the check formula (EM3058, see
[BMF UID construction rules](#bmf-uid-construction-rules)); the check digits are the BMF text's MOD97 / MOD9755.

Outcome: **R** (0.2.0): the format is enforced, `hasValidCheckDigit(): ?bool` reports the check digits, null for the
`GD` / `HA` forms (the BMF text gives no check for them). The excluded ranges and the `GD` 000-499 / `HA` 500-999 split
are not applied. Stored without `GB`.

## IN GSTIN

GST Council, flyer "Registration under GST Law" (PDF of 2019-07-27),
<https://gstcouncil.gov.in/sites/default/files/e-version-gst-flyers/Registration_under_GST_Law_new.pdf> (reached):

> "the supplier is allotted a 15-digit GST identification number called "GSTIN" … The first 2 digits of the GSTIN is
> the State code, next 10 digits are the PAN of the legal entity, the next two digits are for entity code, and the last
> digit is check sum number."

No official text with the check algorithm or with the fixed `Z` in position 14 was found (cbic-gst.gov.in and gst.gov.in
results carry neither).

Outcome: **F**: 15 characters `[0-9A-Z]`, positions 1-2 digits. `stateCode()`, `pan()` (10 characters, string),
`entityCode()` (positions 13-14 as the flyer counts them). The `Z` and the state-code list are not enforced.

## IT partita IVA

DM 23 dicembre 1976 "Sistemi di codificazione dei soggetti da iscrivere all'anagrafe tributaria", reprinted as an
allegato of the DM 19 aprile 1999, GU Serie Generale n. 97 del 27-04-1999, S.O. n. 83 (099A3188),
<https://www.gazzettaufficiale.it/atto/serie_generale/caricaArticolo?art.versione=1&art.idGruppo=0&art.flagTipoArticolo=6&art.codiceRedazionale=099A3188&art.idArticolo=1&art.idSottoArticolo=1&art.idSottoArticolo1=10&art.dataPubblicazioneGazzetta=1999-04-27&art.progressivo=0>
(reached):

> Art. 8 "Il numero di codice fiscale dei soggetti diversi dalle persone fisiche e' costituito da una espressione
> numerica di undici cifre. Le prime sette cifre rappresentano il numero di matricola del soggetto nell'ambito della
> provincia in cui ha sede l'ufficio che attribuisce il numero di codice fiscale … Le tre cifre dall'ottava alla decima
> rappresentano il codice identificativo della provincia in cui ha sede l'ufficio che attribuisce il numero di codice
> fiscale. L'undicesimo carattere ha funzione di controllo dell'esatta trascrizione delle prime dieci cifre."
>
> Eleven digits: a 7-digit serial number, a 3-digit code (digits 8-10) of the province of the attributing office, and
> a check character.

> Art. 9 "si sommano i valori di ciascuna delle cinque cifre di ordine dispari, partendo da sinistra; si raddoppia ogni
> cifra di ordine pari e, se il risultato e' un numero di due cifre, esso si riduce ad una sola sommando la cifra
> relativa alle decine e quella relativa alle unita'; si sommano quindi tutti i precedenti risultati; si determina il
> totale delle due somme di cui sopra; si sottrae da dieci la cifra relativa alle unita' del precedente totale. Il
> carattere di controllo e' la cifra relativa alle unita' del risultato."
>
> Sum the five odd-position digits; double each even-position digit, reducing a two-digit result to the sum of its
> digits; add both sums; the check is the units digit of (10 − units digit of the total).

Art. 10 gives the provisional number of a natural person the same structure ("le cifre dall'ottava alla decima
identificano l'ufficio").

The text that makes the partita IVA the same number was not read today: the Agenzia delle Entrate brochure on the codice
fiscale of enti (`agenziaentrate.gov.it/…/BrochureCF_Enti_mod.pdf`) answered 403 to curl and WebFetch. Check:
`00743110157` passes art. 9, `00743110158` fails.

Residual risk: the E branch rests on art. 8-9, which define the numeric codice fiscale of non-natural persons. The
official text stating that the partita IVA is the same number (same structure and check) was **not read**: the
Agenzia delle Entrate brochure answered 403 on 2026-11-27. If the partita IVA followed another rule, a valid number
could be refused. The class docblock records this risk; the same rule backs the IT body check in `EU\VatNumber`.

Outcome: **E** (as the plan fixes). `officeCode()` (controller ruling) returns digits 8-10; its docblock quotes both
art. 8 ("codice identificativo della provincia") and art. 10 ("identificano l'ufficio").

## JP corporate number

National Tax Agency, 「法人番号の構成」, <https://www.houjin-bangou.nta.go.jp/documents/houjinbangounokousei.pdf> (reached):

> 「法人番号（13桁）は、12桁の「基礎番号」と１桁の「検査用数字」により構成されています。（政令35①）」
>
> The 13-digit corporate number is a 12-digit base number plus one check digit.

> 「検査用数字(チェックデジット)は、以下の算式により、算出されます。（財務省令２）」 算式: ９ − (Σ_{n=1}^{12} Ｐn × Ｑn を 9 で除した余り);
> 「Ｐn：基礎番号の最下位の桁を１桁目としたときのn桁目の数字」「Ｑn：nが奇数のとき １、nが偶数のとき ２」
>
> Check digit = 9 − (Σ Pn × Qn mod 9), Pn the n-th digit of the base number counted from the right, Qn = 1 for odd n
> and 2 for even n.

The table puts the check digit in position 13 counted from the right (the first character), values 「１～９」 for
registered companies.

Outcome: **E**.

## JP qualified invoice issuer number

1. NTA leaflet (適格請求書等保存方式, PDF modified 2022-12-22),
   <https://www.nta.go.jp/taxes/shiraberu/zeimokubetsu/shohi/keigenzeiritsu/pdf/300416.pdf> (reached):

   > 「通知される登録番号の構成は、以下のとおりです。・法人番号を有する課税事業者 Ｔ＋法人番号 ・上記以外の課税事業者（個人事業者、人格のない社団等） Ｔ＋13 桁の数字」
   >
   > Registration number: `T` + corporate number for a business with a corporate number; `T` + 13 digits for others
   > (sole proprietors, unincorporated associations).

2. NTA, 適格請求書発行事業者公表システム Web-API 機能 仕様書 (PDF modified 2024-08-23),
   <https://www.invoice-kohyo.nta.go.jp/files/k-web-api-kinou.pdf> (reached): the request parameter is 「"T"＋13桁の登録番号」;
   error 0005 「登録番号がT＋数字13桁で指定されていない場合」 (no check-digit error is listed). The specification's own
   sample numbers `T8040001999011`, `T8040001999012`, `T8040001999018` do not pass the 法人番号 check digit.

No official text says the 13 digits of a sole proprietor's number carry the 法人番号 check digit, and NTA's own samples
fail it.

Outcome: **built, F**: `T` + 13 digits, canonical with the `T`. No check (enforcing it would refuse NTA's examples and,
possibly, valid sole-proprietor numbers).

## MX RFC of a legal entity

SAT, Catálogo de tipos de datos del CFDI, `tdCFDI.xsd`,
<http://www.sat.gob.mx/sitio_internet/cfd/tipoDatos/tdCFDI/tdCFDI.xsd>. The live host answered 504 on 2026-11-27; read
from the Internet Archive copy of 2026-10-31 19:16:29 UTC (same digest as the copies of 2026-08-02 and 2026-10-27;
archive):

```xml
<xs:simpleType name="t_RFC_PM">
  <xs:annotation>
    <xs:documentation>Tipo definido para la expresión de un Registro Federal de Contribuyentes de persona moral.</xs:documentation>
  </xs:annotation>
  <xs:restriction base="xs:string">
    <xs:whiteSpace value="collapse"/>
    <xs:minLength value="12"/>
    <xs:pattern value="[A-Z&amp;Ñ]{3}[0-9]{2}(0[1-9]|1[012])(0[1-9]|[12][0-9]|3[01])[A-Z0-9]{2}[0-9A]"/>
  </xs:restriction>
</xs:simpleType>
```

The homoclave and its last character have no published algorithm. `Ñ` is part of the official pattern (not ASCII).

Outcome: **F**: the pattern exactly.

## PL NIP

**Not confirmed.** Tried on 2026-11-27: `isap.sejm.gov.pl` (bot check "Pardon Our Interruption" and an image code;
not bypassed), `api.sejm.gov.pl` and `eli.gov.pl` (proxy 502), `dziennikustaw.gov.pl` (502). Internet Archive copies:
Rozporządzenie Ministra Finansów z dnia 23 lutego 1999 r. (Dz. U. Nr 16, poz. 144, `dziennikustaw.gov.pl/D1999016014401.pdf`,
copy of 2011-11-12) only sets the forms ("Określa się wzory formularzy zgłoszeń identyfikacyjnych"); the earlier
zarządzenie MF z 21 grudnia 1995 r. (MP Nr 68, poz. 766) has no usable archive copy (404). The weights
`6 5 7 2 3 4 5 6 7` mod 11 appear only in secondary guides.

Outcome: **R** (0.2.0): 10 digits enforced; `hasValidCheckDigit(): bool` reports the rule the BMF publishes for the Polish
UID (the Polish VAT body is the NIP): weights `6 5 7 2 3 4 5 6 7`, modulo 11, a remainder of 10 is invalid. No Polish
official text with the weights was found, so the source is the Austrian authority's publication; see
[BMF UID construction rules](#bmf-uid-construction-rules). `EU\VatNumber` (`PL`) uses the same helper.

## PL REGON

Rozporządzenie Rady Ministrów z dnia 30 listopada 2015 r. w sprawie sposobu i metodologii prowadzenia i aktualizacji
krajowego rejestru urzędowego podmiotów gospodarki narodowej, wzorów wniosków, ankiet i zaświadczeń (Dz. U. 2015 poz.
2009). Internet Archive copy of 2025-09-30 07:27:36 UTC of `https://dziennikustaw.gov.pl/D2015000200901.pdf` (archive,
signed PDF of the Dziennik Ustaw):

> § 12 ust. 3 "Numer identyfikacyjny REGON podmiotu gospodarki narodowej składa się z dziewięciu cyfr, które nie mogą
> mieć ukrytego lub jawnego charakteru znaczącego, określającego pewne cechy podmiotu, przy czym osiem pierwszych cyfr
> stanowi liczbę porządkową, a dziewiąta – cyfrę kontrolną."
>
> Nine digits: an 8-digit serial number and a check digit.

> § 12 ust. 8 "Numer identyfikacyjny REGON jednostki lokalnej składa się z czternastu cyfr, przy czym dziewięć
> pierwszych cyfr jest tożsame z numerem identyfikacyjnym REGON osoby prawnej, jednostki organizacyjnej niemającej
> osobowości prawnej lub osoby fizycznej prowadzącej działalność gospodarczą, cztery kolejne cyfry są liczbą porządkową
> przypisaną jednostce lokalnej, a czternasta cyfra – cyfrą kontrolną."
>
> Fourteen digits for a local unit: the 9-digit REGON, a 4-digit serial number and a check digit.

The regulation and its annexes (forms, character table) give **no algorithm**; the earlier regulation of 27 July 1999
(Dz. U. Nr 69, poz. 763, archive copy of the ISAP PDF, scanned) has the same structure in § 6 without weights on the
pages read. The weights (9 digits `8 9 2 3 4 5 6 7`, 14 digits `2 4 8 5 0 9 7 3 6 1 2 4 8`, mod 11, 10 → 0) appear only
in secondary sources.

Outcome: **F** (ruling above): 9 or 14 digits; `isLocalUnit()` for 14 digits; no `hasValidCheckDigit()`. The
regulation confirms a check digit exists, so a report-only check can come in a minor once an official text with the
algorithm is read.

## RU OGRN and OGRNIP

Приказ Минфина России от 30.10.2017 № 165н «Об утверждении Порядка ведения Единого государственного реестра
юридических лиц и Единого государственного реестра индивидуальных предпринимателей …», registered by the Ministry of
Justice on 16.01.2018 No. 49645. Official publication, <http://publication.pravo.gov.ru/document/0001201801170015>
(17.01.2018; PDF `publication.pravo.gov.ru/file/pdf?eoNumber=0001201801170015`, a scan, read as page images; reached):

> п. 7 «ГРН записи, внесенной в ЕГРЮЛ, состоит из 13 знаков, расположенных в следующей последовательности: С Г Г К К Х
> Х Х Х Х Х Х Ч. ГРН записи, вносимой в ЕГРИП, состоит из 15 знаков …: С Г Г К К Х Х Х Х Х Х Х Х Х Ч»
>
> A record number in the legal-entity register has 13 characters, in the sole-proprietor register 15.

> «С (1-й знак) - признак отнесения ГРН записи: к ОГРН - 1, 5; к ОГРНИП - 3; к ГРН - 2, 6, 7, 8, 9 (для ЕГРЮЛ), 4 (для
> ЕГРИП); ГГ (2-й, 3-й знаки) - две последние цифры года внесения записи; КК (4-й, 5-й знаки) - кодовое обозначение
> субъекта Российской Федерации …»
>
> First character: 1 or 5 for OGRN, 3 for OGRNIP (2, 6-9 and 4 are other record numbers); 2-3: last two digits of the
> year; 4-5: region code.

> «Ч (13-й знак для ЕГРЮЛ либо 15-й знак для ЕГРИП) - контрольное число: младший разряд остатка от деления предыдущего
> соответственно 12-значного числа на 11 (для ЕГРЮЛ) либо 14-значного числа на 13 (для ЕГРИП).»
>
> Check: the last digit of the remainder of the preceding 12-digit number divided by 11 (OGRN) or of the 14-digit
> number divided by 13 (OGRNIP).

Amendments 217н (29.10.2018, `0001201811200018`), 239н (19.10.2020, `0001202011190030`) and 191н (19.12.2022,
`0001202301260004`) change only п. 5 (read on the portal, title pages). The earlier ПП РФ № 438 of 19.06.2002 Прил. 1
(no longer in force) had the same OGRN rule.

Outcome: **E** for both. `Ogrn`: first digit 1 or 5; `Ogrnip`: first digit 3; check = (number mod 11 or mod 13) mod 10.
`registrationYearDigits()` stays two digits.

## RU INN of an organisation and KPP

Приказ ФНС России от 26.06.2025 № ЕД-7-14/559@ «Об утверждении Порядка и условий присвоения, применения, а также
изменения идентификационного номера налогоплательщика», official publication
<http://publication.pravo.gov.ru/document/0001202510090011> (09.10.2025; PDF scan read as page images; reached):

> п. 2 «ИНН имеет следующую структуру: 1) для организации – цифровой код, включая код причины постановки на учет
> (далее – КПП): N N Y Y X X X X X C / N N N N P P X X X»
>
> INN of an organisation: 10 characters `NNYYXXXXXC`, with the KPP `NNNNPPXXX`.

> п. 3 «1) NN (2 знака) - для российской организации и физического лица - код управления ФНС России по субъекту
> Российской Федерации …; YY (2 знака) - … индекс, определяемый Федеральной налоговой службой; NN YY (4 знака) - для
> иностранной организации - индекс, определяемый Федеральной налоговой службой; 2) XXXXX (XXXXXX): … порядковый номер
> записи о лице в Реестре налогоплательщиков, - 5 знаков - для организации …; 3) C (CC) - контрольное число (1 знак -
> для организации, 2 знака - для физического лица), рассчитанное по алгоритму, определенному Федеральной налоговой
> службой»
>
> Region code, FNS index, 5-digit serial, 1 check digit "computed by an algorithm defined by the FNS" (not published).

> «4) КПП состоит из следующей последовательности символов слева направо: а) NNNN (4 знака) - код налогового органа …;
> б) PP (2 знака) - причина постановки на учет (учета сведений). Символ P представляет собой цифру или заглавную букву
> латинского алфавита от A до Z. Числовое значение символов PP может принимать значение: для российской организации от
> 01 до 50 (01 - по месту ее нахождения); для иностранной организации от 50 до 99; в) XXX (3 знака) - порядковый номер
> постановки на учет (учета сведений) в налоговом органе по соответствующему основанию.»
>
> KPP: 4-character tax office code, 2-character reason (digit or Latin capital letter), 3-character serial.

Reading note: that `NNNN`, `PP` and `XXX` are digits in the INN-embedded KPP is this package's reading of "цифровой код"
(ЕД-7-14/559@ п. 2), not verbatim text; п. 3 allows a letter only in `P`, which is what `Kpp` accepts.

Outcome: **F** for both (same stance as vo-documents `RU\Inn`): `LegalEntityInn` 10 digits; `Kpp` `\d{4}[0-9A-Z]{2}\d{3}`.
The PP numeric ranges are not enforced (letters are allowed and the ranges describe meanings, not a closed set).

## US EIN

IRS, "How EINs are assigned and valid EIN prefixes",
<https://www.irs.gov/businesses/small-businesses-self-employed/how-eins-are-assigned-and-valid-ein-prefixes>
("Page Last Reviewed or Updated: 04-Nov-2026"; reached):

> "The first two digits of your EIN show the IRS campus that assigned it or if you applied online."

| IRS campus or other location | Valid EIN prefixes |
|---|---|
| Andover | 10, 12 |
| Atlanta | 60, 67 |
| Austin | 50, 53 |
| Brookhaven | 01, 02, 03, 04, 05, 06, 11, 13, 14, 16, 21, 22, 23, 25, 34, 51, 52, 54, 55, 56, 57, 58, 59, 65 |
| Cincinnati | 30, 32, 35, 36, 37, 38, 61 |
| Fresno | 15, 24 |
| Kansas City | 40, 44 |
| Memphis | 94, 95 |
| Ogden | 80, 90 |
| Philadelphia | 33, 39, 41, 42, 43, 46, 48, 62, 63, 64, 66, 68, 71, 72, 73, 74, 75, 76, 77, 85, 86, 87, 88, 91, 92, 93, 98, 99 |
| Internet | 20, 26, 27, 33, 39, 41, 42, 43, 45, 46, 47, 81, 82, 83, 84, 85, 86, 87, 88, 92, 93, 99 |
| Small Business Administration (SBA) | 31 |

No check digit is published. Outcome: **F**: 9 digits; `isAssignedPrefix()` report-only against this table as of
2026-11-04; a prefix is never refused. Display `12-3456789`.

## Format only

| Class | Why |
|---|---|
| `CN\UnifiedSocialCreditCode` | GB 32100-2015 full text unreachable (viewer needs a browser and a verification step) |
| `EU\VatNumber` (BG, CY, CZ, EL, ES, FR, HR, LV, MT, RO) | VIES gives formats only; BMF: publication of the rule not agreed |
| `FR\Siren`, `FR\Siret` | INSEE names a check digit, no algorithm; Luhn and the La Poste rule only in secondary sources |
| `GB\CompanyNumber` | Companies House publishes no check digit; the prefix list is from 2012 |
| `IN\Gstin` | the check-sum algorithm is in no official text found |
| `JP\QualifiedInvoiceIssuerNumber` | NTA validates only `T` + 13 digits; its own samples fail the 法人番号 check |
| `MX\LegalEntityRfc` | SAT publishes the pattern, not the homoclave algorithm |
| `PL\Regon` | the regulation names a check digit without the algorithm |
| `RU\LegalEntityInn` | check "по алгоритму, определенному ФНС", unpublished |
| `RU\Kpp` | no check character |
| `US\Ein` | no check digit; prefixes change over time |

Report only (R) since 0.2.0: `PL\Nip` and `GB\VatNumber` (`hasValidCheckDigit()`, from the BMF text). Two format-only
classes carry a report-only method: `US\Ein::isAssignedPrefix()` (the IRS prefix table) and
`EU\VatNumber::hasValidCheckDigit(): ?bool` (the Italian check and the BMF checks; null for the other prefixes);
neither refuses a value.

## Left out

- **LEI**: already vo-finance `Security\Lei`. **Company PAN (IN), RFC of a person (MX), INN of a person (RU), CPF
  (BR)**: already in vo-documents.
- **`CH` `ADM` numbers**: eCH-0097 §2.4.1 only; UIDV Art. 5 names `CHE`.
- **UID supplement** (`HR`/`RC`, `MWST`/`TVA`/`IVA`): voluntary and placed after the UID (UIDV Art. 8), not part of the
  value; a `CH\VatNumber` waits for a use case.
- **ARBN, ARSN** (AU): same formula as the ACN per ASIC; not asked for.
- **DUNS**: proprietary, no official check text.
- **GSTIN checksum, KR business number, ES CIF control, SG UEN, CA BN**: no official
  algorithm reached.
- **FR TVA key**: BOFiP gives the structure only and the BMF says France did not agree to publication; format only inside
  `EU\VatNumber`.
- **NL KvK, PL KRS**: no check digit; little beyond the length.
- **EORI**: customs, not invoicing or payouts; not researched.
- **Online lookups** (VIES, ABN Lookup, Receita, NTA API, ЕГРЮЛ): I/O, an adapter's job.
- **Registry data products** (NTA data, ABR bulk extract, Companies House bulk): not embedded.
