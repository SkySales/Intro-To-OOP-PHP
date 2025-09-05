<?php
// classes/Attendance.php
class Attendance {
    private int $id;
    private int $student_id;
    private string $date;
    private string $time_in;
    private ?string $time_out;
    private bool $is_late;

    public function __construct(int $id = 0, int $student_id = 0, string $date = "", string $time_in = "", ?string $time_out = null, bool $is_late = false) {
        $this->id = $id;
        $this->student_id = $student_id;
        $this->date = $date;
        $this->time_in = $time_in;
        $this->time_out = $time_out;
        $this->is_late = $is_late;
    }

    public function isLate(): bool { return $this->is_late; }
}
