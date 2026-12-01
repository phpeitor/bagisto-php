<?php

namespace Webkul\Customer\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class VatIdRule implements ValidationRule
{
    /**
     * The country code from the input form.
     *
     * @var string
     */
    private $country;

    /**
     * Run the validation rule.
     *
     * The rules are borrowed from:
     *
     * @see https://raw.githubusercontent.com/danielebarbaro/laravel-vat-eu-validator/master/src/VatValidator.php
     *
     * @param  Closure(string): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Peru has no EU VAT: the field takes a RUC or a DNI (VatValidator rejected both).
        if ($this->country === 'PE') {
            if (! empty($value) && ! PeruTaxId::type((string) $value)) {
                $fail('customer::app.validations.vat-id.invalid-pe')->translate();
            }

            return;
        }

        // No known format for this country (Mexico's RFC, Chile's RUT...): accept it as typed
        // instead of rejecting every value. A value starting with an EU prefix is still checked.
        $prefix = strtoupper(substr(preg_replace('/[\s.\-]/', '', (string) $value), 0, 2));

        if (! VatValidator::supports($this->country) && ! VatValidator::supports($prefix)) {
            return;
        }

        $validator = new VatValidator;

        if (! empty($value) && ! $validator->validate($value, $this->country)) {
            $fail('customer::app.validations.vat-id.invalid-format')->translate();
        }
    }

    /**
     * Set the country code.
     *
     * @param  string  $country
     */
    public function setCountry($country): self
    {
        $this->country = $country;

        return $this;
    }
}
