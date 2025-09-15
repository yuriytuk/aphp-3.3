<?php
class Manager extends Person implements LeadInterface, WebinarSpeakerInterface {

    public function __construct(string $firstName, string $lastName, float $salary) {
        parent::__construct($firstName, $lastName, $salary);
        $this->position = "менеджер, ";
    }

    public function manageTeam(): string {
        return " управляет командой, принимае решения на уровне отдела, ";
    }

    public function makeDecision(): string {
        return "руководит отделом в компании: ";
    }

    public function conductWebinar(string $topic): string {
        return ", может вести вебинары на тему: " . $topic;
    }

    public function getResponsibilities(): string {
        return $this->makeDecision() . $this->manageTeam() . $this->conductWebinar("управление проектом.");
    }
}