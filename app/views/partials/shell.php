<!-- app/views/partials/shell.php -->
<?php ob_start(); ?>
<div>
  <?php require __DIR__ . '/nav.php'; ?>

  <div class="main-content">
    <div class="page-header">
      <h1><?= e($pageTitle ?? 'MediTrace') ?></h1>
      <p><?= e($pageSubtitle ?? 'Gestion hospitalière') ?></p>
    </div>

    <!-- AJOUTE CETTE LIGNE POUR LES MESSAGES FLASH -->
    <?php include __DIR__ . '/flash.php'; ?>

    <?= $pageContent ?? '' ?>
  </div>
</div>

<?php $contenu = ob_get_clean(); ?>
<?php require __DIR__ . '/../layouts/main.php'; ?>