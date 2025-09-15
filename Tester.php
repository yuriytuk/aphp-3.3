<?php
class Tester extends Person implements ApplicationCreatorInterface {

    public function __construct(string $firstName, string $lastName, float $salary) {
        parent::__construct($firstName, $lastName, $salary);
        $this->position = "тестировщик, ";
    }

    public function writeCode(): string {
        return $this->getFullName() . " пишет тестовый код и автоматизированные тесты, ";
    }

    public function debugCode(): string {
        return " может заниматься тестированием приложения:";
    }

    public function writeReport(): string {
        return " пишет отчет о тестировании приложения.";
    }

    public function getResponsibilities(): string {
        return $this->debugCode() . $this->writeCode() . $this->writeReport();
    }
}