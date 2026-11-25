<?php

function which_is_larger(int|float $a, int|float $b): int|float|null
{
    if ($a > $b) {
        return $a;
    }

    if ($b > $a) {
        return $b;
    }

    return null;
}