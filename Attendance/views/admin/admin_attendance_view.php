<?php include __DIR__ . '/../partials/header.php'; ?>
<h1 class="text-2xl font-bold mb-4">Admin · Attendance by Program & Year Level</h1>

<form action="index.php?page=admin_attendance_view" method="get" class="bg-white p-4 rounded-2xl shadow grid grid-cols-1 md:grid-cols-4 gap-3 mb-6">
  <input type="hidden" name="page" value="admin_attendance_view">
  <input class="border p-2 rounded" name="program" placeholder="Program (e.g., BSCS)">
  <input class="border p-2 rounded" name="year_level" placeholder="Year (1-5)" type="number" min="1" max="5">
  <button class="bg-blue-600 text-white px-4 py-2 rounded-xl">Filter</button>
</form>

<table class="w-full bg-white rounded-2xl shadow overflow-hidden">
  <thead class="bg-gray-100">
    <tr>
      <th class="text-left p-3">Student</th>
      <th class="text-left p-3">Program</th>
      <th class="text-left p-3">Year</th>
      <th class="text-left p-3">Date</th>
      <th class="text-left p-3">Time In</th>
      <th class="text-left p-3">Late?</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach (($records ?? []) as $r): ?>
      <tr class="border-t">
        <td class="p-3"><?= htmlspecialchars($r['name']) ?></td>
        <td class="p-3"><?= htmlspecialchars($r['program']) ?></td>
        <td class="p-3"><?= htmlspecialchars($r['year_level']) ?></td>
        <td class="p-3"><?= htmlspecialchars($r['date']) ?></td>
        <td class="p-3"><?= htmlspecialchars($r['time_in']) ?></td>
        <td class="p-3">
          <?php if ($r['is_late']): ?>
            <span class="inline-block px-2 py-1 bg-red-100 text-red-700 rounded">Late</span>
          <?php else: ?>
            <span class="inline-block px-2 py-1 bg-green-100 text-green-700 rounded">On time</span>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include __DIR__ . '/../partials/footer.php'; ?>
