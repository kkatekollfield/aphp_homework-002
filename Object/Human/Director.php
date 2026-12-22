<?php

namespace Object\Human;

use Object\Human\Interfaces\LeadInterface;
use Object\Human\Interfaces\WebinarSpeakerInterface;

class Director extends Employee implements LeadInterface, WebinarSpeakerInterface
{
    private $department = '';

    public function __construct(string $name, string $surname, string $position, int $salary, string $department)
    {
        parent::__construct($name, $surname, $position, $salary);
        $this->department = $department;
    }

    /**
     * @return string
     */
    public function getInfo(): string
    {
        return $this->getName() . ' ' . $this->getSurname() . ', позиция: ' . $this->getPosition() .
        ', зарплата: ' . $this->getSalary() . ' попугаев, ' .
        $this->lead() . ', ' . $this->speakWebinar() . ', ' . $this->manageDepartment();
    }

    /**
     * @return string
     */
    public function lead(): string
    {
        return 'управляет компанией';
    }

    /**
     * @return string
     */
    public function speakWebinar(): string
    {
        return 'может проводить вебинары на темы стратегии и управления компанией';
    }

    /**
     * @return string
     */
    public function manageDepartment(): string
    {
        return "управляет отделом {$this->department}";
    }
}