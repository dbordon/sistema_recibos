<?php

namespace App\Services;

class MoneyToWordsPy
{
    public function guarani(int $number): string
    {
        if ($number === 0) {
            return 'CERO GUARANÍES';
        }

        $words = trim($this->toWords($number));
        // Normalización final
        $words = preg_replace('/\s+/', ' ', $words);

        return mb_strtoupper($words . ' GUARANÍES', 'UTF-8');
    }

    private function toWords(int $n): string
    {
        $n = (int)$n;

        if ($n < 0) return 'MENOS ' . $this->toWords(abs($n));

        $units = [
            0 => '',
            1 => 'uno', 2 => 'dos', 3 => 'tres', 4 => 'cuatro', 5 => 'cinco',
            6 => 'seis', 7 => 'siete', 8 => 'ocho', 9 => 'nueve',
            10 => 'diez', 11 => 'once', 12 => 'doce', 13 => 'trece', 14 => 'catorce', 15 => 'quince',
            16 => 'dieciséis', 17 => 'diecisiete', 18 => 'dieciocho', 19 => 'diecinueve',
            20 => 'veinte', 21 => 'veintiuno', 22 => 'veintidós', 23 => 'veintitrés', 24 => 'veinticuatro',
            25 => 'veinticinco', 26 => 'veintiséis', 27 => 'veintisiete', 28 => 'veintiocho', 29 => 'veintinueve'
        ];

        $tens = [
            30 => 'treinta', 40 => 'cuarenta', 50 => 'cincuenta', 60 => 'sesenta',
            70 => 'setenta', 80 => 'ochenta', 90 => 'noventa'
        ];

        $hundreds = [
            100 => 'cien',
            200 => 'doscientos', 300 => 'trescientos', 400 => 'cuatrocientos', 500 => 'quinientos',
            600 => 'seiscientos', 700 => 'setecientos', 800 => 'ochocientos', 900 => 'novecientos'
        ];

        // 0..29
        if ($n <= 29) {
            return $units[$n];
        }

        // 30..99
        if ($n < 100) {
            $ten = (int)(floor($n / 10) * 10);
            $unit = $n % 10;
            return $tens[$ten] . ($unit ? ' y ' . $units[$unit] : '');
        }

        // 100..999
        if ($n < 1000) {
            if ($n === 100) return 'cien';
            $hund = (int)(floor($n / 100) * 100);
            $rest = $n % 100;

            if ($hund === 100) {
                return 'ciento' . ($rest ? ' ' . $this->toWords($rest) : '');
            }

            return $hundreds[$hund] . ($rest ? ' ' . $this->toWords($rest) : '');
        }

        // 1,000..999,999
        if ($n < 1000000) {
            $th = (int)floor($n / 1000);
            $rest = $n % 1000;

            $prefix = ($th === 1) ? 'mil' : $this->toWords($th) . ' mil';
            return $prefix . ($rest ? ' ' . $this->toWords($rest) : '');
        }

        // 1,000,000..999,999,999
        if ($n < 1000000000) {
            $mill = (int)floor($n / 1000000);
            $rest = $n % 1000000;

            $prefix = ($mill === 1) ? 'un millón' : $this->toWords($mill) . ' millones';
            return $prefix . ($rest ? ' ' . $this->toWords($rest) : '');
        }

        // 1,000,000,000..999,999,999,999
        if ($n < 1000000000000) {
            $b = (int)floor($n / 1000000000);
            $rest = $n % 1000000000;

            $prefix = ($b === 1) ? 'mil millones' : $this->toWords($b) . ' mil millones';
            return $prefix . ($rest ? ' ' . $this->toWords($rest) : '');
        }

        // >= 1 billón (escala larga española)
        $bill = (int)floor($n / 1000000000000);
        $rest = $n % 1000000000000;

        $prefix = ($bill === 1) ? 'un billón' : $this->toWords($bill) . ' billones';
        return $prefix . ($rest ? ' ' . $this->toWords($rest) : '');
    }
}
