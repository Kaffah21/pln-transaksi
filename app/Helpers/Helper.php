<?php

if (!function_exists('rupiahFormat')) {
    function rupiahFormat($angka)
    {
        return strrev(implode('.', str_split(strrev(intval($angka)), 3)));
    }
}

if (!function_exists('rupiahClean')) {
    function rupiahClean($value)
    {
        return str_replace('.', '', $value);
    }
}