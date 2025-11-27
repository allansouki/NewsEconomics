<?php

namespace App\Helpers;

class FormatHelper
{
    public static function money($value, $prefix = 'R$')
    {
        if (!is_numeric($value)) {
            return '---';
        }

        return $prefix . ' ' . number_format($value, 2, ',', '.');
    }
}
