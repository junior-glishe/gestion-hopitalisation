<!-- app/views/partials/nav.php -->
<?php
require_once __DIR__ . '/../../helpers.php';
$role = $user['role'] ?? '';
$active = $_GET['p'] ?? '';

$menus = [
  'administrateur' => [
    ['administrateur/dashboard', 'Tableau de bord', 'fas fa-chart-line'],
    ['administrateur/enregistrer_patient', 'Patients', 'fas fa-user-plus'],
    ['administrateur/gerer_personnel', 'Personnel', 'fas fa-users'],
    ['administrateur/planifier_rendezvous', 'Rendez-vous', 'fas fa-calendar-alt'],
    ['administrateur/affecter_chambre', 'Chambres', 'fas fa-bed'],
    ['administrateur/generer_facture', 'Factures', 'fas fa-file-invoice'],
    ['administrateur/enregistrer_paiement', 'Paiements', 'fas fa-credit-card'],
    ['administrateur/gerer_acces', 'Gérer accès', 'fas fa-lock'],
    ['administrateur/statistiques', 'Historique', 'fas fa-chart-bar']
  ],
  'medecin' => [
    ['medecin/dashboard', 'Tableau de bord', 'fas fa-chart-line'],
    ['medecin/consulter_dossier', 'Dossiers patients', 'fas fa-folder-open'],
    ['medecin/poser_diagnostic', 'Diagnostics', 'fas fa-stethoscope'],
    ['medecin/prescrire_traitement', 'Ordonnances', 'fas fa-prescription-bottle'],
    ['medecin/demander_examens', 'Examens', 'fas fa-flask'],
    ['medecin/interpreter_ecg', 'ECG', 'fas fa-heartbeat'],
    ['medecin/planifier_hospitalisation', 'Hospitalisations', 'fas fa-hospital-user'],
    ['medecin/autoriser_sortie', 'Sorties', 'fas fa-sign-out-alt']
  ],
  'infirmier' => [
    ['infirmier/dashboard', 'Tableau de bord', 'fas fa-chart-line'],
    ['infirmier/accueillir_patient', 'Accueil patient', 'fas fa-door-open'],
    ['infirmier/constantes_vitales', 'Constantes', 'fas fa-heart'],
    ['infirmier/soins_surveillance', 'Soins', 'fas fa-syringe'],
    ['infirmier/signalement_urgence', 'Urgences', 'fas fa-ambulance']
  ],
  'patient' => [
    ['patient/dashboard', 'Tableau de bord', 'fas fa-chart-line'],
    ['patient/dossier_medical', 'Dossier médical', 'fas fa-file-medical'],
    ['patient/ordonnances', 'Ordonnances', 'fas fa-prescription'],
    ['patient/analyses', 'Analyses', 'fas fa-microscope'],
    ['patient/demander_consultation', 'Demande consultation', 'fas fa-calendar-plus'],
    ['patient/demander_sortie', 'Demande sortie', 'fas fa-door-closed'],
    ['patient/payer_facture', 'Factures', 'fas fa-receipt']
  ]
];
?>

<aside class="sidebar">
  <div class="sidebar-header">
    <h1><i class="fas fa-heartbeat"></i> MediTrace</h1>
    <p>Gestion hospitalière</p>
    <div class="mt-4 pt-3 border-t border-gray-200">
      <div class="flex items-center gap-2 text-sm">
        <i class="fas fa-user-circle text-gray-400"></i>
        <div>
          <div class="font-medium text-gray-900"><?= e($user['prenom'] ?? $user['nom'] ?? 'Utilisateur') ?></div>
          <div class="text-xs text-gray-500"><?= ucfirst($role) ?></div>
        </div>
      </div>
    </div>
  </div>

  <nav class="py-4">
    <?php foreach (($menus[$role] ?? []) as $menu): ?>
      <a href="index.php?p=<?= e($menu[0]) ?>" class="nav-item <?= $active === $menu[0] ? 'active' : '' ?>">
        <i class="<?= e($menu[2]) ?>"></i>
        <span><?= e($menu[1]) ?></span>
      </a>
    <?php endforeach; ?>

    <div class="border-t border-gray-200 my-4 mx-4"></div>

    <a href="index.php?p=connexion/logout" class="nav-item text-red-600">
      <i class="fas fa-sign-out-alt"></i>
      <span>Déconnexion</span>
    </a>
  </nav>
</aside>

<!-- Bouton pour mobile -->
<button class="fixed bottom-4 right-4 bg-blue-600 text-white p-3 rounded-full shadow-lg hidden z-50 md:hidden" id="menuBtn">
  <i class="fas fa-bars"></i>
</button>

<script>
  const menuBtn = document.getElementById('menuBtn');
  const sidebar = document.querySelector('.sidebar');

  if (menuBtn) {
    menuBtn.classList.remove('hidden');
    menuBtn.addEventListener('click', () => {
      sidebar.classList.toggle('open');
    });
  }

  // Fermer la sidebar en cliquant à l'extérieur sur mobile
  document.addEventListener('click', (e) => {
    if (window.innerWidth <= 768) {
      if (!sidebar.contains(e.target) && !menuBtn.contains(e.target)) {
        sidebar.classList.remove('open');
      }
    }
  });
</script>