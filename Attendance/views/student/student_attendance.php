<?php include __DIR__ . '/../partials/header.php'; ?>
<h1 class="text-2xl font-bold mb-4">Student · File Attendance</h1>

<form action="index.php?page=student_attendance" method="post" class="bg-white p-6 rounded-2xl shadow space-y-3 max-w-xl">
  <input class="border p-2 rounded w-full" name="student_id" placeholder="Student ID (from registration)" type="number" required>
  <input class="border p-2 rounded w-full" name="date" placeholder="YYYY-MM-DD" required>
  <input class="border p-2 rounded w-full" name="time_in" placeholder="HH:MM:SS (24h)" required>
  <input class="border p-2 rounded w-full" name="time_out" placeholder="HH:MM:SS (optional)">
  <div class="text-xs text-gray-500">Late if time-in is after 08:00:00</div>
  <button class="bg-blue-600 text-white px-4 py-2 rounded-xl">Submit</button>
</form>
<?php include __DIR__ . '/../partials/footer.php'; ?>
