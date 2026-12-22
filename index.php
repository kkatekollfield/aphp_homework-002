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
use Object\Human\Exceptions\IntException;
use Object\Human\Exceptions\FloatException;
use Object\Human\Exceptions\StringException;
use Object\Human\Exceptions\BoolException;
use Object\Human\Exceptions\ArrayException;
use Object\Human\Exceptions\NullException;

// ========== УСПЕШНОЕ СОЗДАНИЕ ==========
try {
    $director = new Director('Иван', 'Иванов', 'директор', 100, 'IT-отдел');
    $manager = new Manager('Петр', 'Петров', 'менеджер', 50, 'Проект X');
    $programmer = new Programmer('Сидор', 'Сидоров', 'программист', 20, 'PHP');
    $tester = new Tester('Анна', 'Аннова', 'тестировщик', 15, 'ручное');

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
    $bad = new Programmer('', 'Иванов', 'программист', 20, 'PHP');
} catch (EmptyNameException $e) {
    echo "Поймали: " . $e->getMessage() . "<br>";
}

// 2. Пустая фамилия
try {
    $bad = new Programmer('Иван', '', 'программист', 20, 'PHP');
} catch (EmptySurnameException $e) {
    echo "Поймали: " . $e->getMessage() . "<br>";
}

// 3. Пустая позиция
try {
    $bad = new Programmer('Иван', 'Иванов', '', 20, 'PHP');
} catch (EmptyPositionException $e) {
    echo "Поймали: " . $e->getMessage() . "<br>";
}

// 4. Отрицательная зарплата
try {
    $bad = new Programmer('Иван', 'Иванов', 'программист', -10, 'PHP');
} catch (NegativeSalaryException $e) {
    echo "Поймали: " . $e->getMessage() . "<br>";
}

function calculate($value): void
{
    if (is_int($value)) {
        throw new IntException("Это число (int)");
    } elseif (is_float($value)) {
        throw new FloatException("Это число (float)");
    } elseif (is_string($value)) {
        throw new StringException("Это строка (string)");
    } elseif (is_bool($value)) {
        throw new BoolException("Это булево значение (bool)");
    } elseif (is_array($value)) {
        throw new ArrayException("Это массив (array)");
    } elseif (is_null($value)) {
        throw new NullException("Это null");
    }
}

echo "<h2>Проверка исключений по типам</h2>";

$values = [42, 3.14, 'hello', true, [1, 2, 3], null];

foreach ($values as $value) {
    try {
        calculate($value);
    } catch (IntException $e) {
        echo "int: " . $e->getMessage() . "<br>";
    } catch (FloatException $e) {
        echo "float: " . $e->getMessage() . "<br>";
    } catch (StringException $e) {
        echo "string: " . $e->getMessage() . "<br>";
    } catch (BoolException $e) {
        echo "bool: " . $e->getMessage() . "<br>";
    } catch (ArrayException $e) {
        echo "array: " . $e->getMessage() . "<br>";
    } catch (NullException $e) {
        echo "null: " . $e->getMessage() . "<br>";
    }
}