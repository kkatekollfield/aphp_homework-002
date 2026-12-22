<?php

namespace Object\Human;

use Object\Human\Interfaces\WebinarSpeakerInterface;
use Object\Human\Interfaces\ApplicationCreatorInterface;

class Programmer extends Employee implements WebinarSpeakerInterface, ApplicationCreatorInterface
{
    private $language = '';

    public function __construct(string $name, string $surname, string $position, int $salary, string $language)
    {
        parent::__construct($name, $surname, $position, $salary);
        $this->language = $language;
    }


    /**
     * @return string
     */
    public function getInfo(): string
    {
        return $this->getName() . ' ' . $this->getSurname() . ', позиция: ' . $this->getPosition() .
            ', зарплата: ' . $this->getSalary() . ' попугаев, ' . $this->speakWebinar() . ', ' .
            $this->createApplication() . ', ' .
            $this->writeCode();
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

    /**
     * @return string
     */
    public function writeCode(): string
    {
        return "пишет код на {$this->language}";
    }
}