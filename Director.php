<?php
class Director extends Person implements LeadInterface {

    public function __construct(string $firstName, string $lastName, float $salary) {
        parent::__construct($firstName, $lastName, $salary);
        $this->position = "директор, ";
    }

    public function manageTeam(): string {
        return " принимает ключевые решения, ";
    }

    public function makeDecision(): string {
        return "управляет компанией: ";
    }

    public function getDepartment(): string {
        return "руководство отделом, стратегическое планирование, утверждение проектов.";
    }

    public function getResponsibilities(): string {
        return $this->makeDecision() . $this->manageTeam() . 
        "может принимать на себя следующие функции: " . $this->getDepartment();
    }
}