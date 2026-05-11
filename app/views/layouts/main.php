<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($titre ?? 'MediTrace') ?></title>

  <!-- 🔥 Font Awesome (ICÔNES) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- 🔥 Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- TON CSS -->
  <link rel="stylesheet" href="public/css/app.css">

</head>

<body class="bg-gray-100">

  <!-- 🔔 FLASH MESSAGES -->
  <?php include __DIR__ . '/../partials/flash.php'; ?>

  <!-- 🧱 CONTENU DES PAGES -->
  <div class="min-h-screen">
    <?= $contenu ?? '' ?>
  </div>

  <!-- JS -->
  <script src="public/js/app.js"></script>

</body>

</html>