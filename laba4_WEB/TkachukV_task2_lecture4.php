<?php
$weights =['8','10','12'];

foreach ($weights as $laundryWeightKg) {
    echo "Weight $laundryWeightKg kg: ";
    
    if ($laundryWeightKg < 9) {
        echo 'Fits in standard machine.' . PHP_EOL;
    } else {
        echo 'Needs medium to large machine.' . PHP_EOL;
    }
}
?>