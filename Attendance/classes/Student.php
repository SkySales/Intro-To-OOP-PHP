<?php
// classes/Student.php
require_once __DIR__ . '/User.php';

class Student extends User {
    private string $program;
    private int $year_level;

    public function __construct(int $id = 0, string $name = "", string $email = "", string $program = "", int $year_level = 1) {
        parent::__construct($id, $name, $email, 'student');
        $this->program = $program;
        $this->year_level = $year_level;
    }

    public function getProgram(): string { return $this->program; }
    public function getYearLevel(): int { return $this->year_level; }
}
