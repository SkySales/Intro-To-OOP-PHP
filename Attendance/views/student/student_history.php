<?php include __DIR__ . '/../partials/header.php'; ?>
<h1 class="text-2xl font-bold mb-4">Student · Attendance History</h1>

<form action="index.php?page=student_history" method="get" class="mb-4">
  <input type="hidden" name="page" value="student_history">
  <input class="border p-2 rounded w-64" name="student_id" placeholder="Enter Student ID" type="number" required>
  <button class="bg-blue-600 text-white px-4 py-2 rounded-xl">View</button>
</form>

<table class="w-full bg-white rounded-2xl shadow overflow-hidden">
  <thead class="bg-gray-100">
    <tr>
      <th class="text-left p-3">Date</th>
      <th class="text-left p-3">Time In</th>
      <th class="text-left p-3">Time Out</th>
      <th class="text-left p-3">Late?</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach (($history ?? []) as $h): ?>
      <tr class="border-t">
        <td class="p-3"><?= htmlspecialchars($h['date']) ?></td>
        <td class="p-3"><?= htmlspecialchars($h['time_in']) ?></td>
        <td class="p-3"><?= htmlspecialchars($h['time_out'] ?? '-') ?></td>
        <td class="p-3">
          <?php if ($h['is_late']): ?>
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
