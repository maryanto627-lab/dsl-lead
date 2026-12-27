<?php

namespace App\Support;

final class Format
{
    public static function rupiah(int|float|string|null $value): string
    {
        return 'Rp '.number_format((float) $value, 0, ',', '.');
    }

    public static function number(int|float|string|null $value): string
    {
        return number_format((float) $value, 0, ',', '.');
    }
}
