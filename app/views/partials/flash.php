<?php if (!empty($flash)): ?>
  <div class="fixed top-5 right-5 z-50 space-y-3">
    <?php foreach ($flash as $f): ?>
      <div class="px-4 py-3 rounded shadow text-white animate-fade-in
        <?= $f['type'] === 'error' ? 'bg-red-500' : 'bg-green-500' ?>">

        <?= htmlspecialchars($f['message']) ?>

        <button onclick="this.parentElement.remove()" class="ml-3 font-bold">
          ✕
        </button>
      </div>
    <?php endforeach; ?>
  </div>

  <script>
    setTimeout(() => {
      document.querySelectorAll('.animate-fade-in').forEach(el => el.remove());
    }, 3000);
  </script>
<?php endif; ?>