<?php

if (!function_exists('formatQuarterValue')) {
    function formatQuarterValue($value, $isFutureQuarter) {
        if (is_null($value) || $value === '') {
            return $isFutureQuarter ? '-' : 'NIL';
        }
        if ($value > 0) {
            return number_format($value, 2);
        }
        if ($value === 0) {
            return $isFutureQuarter ? '-' : 'NIL';
        }
        return 'NIL';
    }
}