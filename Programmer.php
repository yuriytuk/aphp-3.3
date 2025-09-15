<?php
class Programmer extends Person implements ApplicationCreatorInterface, WebinarSpeakerInterface {

    public function __construct(string $firstName, string $lastName, float $salary) {
        parent::__construct($firstName, $lastName, $salary);
        $this->position = "программист";
    }

    public function writeCode(): string {
        return " пишет код,";
    }

    public function debugCode(): string {
        return "может заниматься разработкой приложения: ";
    }

    public function conductWebinar(string $topic): string {
        return ", может вести вебинары: " . $topic;
    }

    public function getResponsibilities(): string {
        return $this->debugCode() . $this->writeCode() . 
            ", может вести вебинары: " . $this->conductWebinar("на технические и психологические темы.");
    }
}