<?php

    require_once('autoload.php');

    $person = new Programmer("Иван", "Петров", 60);

    $serialized = serialize($person);
    echo $serialized . PHP_EOL;

    $modifiedSerialized = str_replace('s:10:"Programmer"', 's:6:"Tester"', $serialized);
    echo $modifiedSerialized . PHP_EOL;

    $unserialized = unserialize($modifiedSerialized);
    echo $unserialized . PHP_EOL;
    echo $unserialized->getPosition() . PHP_EOL;
    echo $unserialized->getResponsibilities() . PHP_EOL;

    $peopleList = new PeopleList();

    $peopleList->addPerson(new Director("Иван", "Петров", 60));
    $peopleList->addPerson(new Manager("Анна", "Сидорова", 30));
    $peopleList->addPerson(new Programmer("Дмитрий", "Иванов", 20));
    $peopleList->addPerson(new Employee("Елена", "Кузнецова", 15));
    $peopleList->addPerson(new Tester("Михаил", "Смирнов", 15));

    foreach ($peopleList as $person) {
        echo $person . PHP_EOL;
    }
