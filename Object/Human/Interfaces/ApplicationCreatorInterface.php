<?php

namespace Object\Human\Interfaces;

interface ApplicationCreatorInterface
{
    /**
     * @return string
     */
    public function createApplication(): string;
}