<?php

namespace Webkul\Customer\Rules;

/**
 * Peruvian tax / identity numbers for the address "vat_id" field.
 *
 *  - DNI: 8 digits.
 *  - CE (carné de extranjería): 9 to 12 letters/digits. Exactly 11 digits is always read as
 *    a RUC, so a mistyped RUC is never accepted as a CE.
 *  - RUC: 11 digits, prefix 10 (person with business), 15/16/17 (other persons / entities)
 *    or 20 (company), and a SUNAT check digit (modulo 11 with weights 5 4 3 2 7 6 5 4 3 2).
 *
 * The same rules live in public/ux/ubigeo-pe.js for the live hint under the field.
 */
class PeruTaxId
{
    public const RUC_PREFIXES = ['10', '15', '16', '17', '20'];

    /**
     * Digits only ("20-10013 4567 8" → "20100134567"), so spaces or dashes are not errors.
     */
    public static function clean(?string $value): string
    {
        return preg_replace('/[\s.\-]/', '', (string) $value);
    }

    /**
     * "dni", "ruc", "ce" or null when the value is none of them.
     */
    public static function type(?string $value): ?string
    {
        $value = strtoupper(self::clean($value));

        if (preg_match('/^\d{8}$/', $value)) {
            return 'dni';
        }

        if (self::validRuc($value)) {
            return 'ruc';
        }

        if (preg_match('/^[A-Z0-9]{9,12}$/', $value) && ! preg_match('/^\d{11}$/', $value)) {
            return 'ce';
        }

        return null;
    }

    public static function validRuc(string $value): bool
    {
        if (! preg_match('/^\d{11}$/', $value) || ! in_array(substr($value, 0, 2), self::RUC_PREFIXES, true)) {
            return false;
        }

        $weights = [5, 4, 3, 2, 7, 6, 5, 4, 3, 2];
        $sum = 0;

        foreach ($weights as $i => $weight) {
            $sum += (int) $value[$i] * $weight;
        }

        $check = 11 - ($sum % 11);
        $check = $check === 10 ? 0 : ($check === 11 ? 1 : $check);

        return $check === (int) $value[10];
    }
}
