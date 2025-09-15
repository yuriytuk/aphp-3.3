<?php
abstract class Person {
    protected string $firstName;
    protected string $lastName;
    protected float $salary;
    protected string $position;

    public function __construct(string $firstName, string $lastName, float $salary) {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->salary = $salary;
    }

    public function getFullName(): string {
        return $this->lastName . " " . $this->firstName;
    }

    public function getSalary(): float {
        return $this->salary;
    }

    public function getPosition(): string {
        return $this->position;
    }

    abstract public function getResponsibilities(): string;

    public function __get(string $name): mixed {
        if (property_exists($this, $name)) {
            return $this->$name;
        }
        return null;
    }

    public function __set(string $name, mixed $value): void {
        if (property_exists($this, $name)) {
            $this->$name = $value;
        }
    }

    public function __sleep(): array {
        return ['firstName', 'lastName', 'salary'];
    }

    public function __wakeup(): void {
        if (empty($this->position)) {
            $this->position = 'Unknown';
        }
    }

    public function __toString(): string {
        return $this->getFullName() . 
            ", позиция: " . $this->getPosition() . 
            ", зарплата: " . $this->getSalary() . " попугаев, " .
            $this->getResponsibilities();
    }
}
