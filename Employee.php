<?php
class Employee extends Person implements WebinarSpeakerInterface {

    public function __construct(string $firstName, string $lastName, float $salary) {
        parent::__construct($firstName, $lastName, $salary);
        $this->position = "сотрудник, ";
    }

    public function managerWebinar(): string {
        return " проводит вебинары, ";
    }

    public function instructionsManager(): string {
        return "выполняет поручения менеджера: ";
    }

    public function conductWebinar(string $topic): string {
        return ", может вести вебинары на тему: " . $topic;
    }

    public function getResponsibilities(): string {
        return $this->instructionsManager() . $this->managerWebinar() . $this->conductWebinar("управление проектом, технические консультации.");
    }
}