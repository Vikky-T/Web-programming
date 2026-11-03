<?php
$names = ['Victoria', 'Amy','Sam'];

foreach ($names as $name) {
    if (strlen($name) < 4) {
        // Виведе повідомлення "That is a short name"
        echo $name . ': That is a short name' . PHP_EOL; 
    }
}
?>