<?php

abstract class Employee implements WebinarSpeakerInterface
{
    private string $firstName;
    private string $lastName;
    private int $salary;

    public function __construct(string $firstName, string $lastName, int $salary)
    {
        if ($salary < 0) {
            throw new NegativeSalaryException('Зарплата не может быть меньше 0.');
        }

        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->salary = $salary;
    }

    public function getFullName(): string
    {
        return $this->lastName . ' ' . $this->firstName;
    }

    public function getSalary(): int
    {
        return $this->salary;
    }

    abstract public function getPosition(): string;
}
