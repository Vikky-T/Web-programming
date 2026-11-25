<?php

require __DIR__ . '/functions.php';

echo "4 and 5.5: ";
var_export(which_is_larger(4, 5.5));
echo PHP_EOL;

echo "21 and 19: ";
var_export(which_is_larger(21, 19));
echo PHP_EOL;

echo "3 and 3.0: ";
var_export(which_is_larger(3, 3.0));
echo PHP_EOL;