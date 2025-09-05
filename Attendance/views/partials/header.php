<?php
// views/partials/header.php
?><!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Attendance System</title>
</head>
<body class="bg-gray-50 text-gray-900">
  <nav class="bg-white border-b shadow-sm">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
      <a href="index.php" class="font-semibold">Attendance System</a>
      <div class="space-x-4 text-sm">
        <a href="index.php?page=register_student" class="hover:underline">Register Student</a>
        <a href="index.php?page=register_admin" class="hover:underline">Register Admin</a>
        <a href="index.php?page=admin_courses" class="hover:underline">Admin: Courses</a>
        <a href="index.php?page=student_attendance" class="hover:underline">Student: File Attendance</a>
        <a href="index.php?page=student_history" class="hover:underline">Student: History</a>
        <a href="index.php?page=admin_attendance_view" class="hover:underline">Admin: Attendance View</a>
      </div>
    </div>
  </nav>
  <main class="max-w-6xl mx-auto p-4">
