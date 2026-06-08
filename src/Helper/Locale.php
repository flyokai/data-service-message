<?php

namespace Flyokai\DataServiceMessage\Helper;

class Locale
{
    const DEFAULT_PRECISION = 2;

    private const JAPAN_LOCALE_CODE = 'ja_JP';

    private const ARABIC_LOCALE_CODES = [
        'ar_DZ',
        'ar_EG',
        'ar_KW',
        'ar_MA',
        'ar_SA',
    ];

    public function getNumber($value)
    {
        if ($value === null) {
            return null;
        }

        if (!is_string($value)) {
            return (float)$value;
        }

        /** Normalize for Arabic locale */
        if (in_array($this->locale(), self::ARABIC_LOCALE_CODES)) {
            $value = $this->normalizeArabicLocale($value);
        }

        //trim spaces and apostrophes
        $value = preg_replace('/[^0-9^\^.,-]/m', '', $value);

        $separatorComa = strpos($value, ',');
        $separatorDot = strpos($value, '.');

        if ($separatorComa !== false && $separatorDot !== false) {
            if ($separatorComa > $separatorDot) {
                $value = str_replace(['.', ','], ['', '.'], $value);
            } else {
                $value = str_replace(',', '', $value);
            }
        } elseif ($separatorComa !== false) {
            $locale = $this->locale();
            /**
             * It's hard code for Japan locale.
             * Comma separator uses as group separator: 4,000 saves as 4,000.00
             */
            $value = str_replace(
                ',',
                $locale === self::JAPAN_LOCALE_CODE ? '' : '.',
                $value
            );
        }

        return (float)$value;
    }

    public function round($price): float
    {
        return round(
            floatval((string)$price),
            2
        );
    }

    public function roundPrice($price, $precision = self::DEFAULT_PRECISION): float
    {
        return round(
            floatval((string)$price),
            $precision
        );
    }

    private ?string $locale = null;

    public function withLocale(string $locale): self
    {
        $clone = clone $this;
        $clone->locale = $locale;
        return $clone;
    }

    public function locale(): string
    {
        return $this->locale ?? throw new \RuntimeException('Locale is not set');
    }

    private function normalizeArabicLocale($value): string
    {
        $arabicGroupSymbol = '٬';
        $arabicDecimalSymbol = '٫';
        $value = str_replace([$arabicGroupSymbol, $arabicDecimalSymbol], [',', '.'], $value);
        return $value;
    }

}
