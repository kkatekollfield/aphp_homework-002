<?php

namespace Object\Human;

use Object\Human\Interfaces\LeadInterface;
use Object\Human\Interfaces\WebinarSpeakerInterface;

class Director extends Employee implements LeadInterface, WebinarSpeakerInterface
{
    /**
     * @return string
     */
    public function getInfo(): string
    {
        return $this->getName() . ' ' . $this->getSurname() . ', позиция: ' . $this->getPosition() .
            ', зарплата: ' . $this->getSalary() . ' попугаев, ' .
            $this->lead() . ', ' . $this->speakWebinar();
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
}