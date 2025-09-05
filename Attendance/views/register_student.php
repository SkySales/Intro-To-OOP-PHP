<?php include __DIR__ . '/partials/header.php'; ?>
<h1 class="text-2xl font-bold mb-4">Register as Student</h1>
<form action="index.php?page=register_student" method="post" class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-white p-6 rounded-2xl shadow">
  <input class="border p-2 rounded" name="name" placeholder="Full Name" required>
  <input class="border p-2 rounded" name="email" placeholder="Email" type="email" required>
  <input class="border p-2 rounded" name="program" placeholder="Program (e.g., BSCS)" required>
  <input class="border p-2 rounded" name="year_level" placeholder="Year Level (1-4)" type="number" min="1" max="5" required>
  <button class="col-span-full bg-blue-600 text-white px-4 py-2 rounded-xl">Register</button>
</form>
<?php include __DIR__ . '/partials/footer.php'; ?>
