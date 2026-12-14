<?php

require_once __DIR__ . '/autoload.php';

use Object\Human\Director;
use Object\Human\Manager;
use Object\Human\Programmer;
use Object\Human\Tester;
use Object\Human\Employee;
use Object\Human\Exceptions\EmptyNameException;
use Object\Human\Exceptions\EmptySurnameException;
use Object\Human\Exceptions\EmptyPositionException;
use Object\Human\Exceptions\NegativeSalaryException;

// ========== УСПЕШНОЕ СОЗДАНИЕ ==========
try {
    $director = new Director('Иван', 'Иванов', 'директор', 100);
    $manager = new Manager('Петр', 'Петров', 'менеджер', 50);
    $programmer = new Programmer('Сидор', 'Сидоров', 'программист', 20);
    $tester = new Tester('Анна', 'Аннова', 'тестировщик', 15);

    echo $director->getInfo() . "<br>";
    echo $manager->getInfo() . "<br>";
    echo $programmer->getInfo() . "<br>";
    echo $tester->getInfo() . "<br>";

    echo "Общее количество сотрудников: " . Employee::getCount() . "<br>";
    echo "Общая сумма зарплат: " . Employee::getTotalSalary() . " попугаев<br>";

} catch (EmptyNameException $e) {
    echo "Ошибка имени: " . $e->getMessage() . "<br>";
} catch (EmptySurnameException $e) {
    echo "Ошибка фамилии: " . $e->getMessage() . "<br>";
} catch (EmptyPositionException $e) {
    echo "Ошибка позиции: " . $e->getMessage() . "<br>";
} catch (NegativeSalaryException $e) {
    echo "Ошибка зарплаты: " . $e->getMessage() . "<br>";
}

// ========== ПРОВЕРКА ИСКЛЮЧЕНИЙ ==========
echo "<h2>Проверка исключений</h2>";

// 1. Пустое имя
try {
    $bad = new Programmer('', 'Иванов', 'программист', 20);
} catch (EmptyNameException $e) {
    echo "Поймали: " . $e->getMessage() . "<br>";
}

// 2. Пустая фамилия
try {
    $bad = new Programmer('Иван', '', 'программист', 20);
} catch (EmptySurnameException $e) {
    echo "Поймали: " . $e->getMessage() . "<br>";
}

// 3. Пустая позиция
try {
    $bad = new Programmer('Иван', 'Иванов', '', 20);
} catch (EmptyPositionException $e) {
    echo "Поймали: " . $e->getMessage() . "<br>";
}

// 4. Отрицательная зарплата
try {
    $bad = new Programmer('Иван', 'Иванов', 'программист', -10);
} catch (NegativeSalaryException $e) {
    echo "Поймали: " . $e->getMessage() . "<br>";
}