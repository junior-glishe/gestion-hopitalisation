<!-- app/views/administrateur/statistiques.php -->
<?php include __DIR__ . '/../partials/flash.php'; ?>
<?php
$titre = "Statistiques - MediTrace";
$current_page = $_GET['p'] ?? 'administrateur/dashboard';
ob_start();
?>

<style>
    .sidebar-item {
        transition: all 0.3s ease;
        position: relative;
    }

    .sidebar-item:hover {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        border-left: 3px solid #0d6b4e;
        padding-left: 1rem;
    }

    .sidebar-item.active {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        border-left: 3px solid #0d6b4e;
        color: #0d6b4e;
        font-weight: 600;
    }

    .stat-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.15);
    }
</style>

<div class="flex">
    <aside class="w-72 bg-white shadow-2xl min-h-screen sticky top-0 z-10">
        <div class="p-6 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-green-700 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-hospital-user text-white text-lg"></i>
                </div>
                <div>
                    <span class="text-xl font-bold text-gray-800">Medi<span class="text-green-700">Trace</span></span>
                    <p class="text-xs text-gray-400">Gestion Hospitalière</p>
                </div>
            </div>
            <div class="mt-6 p-3 bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl">
                <p class="text-xs text-gray-400">Connecté en tant que</p>
                <p class="text-sm font-semibold text-gray-800"><?= htmlspecialchars($_SESSION['user']['nom'] ?? 'Administrateur') ?></p>
                <span class="inline-block mt-1 px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                    <i class="fas fa-shield-alt text-xs mr-1"></i>Administrateur
                </span>
            </div>
        </div>

        <nav class="p-4">
            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Menu principal
            </p>

            <a href="index.php?p=administrateur/dashboard" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'administrateur/dashboard' ? 'active' : '' ?>">
                <i class="fas fa-chart-line w-5"></i>
                <span>Tableau de bord</span>
            </a>

            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 mt-5 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Gestion des patients
            </p>

            <a href="index.php?p=administrateur/enregistrer_patient" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'administrateur/enregistrer_patient' ? 'active' : '' ?>">
                <i class="fas fa-user-plus w-5"></i>
                <span>Enregistrer patient</span>
            </a>

            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 mt-5 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Gestion des chambres
            </p>

            <a href="index.php?p=administrateur/affecter_chambre" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'administrateur/affecter_chambre' ? 'active' : '' ?>">
                <i class="fas fa-bed w-5"></i>
                <span>Affecter chambre</span>
            </a>

            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 mt-5 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Gestion financière
            </p>

            <a href="index.php?p=administrateur/generer_facture" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'administrateur/generer_facture' ? 'active' : '' ?>">
                <i class="fas fa-file-invoice w-5"></i>
                <span>Générer facture</span>
            </a>

            <a href="index.php?p=administrateur/enregistrer_paiement" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'administrateur/enregistrer_paiement' ? 'active' : '' ?>">
                <i class="fas fa-credit-card w-5"></i>
                <span>Enregistrer paiement</span>
            </a>

            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 mt-5 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Gestion du personnel
            </p>

            <a href="index.php?p=administrateur/gerer_personnel" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'administrateur/gerer_personnel' ? 'active' : '' ?>">
                <i class="fas fa-users w-5"></i>
                <span>Gérer personnel</span>
            </a>

            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 mt-5 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Planification
            </p>

            <a href="index.php?p=administrateur/planifier_rendezvous" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'administrateur/planifier_rendezvous' ? 'active' : '' ?>">
                <i class="fas fa-calendar-alt w-5"></i>
                <span>Planifier rendez-vous</span>
            </a>

            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 mt-5 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Rapports
            </p>

            <a href="index.php?p=administrateur/statistiques" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'administrateur/statistiques' ? 'active' : '' ?>">
                <i class="fas fa-chart-bar w-5"></i>
                <span>Statistiques</span>
            </a>

            <div class="border-t border-gray-100 my-5"></div>

            <a href="index.php?p=connexion/logout" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-red-500 hover:bg-red-50 mb-1">
                <i class="fas fa-sign-out-alt w-5"></i>
                <span>Déconnexion</span>
            </a>
        </nav>
    </aside>

    <main class="flex-1">
        <div class="max-w-7xl mx-auto px-6 py-8">
            <!-- Fil d'Ariane -->
            <div class="flex items-center gap-2 text-sm mb-6">
                <i class="fas fa-chart-bar text-gray-400 text-xs"></i>
                <span class="text-gray-800 font-semibold">Statistiques</span>
                <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                <span class="text-gray-500">Historique général</span>
            </div>

            <!-- Section Bienvenue -->
            <div class="bg-gradient-to-r from-green-700 to-green-600 rounded-2xl p-6 mb-8 text-white shadow-xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-10 -mt-10"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full -ml-10 -mb-10"></div>
                <div class="relative z-10">
                    <h1 class="text-2xl md:text-3xl font-bold">Historique général</h1>
                    <p class="text-green-100 mt-2">Toutes les données du système hospitalier</p>
                </div>
            </div>

            <!-- Cartes de résumé -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                <div class="stat-card bg-white rounded-xl p-4 shadow-md">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-users text-blue-600"></i>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-gray-800"><?= count($patients ?? []) ?></p>
                            <p class="text-xs text-gray-500">Patients</p>
                        </div>
                    </div>
                </div>
                <div class="stat-card bg-white rounded-xl p-4 shadow-md">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-md text-green-600"></i>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-gray-800"><?= count($personnels ?? []) ?></p>
                            <p class="text-xs text-gray-500">Personnel</p>
                        </div>
                    </div>
                </div>
                <div class="stat-card bg-white rounded-xl p-4 shadow-md">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-file-invoice text-yellow-600"></i>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-gray-800"><?= count($factures ?? []) ?></p>
                            <p class="text-xs text-gray-500">Factures</p>
                        </div>
                    </div>
                </div>
                <div class="stat-card bg-white rounded-xl p-4 shadow-md">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-money-bill-wave text-purple-600"></i>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-gray-800"><?= count($paiements ?? []) ?></p>
                            <p class="text-xs text-gray-500">Paiements</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grille des données -->
            <div class="grid lg:grid-cols-2 gap-6">
                <!-- Patients -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-users text-blue-600"></i>
                            Patients (<?= count($patients ?? []) ?>)
                        </h3>
                    </div>
                    <div class="overflow-x-auto max-h-96 overflow-y-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 sticky top-0">
                                <tr>
                                    <th class="px-4 py-2 text-left">ID</th>
                                    <th class="px-4 py-2 text-left">Nom complet</th>
                                    <th class="px-4 py-2 text-left">Contact</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach (array_slice($patients ?? [], 0, 20) as $p): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2">#<?= $p['id'] ?></td>
                                        <td class="px-4 py-2"><?= htmlspecialchars($p['nom'] . ' ' . $p['prenom']) ?></td>
                                        <td class="px-4 py-2 text-gray-500"><?= htmlspecialchars($p['telephone'] ?? '-') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Personnel -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-user-md text-green-600"></i>
                            Personnel (<?= count($personnels ?? []) ?>)
                        </h3>
                    </div>
                    <div class="overflow-x-auto max-h-96 overflow-y-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 sticky top-0">
                                <tr>
                                    <th class="px-4 py-2 text-left">ID</th>
                                    <th class="px-4 py-2 text-left">Nom</th>
                                    <th class="px-4 py-2 text-left">Fonction</th>
                                    <th class="px-4 py-2 text-left">Service</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach (array_slice($personnels ?? [], 0, 20) as $p): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2">#<?= $p['id'] ?></td>
                                        <td class="px-4 py-2"><?= htmlspecialchars($p['nom'] . ' ' . $p['prenom']) ?></td>
                                        <td class="px-4 py-2">
                                            <span class="px-2 py-0.5 rounded-full text-xs <?= $p['fonction'] == 'Médecin' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700' ?>">
                                                <?= htmlspecialchars($p['fonction']) ?>
                                            </span>
                                        </td>
                                        <td class="px-4 py-2 text-gray-500"><?= htmlspecialchars($p['service'] ?? '-') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Factures -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-file-invoice text-yellow-600"></i>
                            Factures (<?= count($factures ?? []) ?>)
                        </h3>
                    </div>
                    <div class="overflow-x-auto max-h-96 overflow-y-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 sticky top-0">
                                <tr>
                                    <th class="px-4 py-2 text-left">ID</th>
                                    <th class="px-4 py-2 text-left">Patient</th>
                                    <th class="px-4 py-2 text-left">Prestation</th>
                                    <th class="px-4 py-2 text-left">Montant</th>
                                    <th class="px-4 py-2 text-left">Statut</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach (array_slice($factures ?? [], 0, 20) as $f): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2">#<?= $f['id'] ?></td>
                                        <td class="px-4 py-2"><?= htmlspecialchars(($f['patient_nom'] ?? '') . ' ' . ($f['patient_prenom'] ?? '')) ?></td>
                                        <td class="px-4 py-2"><?= htmlspecialchars($f['type_prestation'] ?? '-') ?></td>
                                        <td class="px-4 py-2 font-semibold"><?= money($f['montant'] ?? 0) ?></td>
                                        <td class="px-4 py-2">
                                            <?php if ($f['payee'] ?? false): ?>
                                                <span class="text-green-600"><i class="fas fa-check-circle"></i> Payée</span>
                                            <?php else: ?>
                                                <span class="text-red-500"><i class="fas fa-clock"></i> Impayée</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Paiements -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-credit-card text-purple-600"></i>
                            Paiements (<?= count($paiements ?? []) ?>)
                        </h3>
                    </div>
                    <div class="overflow-x-auto max-h-96 overflow-y-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 sticky top-0">
                                <tr class="text-left">
                                    <th class="px-4 py-2">ID</th>
                                    <th class="px-4 py-2">Patient</th>
                                    <th class="px-4 py-2">Montant</th>
                                    <th class="px-4 py-2">Mode</th>
                                    <th class="px-4 py-2">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach (array_slice($paiements ?? [], 0, 20) as $p): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2">#<?= $p['id'] ?></td>
                                        <td class="px-4 py-2"><?= htmlspecialchars(($p['patient_nom'] ?? '') . ' ' . ($p['patient_prenom'] ?? '')) ?></td>
                                        <td class="px-4 py-2 font-semibold text-green-600"><?= money($p['montant'] ?? 0) ?></td>
                                        <td class="px-4 py-2"><?= htmlspecialchars($p['mode_paiement'] ?? '-') ?></td>
                                        <td class="px-4 py-2 text-gray-500"><?= htmlspecialchars($p['date_paiement'] ?? '-') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Consultations -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-stethoscope text-blue-600"></i>
                            Consultations (<?= count($consultations ?? []) ?>)
                        </h3>
                    </div>
                    <div class="overflow-x-auto max-h-96 overflow-y-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 sticky top-0">
                                <tr>
                                    <th class="px-4 py-2">ID</th>
                                    <th class="px-4 py-2">Patient</th>
                                    <th class="px-4 py-2">Médecin</th>
                                    <th class="px-4 py-2">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach (array_slice($consultations ?? [], 0, 20) as $c): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2">#<?= $c['id'] ?></td>
                                        <td class="px-4 py-2"><?= htmlspecialchars(($c['patient_nom'] ?? '') . ' ' . ($c['patient_prenom'] ?? '')) ?></td>
                                        <td class="px-4 py-2">Dr <?= htmlspecialchars(($c['medecin_nom'] ?? '') . ' ' . ($c['medecin_prenom'] ?? '')) ?></td>
                                        <td class="px-4 py-2 text-gray-500"><?= htmlspecialchars($c['date_consultation'] ?? '-') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Examens -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-flask text-purple-600"></i>
                            Examens (<?= count($examens ?? []) ?>)
                        </h3>
                    </div>
                    <div class="overflow-x-auto max-h-96 overflow-y-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 sticky top-0">
                                <tr class="text-left">
                                    <th class="px-4 py-2">ID</th>
                                    <th class="px-4 py-2">Patient</th>
                                    <th class="px-4 py-2">Type</th>
                                    <th class="px-4 py-2">Statut</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach (array_slice($examens ?? [], 0, 20) as $e): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2">#<?= $e['id'] ?></td>
                                        <td class="px-4 py-2"><?= htmlspecialchars(($e['patient_nom'] ?? '') . ' ' . ($e['patient_prenom'] ?? '')) ?></td>
                                        <td class="px-4 py-2"><?= htmlspecialchars($e['type_examen'] ?? '-') ?></td>
                                        <td class="px-4 py-2">
                                            <span class="px-2 py-0.5 rounded-full text-xs <?= ($e['statut'] ?? 'en_attente') == 'termine' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' ?>">
                                                <?= htmlspecialchars($e['statut'] ?? 'en_attente') ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Ordonnances -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-prescription-bottle text-green-600"></i>
                            Ordonnances (<?= count($ordonnances ?? []) ?>)
                        </h3>
                    </div>
                    <div class="overflow-x-auto max-h-96 overflow-y-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 sticky top-0">
                                <tr class="text-left">
                                    <th class="px-4 py-2">ID</th>
                                    <th class="px-4 py-2">Patient</th>
                                    <th class="px-4 py-2">Médecin</th>
                                    <th class="px-4 py-2">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach (array_slice($ordonnances ?? [], 0, 20) as $o): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2">#<?= $o['id'] ?></td>
                                        <td class="px-4 py-2"><?= htmlspecialchars(($o['patient_nom'] ?? '') . ' ' . ($o['patient_prenom'] ?? '')) ?></td>
                                        <td class="px-4 py-2">Dr <?= htmlspecialchars(($o['medecin_nom'] ?? '') . ' ' . ($o['medecin_prenom'] ?? '')) ?></td>
                                        <td class="px-4 py-2 text-gray-500"><?= htmlspecialchars($o['date_prescription'] ?? '-') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Hospitalisations -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-procedures text-blue-600"></i>
                            Hospitalisations (<?= count($hospitalisations ?? []) ?>)
                        </h3>
                    </div>
                    <div class="overflow-x-auto max-h-96 overflow-y-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 sticky top-0">
                                <tr class="text-left">
                                    <th class="px-4 py-2">ID</th>
                                    <th class="px-4 py-2">Patient</th>
                                    <th class="px-4 py-2">Chambre</th>
                                    <th class="px-4 py-2">Date admission</th>
                                    <th class="px-4 py-2">Statut</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach (array_slice($hospitalisations ?? [], 0, 20) as $h): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2">#<?= $h['id'] ?></td>
                                        <td class="px-4 py-2"><?= htmlspecialchars(($h['patient_nom'] ?? '') . ' ' . ($h['patient_prenom'] ?? '')) ?></td>
                                        <td class="px-4 py-2"><?= htmlspecialchars($h['chambre_numero'] ?? '-') ?></td>
                                        <td class="px-4 py-2 text-gray-500"><?= htmlspecialchars($h['date_admission'] ?? '-') ?></td>
                                        <td class="px-4 py-2">
                                            <span class="px-2 py-0.5 rounded-full text-xs <?= ($h['statut'] ?? 'en_cours') == 'termine' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' ?>">
                                                <?= htmlspecialchars($h['statut'] ?? 'en_cours') ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Urgences -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-ambulance text-red-600"></i>
                            Urgences (<?= count($urgences ?? []) ?>)
                        </h3>
                    </div>
                    <div class="overflow-x-auto max-h-96 overflow-y-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 sticky top-0">
                                <tr class="text-left">
                                    <th class="px-4 py-2">ID</th>
                                    <th class="px-4 py-2">Patient</th>
                                    <th class="px-4 py-2">Niveau</th>
                                    <th class="px-4 py-2">Date</th>
                                    <th class="px-4 py-2">Statut</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach (array_slice($urgences ?? [], 0, 20) as $u): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2">#<?= $u['id'] ?></td>
                                        <td class="px-4 py-2"><?= htmlspecialchars(($u['patient_nom'] ?? '') . ' ' . ($u['patient_prenom'] ?? '')) ?></td>
                                        <td class="px-4 py-2">
                                            <span class="px-2 py-0.5 rounded-full text-xs bg-red-100 text-red-700">
                                                <?= htmlspecialchars($u['niveau'] ?? 'Urgent') ?>
                                            </span>
                                        </td>
                                        <td class="px-4 py-2 text-gray-500"><?= htmlspecialchars($u['date_creation'] ?? '-') ?></td>
                                        <td class="px-4 py-2">
                                            <?php if (($u['traitee'] ?? 0) == 1): ?>
                                                <span class="text-green-600"><i class="fas fa-check-circle"></i> Traitée</span>
                                            <?php else: ?>
                                                <span class="text-red-500"><i class="fas fa-clock"></i> En cours</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Demandes consultation -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-clinic-medical text-yellow-600"></i>
                            Demandes consultation (<?= count($demandes ?? []) ?>)
                        </h3>
                    </div>
                    <div class="overflow-x-auto max-h-96 overflow-y-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 sticky top-0">
                                <tr class="text-left">
                                    <th class="px-4 py-2">ID</th>
                                    <th class="px-4 py-2">Patient</th>
                                    <th class="px-4 py-2">Motif</th>
                                    <th class="px-4 py-2">Statut</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach (array_slice($demandes ?? [], 0, 20) as $d): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2">#<?= $d['id'] ?></td>
                                        <td class="px-4 py-2"><?= htmlspecialchars(($d['patient_nom'] ?? '') . ' ' . ($d['patient_prenom'] ?? '')) ?></td>
                                        <td class="px-4 py-2"><?= htmlspecialchars(substr($d['motif'] ?? '', 0, 30)) ?></td>
                                        <td class="px-4 py-2">
                                            <span class="px-2 py-0.5 rounded-full text-xs bg-yellow-100 text-yellow-700">
                                                <?= htmlspecialchars($d['statut'] ?? 'en_attente') ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Demandes sortie -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-door-open text-blue-600"></i>
                            Demandes sortie (<?= count($sorties ?? []) ?>)
                        </h3>
                    </div>
                    <div class="overflow-x-auto max-h-96 overflow-y-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 sticky top-0">
                                <tr class="text-left">
                                    <th class="px-4 py-2">ID</th>
                                    <th class="px-4 py-2">Patient</th>
                                    <th class="px-4 py-2">Motif</th>
                                    <th class="px-4 py-2">Statut</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach (array_slice($sorties ?? [], 0, 20) as $s): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2">#<?= $s['id'] ?></td>
                                        <td class="px-4 py-2"><?= htmlspecialchars(($s['patient_nom'] ?? '') . ' ' . ($s['patient_prenom'] ?? '')) ?></td>
                                        <td class="px-4 py-2"><?= htmlspecialchars(substr($s['motif'] ?? '', 0, 30)) ?></td>
                                        <td class="px-4 py-2">
                                            <span class="px-2 py-0.5 rounded-full text-xs <?= ($s['statut'] ?? 'en_attente') == 'approuve' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' ?>">
                                                <?= htmlspecialchars($s['statut'] ?? 'en_attente') ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <footer class="bg-white border-t border-gray-100 mt-10 py-6">
            <div class="max-w-7xl mx-auto px-6 text-center text-xs text-gray-400">
                <p><i class="far fa-copyright mr-1"></i> 2026 MediTrace - Système de Gestion Hospitalière</p>
                <p class="mt-1"><i class="fas fa-chart-line mr-1"></i> Données en temps réel</p>
            </div>
        </footer>
    </main>
</div>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>