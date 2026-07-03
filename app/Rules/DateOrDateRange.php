<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class DateOrDateRange implements ValidationRule
{
    /**
     * Validates that the value is either a single date (Y-m-d)
     * or a range of two separated by comma.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $parts = explode(',', (string) $value);

        if (count($parts) < 1 || count($parts) > 2) {
            $fail('O campo :attribute deve ser uma data ou um intervalo (inicio,fim).');

            return;
        }

        foreach ($parts as $part) {
            if (! $this->isValidDate($part)) {
                $fail('O campo :attribute deve conter datas no formato Y-m-d.');

                return;
            }
        }

        if (count($parts) === 2 && $parts[0] > $parts[1]) {
            $fail('O campo :attribute deve ter o valor inicial menor ou igual ao final.');
        }
    }

    private function isValidDate(string $value): bool
    {
        if (! preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $value, $m)) {
            return false;
        }

        return checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
    }
}
