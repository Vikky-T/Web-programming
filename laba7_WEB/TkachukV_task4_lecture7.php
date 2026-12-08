<?php

$ages = array(23, 31, 55);

$count = count($ages);

$average = array_sum($ages) / $count;

echo "Number of items: " . $count . PHP_EOL;

echo "Average age: " . round($average, 2);

?>