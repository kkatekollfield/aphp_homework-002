<?php

namespace Object\Human;

use Object\Human\Interfaces\LeadInterface;
use Object\Human\Interfaces\WebinarSpeakerInterface;

class Manager extends Employee implements LeadInterface, WebinarSpeakerInterface
{
    private $project = '';

    public function __construct(string $name, string $surname, string $position, int $salary, string $project)
    {
        parent::__construct($name, $surname, $position, $salary);
        $this->project = $project;
    }

    /**
     * @return string
     */
    public function getInfo(): string
    {
        return $this->getName() . ' ' . $this->getSurname() . ', позиция: ' . $this->getPosition() .
            ', зарплата: ' . $this->getSalary() . ' попугаев, ' .
            $this->lead() . ', ' . $this->speakWebinar() . ', ' . $this->manageProject();
    }

    /**
     * @return string
     */
    public function lead(): string
    {
        return 'управляет отделом';
    }

    /**
     * @return string
     */
    public function speakWebinar(): string
    {
        return 'может проводить вебинары на темы управления проектами';
    }
    
    /**
     * @return string
     */
    public function manageProject(): string
    {
        return "управляет проектом {$this->project}";
    }
}