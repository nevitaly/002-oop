<?php

class Programmer extends Employee implements ApplicationCreatorInterface
{
    private string $language = 'PHP';
    private string $module = 'корзина';
    private string $topic = 'работа с классами';

    public function getPosition(): string
    {
        return 'программист';
    }

    public function createApplication(): string
    {
        return "пишет код на {$this->language}, разрабатывает модуль «{$this->module}»";
    }

    public function holdWebinar(): string
    {
        return "ведёт вебинар на тему «{$this->topic}»";
    }
}
