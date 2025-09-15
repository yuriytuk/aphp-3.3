<?php
    interface LeadInterface {
        public function manageTeam(): string;
        public function makeDecision(): string;
    }

    interface ApplicationCreatorInterface {
        public function writeCode(): string;
        public function debugCode(): string;
    }

    interface WebinarSpeakerInterface {
        public function conductWebinar(string $topic): string;
    }