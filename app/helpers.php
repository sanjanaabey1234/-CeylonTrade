<?php

use App\Support\Demo;

if (! function_exists('usd')) {
    /** Format a USD amount, e.g. 108 -> $108.00 (negative shown with a minus sign). */
    function usd(float|int|null $v, bool $sign = false): string
    {
        if ($v === null) {
            return '—';
        }
        $s = '$'.number_format(abs($v), 2);
        if ($v < 0) {
            return '−'.$s;
        }

        return ($sign && $v > 0 ? '+' : '').$s;
    }
}

if (! function_exists('lkr')) {
    function lkr(float|int|null $v): string
    {
        return $v === null ? '—' : 'LKR '.number_format($v);
    }
}

if (! function_exists('tone')) {
    /** Map a status label to a badge tone. */
    function tone(?string $status): string
    {
        return Demo::tone($status);
    }
}
