<?php include __DIR__ . '/partials/header.php'; ?>
<h1 class="text-2xl font-bold mb-4">Register as Admin</h1>
<form action="index.php?page=register_admin" method="post" class="space-y-3 bg-white p-6 rounded-2xl shadow max-w-lg">
  <input class="border p-2 rounded w-full" name="name" placeholder="Full Name" required>
  <input class="border p-2 rounded w-full" name="email" placeholder="Email" type="email" required>
  <button class="bg-blue-600 text-white px-4 py-2 rounded-xl">Register</button>
</form>
<?php include __DIR__ . '/partials/footer.php'; ?>
