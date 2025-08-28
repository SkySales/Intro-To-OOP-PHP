<?php
require_once "Database.php";

class Student extends Database {
    protected string $table = "students";
    protected array $fillable = ["name", "email"];

    protected function initSchema(): void {
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS students (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE
        )");
    }
}
