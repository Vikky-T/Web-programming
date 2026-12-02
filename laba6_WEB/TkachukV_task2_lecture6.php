<?php

while (true) {
    echo "Enter a string: ";
    $input = trim(fgets(STDIN));

    if (is_numeric($input)) {
        echo "Correct! You entered a number: " . $input;
        break;
    }

    echo "This is not a number. Try again.\n";
}

?>