<?php
require_once "Course.php";

class Student {
    private string $name;
    /** @var Course[] */
    private array $courses = [];

    public function __construct(string $name) {
        $this->name = $name;
    }

    public function getName(): string { return $this->name; }

    public function addCourse(Course $course): void {
        foreach ($this->courses as $c) {
            if ($c->getCode() === $course->getCode()) return; // prevent duplicate
        }
        $this->courses[] = $course;
    }

    public function removeCourse(string $code): void {
        $this->courses = array_filter($this->courses, fn($c) => $c->getCode() !== $code);
    }

    /** @return Course[] */
    public function getCourses(): array { return $this->courses; }

    public function getTotalFee(): float {
        return array_reduce($this->courses, fn($sum, $c) => $sum + $c->getPrice(), 0);
    }
}
