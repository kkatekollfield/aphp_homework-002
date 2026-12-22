<?php

namespace Object\Human;

use Object\Human\Interfaces\ApplicationCreatorInterface;

class Tester extends Employee implements ApplicationCreatorInterface
{
    private $testType = '';

    public function __construct(string $name, string $surname, string $position, int $salary, string $testType)
    {
        parent::__construct($name, $surname, $position, $salary);
        $this->testType = $testType;
    }

    /**
     * @return string
     */
    public function getInfo(): string
    {
        return $this->getName() . ' ' . $this->getSurname() . ', позиция: ' . $this->getPosition() .
            ', зарплата: ' . $this->getSalary() . ' попугаев, ' .
            $this->createApplication() . ', ' .
            $this->runTests();
    }

    /**
     * @return string
     */
    public function createApplication(): string
    {
        return 'участвует в разработке приложения (тестирование)';
    }

    /**
     * @return string
     */
    public function runTests(): string
    {
        return "проводит {$this->testType} тестирование";
    }
}