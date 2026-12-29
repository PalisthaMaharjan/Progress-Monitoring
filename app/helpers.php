<?php

if (! function_exists('format_npr')) {
    /**
     * Format a number using the Nepali/Indian grouping system.
     *
     * Examples: 2535454 => 25,35,454 ; 41545451 => 4,15,45,451
     */
    function format_npr(mixed $amount, int $decimals = 0): string
    {
        if ($amount === null || $amount === '') {
            return '';
        }

        $normalized = is_string($amount) ? str_replace(',', '', $amount) : $amount;

        if (! is_numeric($normalized)) {
            return (string) $amount;
        }

        $number = (float) $normalized;
        $negative = $number < 0;
        $number = abs($number);

        $formatted = number_format($number, $decimals, '.', '');
        [$integerPart, $decimalPart] = array_pad(explode('.', $formatted, 2), 2, null);

        $lastThree = substr($integerPart, -3);
        $remaining = substr($integerPart, 0, -3);

        if ($remaining !== '' && $remaining !== false) {
            $remaining = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $remaining);
            $integerPart = $remaining . ',' . $lastThree;
        } else {
            $integerPart = $lastThree;
        }

        $result = $decimalPart !== null ? $integerPart . '.' . $decimalPart : $integerPart;

        return $negative ? '-' . $result : $result;
    }
}

if (! function_exists('normalize_npr')) {
    /**
     * Strip grouping commas so a formatted NPR amount can be stored as a number.
     */
    function normalize_npr(mixed $amount): mixed
    {
        if ($amount === null || $amount === '') {
            return $amount;
        }

        if (is_string($amount)) {
            $amount = str_replace(',', '', $amount);
        }

        return $amount === '' ? null : $amount;
    }
}
