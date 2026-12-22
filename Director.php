<?php

class Director extends Employee implements LeadInterface
{
    private string $department = 'отделом разработки';
    private string $goal = 'запуск продукта';
    private string $topic = 'стратегия компании';

    public function getPosition(): string
    {
        return 'директор';
    }

    public function lead(): string
    {
        return "руководит {$this->department}, определяет цель «{$this->goal}»";
    }

    public function holdWebinar(): string
    {
        return "ведёт вебинар на тему «{$this->topic}»";
    }
}
