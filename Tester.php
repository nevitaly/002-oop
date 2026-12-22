<?php

class Tester extends Employee implements ApplicationCreatorInterface
{
    private string $feature = 'оформление заказа';
    private string $tool = 'Postman';
    private string $topic = 'поиск ошибок';

    public function getPosition(): string
    {
        return 'тестировщик';
    }

    public function createApplication(): string
    {
        return "проверяет {$this->feature}, тестирует API в {$this->tool}";
    }

    public function holdWebinar(): string
    {
        return "ведёт вебинар на тему «{$this->topic}»";
    }
}
