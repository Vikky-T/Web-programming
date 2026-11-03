<?php
// Створюємо список перевірок логіна та пароля
$loginAttempts = [
    [
        'user' => true,
        'pass' => true
    ],
    [
        'user' => true,
        'pass' => false
    ],
    [
        'user' => false,
        'pass' => true
    ]

];

foreach ($loginAttempts as $index => $attempt) {
    $userNameCorrect = $attempt['user'];
    $passwordCorrect = $attempt['pass'];
    
    // Перетворюємо true/false на текст для виводу на екран
    $userStatus = $userNameCorrect ? 'true' : 'false';
    $passStatus = $passwordCorrect ? 'true' : 'false';
    
    // Виводимо маркер поточної перевірки
    $caseNumber = $index + 1;
    echo "Спроба #$caseNumber (Логін: $userStatus, Пароль: $passStatus) -> ";

    // Логіка перевірки
    if ($userNameCorrect && $passwordCorrect) {
        echo 'You are now logged in' . PHP_EOL;
    } else {
        echo 'Invalid credentials, please try again.' . PHP_EOL;
    }
}
?>