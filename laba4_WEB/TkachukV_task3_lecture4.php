<?php
$vehicles = ['bus','bicycle','car','rocket'];

foreach ($vehicles as $vehicle) {
    echo $vehicle . ': '; // Додаємо назву транспорту для виводу
    
    switch ($vehicle) {
        case 'bus':
            echo 'Beep beep' . PHP_EOL;
            break;

        case 'train':
            echo 'Runs on tracks' . PHP_EOL;
            break;

        case 'car':
            echo 'Has at least three wheels' . PHP_EOL;
            break;

        case 'helicopter':
            echo 'Can fly' . PHP_EOL;
            break;

        case 'bicycle':
            echo 'You never forget once you\'ve learned' . PHP_EOL;
            break;
            
        // Для всього іншого спрацює цей блок:
        default:
            echo 'You\'ve chosen the road less traveled' . PHP_EOL;
            break;
    }
}
?>