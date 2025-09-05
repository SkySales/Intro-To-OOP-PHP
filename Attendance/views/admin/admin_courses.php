<?php include __DIR__ . '/../partials/header.php'; ?>
<h1 class="text-2xl font-bold mb-4">Admin · Add/Edit Course/Program</h1>

<form action="index.php?page=admin_courses" method="post" class="bg-white p-4 rounded-2xl shadow grid grid-cols-1 md:grid-cols-3 gap-3 mb-6">
  <input class="border p-2 rounded" name="code" placeholder="Course Code (e.g., BSCS)">
  <input class="border p-2 rounded" name="name" placeholder="Course/Program Name">
  <button class="bg-blue-600 text-white px-4 py-2 rounded-xl">Add Course</button>
</form>

<table class="w-full bg-white rounded-2xl shadow overflow-hidden">
  <thead class="bg-gray-100">
    <tr>
      <th class="text-left p-3">ID</th>
      <th class="text-left p-3">Code</th>
      <th class="text-left p-3">Name</th>
      <th class="text-left p-3">Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach (($courses ?? []) as $c): ?>
      <tr class="border-t">
        <td class="p-3"><?= htmlspecialchars($c['id']) ?></td>
        <td class="p-3">
          <form action="index.php?page=admin_courses" method="post" class="flex gap-2">
            <input type="hidden" name="id" value="<?= $c['id'] ?>">
            <input class="border p-1 rounded w-28" name="code" value="<?= htmlspecialchars($c['code']) ?>">
            <input class="border p-1 rounded flex-1" name="name" value="<?= htmlspecialchars($c['name']) ?>">
            <button class="bg-gray-800 text-white px-3 rounded-xl">Save</button>
          </form>
        </td>
        <td class="p-3"></td>
        <td class="p-3 text-sm text-gray-500">Inline edit & save</td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include __DIR__ . '/../partials/footer.php'; ?>
