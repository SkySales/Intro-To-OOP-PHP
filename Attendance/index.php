<?php
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/CourseRepository.php';
require_once __DIR__ . '/repositories/AttendanceRepository.php';

$page = $_GET['page'] ?? 'register_student';

$userRepo = new UserRepository();
$courseRepo = new CourseRepository();
$attendanceRepo = new AttendanceRepository();

if ($page === 'register_student' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $userRepo->createStudent($_POST['name'], $_POST['email'], $_POST['program'], (int)$_POST['year_level']);
    header('Location: index.php?page=register_student&success=1');
    exit;
}
if ($page === 'register_admin' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $userRepo->createAdmin($_POST['name'], $_POST['email']);
    header('Location: index.php?page=register_admin&success=1');
    exit;
}
if ($page === 'admin_courses') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!empty($_POST['id'])) {
            $courseRepo->update((int)$_POST['id'], $_POST['code'], $_POST['name']);
        } else {
            $courseRepo->create($_POST['code'], $_POST['name']);
        }
    }
    $courses = $courseRepo->all();
    include __DIR__ . '/views/admin/admin_courses.php';
    exit;
}
if ($page === 'student_attendance') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $attendanceRepo->fileAttendance((int)$_POST['student_id'], $_POST['date'], $_POST['time_in'], $_POST['time_out'] ?: null);
        header('Location: index.php?page=student_attendance&success=1');
        exit;
    }
    include __DIR__ . '/views/student/student_attendance.php';
    exit;
}
if ($page === 'student_history') {
    $history = [];
    if (!empty($_GET['student_id'])) {
        $history = $attendanceRepo->historyByStudent((int)$_GET['student_id']);
    }
    include __DIR__ . '/views/student/student_history.php';
    exit;
}
if ($page === 'admin_attendance_view') {
    $records = [];
    if (!empty($_GET['program']) && !empty($_GET['year_level'])) {
        $records = $attendanceRepo->byProgramYear($_GET['program'], (int)$_GET['year_level']);
    }
    include __DIR__ . '/views/admin/admin_attendance_view.php';
    exit;
}

include __DIR__ . '/views/register_student.php';
