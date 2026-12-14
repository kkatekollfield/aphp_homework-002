<?php

namespace Object\Human;

use Object\Human\Interfaces\WebinarSpeakerInterface;
use Object\Human\Interfaces\ApplicationCreatorInterface;

class Programmer extends Employee implements WebinarSpeakerInterface, ApplicationCreatorInterface
{
    /**
     * @return string
     */
    public function getInfo(): string
    {
        return $this->getName() . ' ' . $this->getSurname() . ', позиция: ' . $this->getPosition() .
            ', зарплата: ' . $this->getSalary() . ' попугаев, ' . $this->speakWebinar() . ', ' .
            $this->createApplication();
    }

    /**
     * @return string
     */
    public function speakWebinar(): string
    {
        return 'проводит вебинары на технические темы';
    }

    /**
     * @return string
     */
    public function createApplication(): string
    {
        return 'разрабатывает приложение';
    }
}