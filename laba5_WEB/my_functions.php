<?php

function print_initial(string $character = 'V', string $spacer = ' '): void
{
    $pattern = [
        '100000001',
        '100000001',
        '010000010',
        '010000010',
        '001000100',
        '001000100',
        '000101000',
        '000101000',
        '000010000'
    ];

    foreach ($pattern as $row) {
        foreach (str_split($row) as $pixel) {
            echo $pixel === '1' ? $character : $spacer;
        }

        echo PHP_EOL;
    }

    echo PHP_EOL;
}