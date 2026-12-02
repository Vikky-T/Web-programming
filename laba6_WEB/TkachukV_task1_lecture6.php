<?php

do {
    echo "Enter a word: ";
    $word = trim(fgets(STDIN));

} while ($word === "" || $word !== ucfirst($word));

echo "Correct! The word begins with a capital letter: " . $word;

?>