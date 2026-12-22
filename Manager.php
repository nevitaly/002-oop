<?php

class Manager extends Employee implements LeadInterface
{
    private string $team = 'командой проекта';
    private string $project = 'интернет-магазин';
    private string $topic = 'планирование задач';

    public function getPosition(): string
    {
        return 'менеджер';
    }

    public function lead(): string
    {
        return "управляет {$this->team}, ведёт проект «{$this->project}»";
    }

    public function holdWebinar(): string
    {
        return "ведёт вебинар на тему «{$this->topic}»";
    }
}
