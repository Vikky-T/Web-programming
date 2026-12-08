<?php

$colors = array("Red", "Blue", "Green", "Yellow", "Purple");

$lastColor = array_pop($colors);

echo "Removed color: " . $lastColor . PHP_EOL;

echo "Array after removal:" . PHP_EOL;

var_dump($colors);

?>
