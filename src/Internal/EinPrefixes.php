<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Internal;

/**
 * The EIN prefixes the IRS lists as valid, every campus and the internet together, as of the page "How EINs are
 * assigned and valid EIN prefixes" reviewed 04-Nov-2026 and read 2026-11-27 10:35Z. The table changes over time, so it
 * is only ever reported against, never enforced.
 *
 * @see https://www.irs.gov/businesses/small-businesses-self-employed/how-eins-are-assigned-and-valid-ein-prefixes
 *
 * @internal
 */
final class EinPrefixes
{
    private const array ASSIGNED = [
        '01', '02', '03', '04', '05', '06', '10', '11', '12', '13', '14', '15', '16',
        '20', '21', '22', '23', '24', '25', '26', '27',
        '30', '31', '32', '33', '34', '35', '36', '37', '38', '39',
        '40', '41', '42', '43', '44', '45', '46', '47', '48',
        '50', '51', '52', '53', '54', '55', '56', '57', '58', '59',
        '60', '61', '62', '63', '64', '65', '66', '67', '68',
        '71', '72', '73', '74', '75', '76', '77',
        '80', '81', '82', '83', '84', '85', '86', '87', '88',
        '90', '91', '92', '93', '94', '95', '98', '99',
    ];

    private function __construct()
    {
    }

    public static function isAssigned(string $prefix): bool
    {
        return \in_array($prefix, self::ASSIGNED, true);
    }
}
