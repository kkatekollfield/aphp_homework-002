<?php

namespace Object\Human;

use Object\Human\Interfaces\ApplicationCreatorInterface;

class Tester extends Employee implements ApplicationCreatorInterface
{
    /**
     * @return string
     */
    public function getInfo(): string
    {
        return $this->getName() . ' ' . $this->getSurname() . ', позиция: ' . $this->getPosition() .
            ', зарплата: ' . $this->getSalary() . ' попугаев, ' .
            $this->createApplication();
    }

    /**
     * @return string
     */
    public function createApplication(): string
    {
        return 'тестирует приложение';
    }
}