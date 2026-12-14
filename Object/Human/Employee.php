<?php

namespace Object\Human;

use Object\Human\Exceptions\EmptyNameException;
use Object\Human\Exceptions\EmptySurnameException;
use Object\Human\Exceptions\EmptyPositionException;
use Object\Human\Exceptions\NegativeSalaryException;

abstract class Employee
{
    protected $name;
    protected $surname;
    protected $position;
    protected $salary;
    private static $count = 0;
    private static $totalSalary = 0;

    /**
     * Employee constructor.
     * @param string $name
     * @param string $surname
     * @param string $position
     * @param int $salary
     */
    public function __construct(string $name, string $surname, string $position, int $salary)
    {
        if (trim($name) === '') {
            throw new EmptyNameException("Имя не может быть пустым");
        }

        if (trim($surname) === '') {
            throw new EmptySurnameException("Фамилия не может быть пустой");
        }

        if (trim($position) === '') {
            throw new EmptyPositionException("Позиция не может быть пустой");
        }

        if ($salary < 0) {
            throw new NegativeSalaryException("Зарплата не может быть меньше 0");
        }

        $this->name = $name;
        $this->surname = $surname;
        $this->position = $position;
        $this->salary = $salary;
        self::$count++;
        self::$totalSalary += $salary;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return string
     */
    public function getSurname(): string
    {
        return $this->surname;
    }

    /**
     * @return string
     */
    public function getPosition(): string
    {
        return $this->position;
    }

    /**
     * @return int
     */
    public function getSalary(): int
    {
        return $this->salary;
    }

    /**
     * @return int
     */
    public static function getCount(): int
    {
        return self::$count;
    }

    /**
     * @return int
     */
    public static function getTotalSalary(): int
    {
        return self::$totalSalary;
    }

    /**
     * @return string
     */
    abstract public function getInfo(): string;
}