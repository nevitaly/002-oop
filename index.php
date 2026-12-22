<?php

require_once __DIR__ . '/interfaces.php';
require_once __DIR__ . '/Employee.php';
require_once __DIR__ . '/Director.php';
require_once __DIR__ . '/Manager.php';
require_once __DIR__ . '/Programmer.php';
require_once __DIR__ . '/Tester.php';
require_once __DIR__ . '/exceptions.php';

$employees = [
    new Director('Иван', 'Орлов', 150000),
    new Manager('Анна', 'Петрова', 90000),
    new Programmer('Алексей', 'Смирнов', 120000),
    new Tester('Мария', 'Волкова', 80000),
];

$totalSalary = 0;
foreach ($employees as $employee) {
    $totalSalary += $employee->getSalary();
    echo $employee->getFullName(), ', должность: ', $employee->getPosition(),
        ', зарплата: ', $employee->getSalary(), ' руб.', PHP_EOL;

    if ($employee instanceof LeadInterface) {
        echo $employee->lead(), PHP_EOL;
    }

    if ($employee instanceof ApplicationCreatorInterface) {
        echo $employee->createApplication(), PHP_EOL;
    }

    echo $employee->holdWebinar(), PHP_EOL, PHP_EOL;
}

echo 'Общее количество сотрудников: ', count($employees), PHP_EOL;
echo 'Общая сумма зарплат: ', $totalSalary, ' руб.', PHP_EOL;

try {
    new Programmer('Павел', 'Котов', -100);
} catch (NegativeSalaryException $e) {
    echo 'Ошибка при добавлении сотрудника: ', $e->getMessage(), PHP_EOL;
}

echo PHP_EOL, 'Проверка типов:', PHP_EOL;
require __DIR__ . '/calculate.php';
