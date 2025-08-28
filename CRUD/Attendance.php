<?php
require_once "Database.php";

class Attendance extends Database {
    protected string $table = "attendance";
    protected array $fillable = ["student_id", "date", "status"];

    protected function initSchema(): void {
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS attendance (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            student_id INTEGER NOT NULL,
            date TEXT NOT NULL,
            status TEXT NOT NULL,
            FOREIGN KEY(student_id) REFERENCES students(id)
        )");
    }

    public function allWithStudents(): array {
        $sql = "SELECT a.*, s.name as student_name
                FROM attendance a
                JOIN students s ON a.student_id = s.id";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
