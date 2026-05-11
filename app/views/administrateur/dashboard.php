<!-- app/views/administrateur/dashboard.php -->
<?php include __DIR__ . '/../partials/flash.php'; ?>
<?php
$titre = "Dashboard Administrateur - MediTrace";
ob_start();
?>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #bbf7d0 100%);
    }

    .card-hover {
        transition: all 0.3s ease;
    }

    .card-hover:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.15);
    }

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

    ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }

    ::-webkit-scrollbar-track {
        background: #e2e8f0;
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
        background: #0d6b4e;
        border-radius: 10px;
    }
</style>

<div class="flex">
    <!-- Sidebar Admin -->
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

            <a href="index.php?p=administrateur/dashboard" class="sidebar-item active flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1">
                <i class="fas fa-chart-line w-5"></i>
                <span>Tableau de bord</span>
            </a>

            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 mt-5 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Gestion des patients
            </p>

            <a href="index.php?p=administrateur/enregistrer_patient" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1">
                <i class="fas fa-user-plus w-5"></i>
                <span>Enregistrer patient</span>
            </a>

            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 mt-5 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Gestion des chambres
            </p>

            <a href="index.php?p=administrateur/affecter_chambre" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1">
                <i class="fas fa-bed w-5"></i>
                <span>Affecter chambre</span>
            </a>

            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 mt-5 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Gestion financière
            </p>

            <a href="index.php?p=administrateur/generer_facture" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1">
                <i class="fas fa-file-invoice w-5"></i>
                <span>Générer facture</span>
            </a>

            <a href="index.php?p=administrateur/enregistrer_paiement" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1">
                <i class="fas fa-credit-card w-5"></i>
                <span>Enregistrer paiement</span>
            </a>

            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 mt-5 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Gestion du personnel
            </p>

            <a href="index.php?p=administrateur/gerer_personnel" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1">
                <i class="fas fa-users w-5"></i>
                <span>Gérer personnel</span>
            </a>

            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 mt-5 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Planification
            </p>

            <a href="index.php?p=administrateur/planifier_rendezvous" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1">
                <i class="fas fa-calendar-alt w-5"></i>
                <span>Planifier rendez-vous</span>
            </a>

            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 mt-5 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Rapports
            </p>

            <a href="index.php?p=administrateur/statistiques" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1">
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

    <!-- Contenu principal -->
    <main class="flex-1">
        <div class="max-w-7xl mx-auto px-6 py-8">

            <!-- Fil d'Ariane -->
            <div class="flex items-center gap-2 text-sm mb-6">
                <i class="fas fa-chart-line text-gray-400 text-xs"></i>
                <span class="text-gray-800 font-semibold">Tableau de bord</span>
                <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                <span class="text-gray-500">Administration</span>
            </div>

            <!-- Section Bienvenue -->
            <div class="bg-gradient-to-r from-green-700 to-green-600 rounded-2xl p-6 md:p-8 text-white mb-8 shadow-xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-10 -mt-10"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full -ml-10 -mb-10"></div>
                <div class="relative z-10">
                    <h1 class="text-2xl md:text-3xl font-bold">Bonjour, <?= htmlspecialchars($_SESSION['user']['nom'] ?? 'Administrateur') ?></h1>
                    <p class="text-green-100 mt-2">Bienvenue sur votre espace administrateur MediTrace</p>
                    <div class="mt-3 flex gap-2">
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-white/20 rounded-lg text-xs">
                            <i class="fas fa-clock text-xs"></i>
                            Dernière connexion: <?= date('d/m/Y H:i') ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Cartes de statistiques (variables du controller) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                <div class="bg-white rounded-xl p-5 shadow-md card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-2xl font-bold text-gray-800"><?= number_format($patients ?? 0) ?></p>
                            <p class="text-sm text-gray-500 mt-1">Patients enregistrés</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-users text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-5 shadow-md card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-2xl font-bold text-gray-800"><?= number_format($personnels ?? 0) ?></p>
                            <p class="text-sm text-gray-500 mt-1">Personnel total</p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-user-md text-green-700 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-5 shadow-md card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-2xl font-bold text-gray-800"><?= number_format($factures ?? 0) ?></p>
                            <p class="text-sm text-gray-500 mt-1">Factures émises</p>
                        </div>
                        <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-file-invoice text-yellow-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-5 shadow-md card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-2xl font-bold text-gray-800"><?= money($total ?? 0) ?></p>
                            <p class="text-sm text-gray-500 mt-1">Montant total facturé</p>
                        </div>
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-money-bill-wave text-purple-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Deuxième ligne -->
            <div class="grid lg:grid-cols-2 gap-6 mb-8">
                <!-- Derniers rendez-vous -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-calendar-check text-green-600"></i>
                            Rendez-vous
                        </h3>
                        <a href="index.php?p=administrateur/planifier_rendezvous" class="text-xs text-green-700 hover:underline">
                            <i class="fas fa-plus-circle mr-1"></i>Ajouter
                        </a>
                    </div>
                    <div class="divide-y divide-gray-100">
                        <?php if (empty($rdvs)): ?>
                            <div class="p-8 text-center text-gray-400">
                                <i class="fas fa-calendar-times text-3xl mb-2 block"></i>
                                Aucun rendez-vous
                            </div>
                        <?php else: ?>
                            <?php foreach (array_slice($rdvs, 0, 5) as $rdv): ?>
                                <div class="flex items-center justify-between p-4 hover:bg-gray-50 transition">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-user text-blue-600 text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-800">
                                                <?= htmlspecialchars(($rdv['patient_nom'] ?? '') . ' ' . ($rdv['patient_prenom'] ?? '')) ?>
                                            </p>
                                            <div class="flex items-center gap-3 text-xs text-gray-400 mt-0.5">
                                                <span class="flex items-center gap-1">
                                                    <i class="fas fa-user-md text-xs"></i>
                                                    Dr <?= htmlspecialchars($rdv['medecin_nom'] ?? 'Non assigné') ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-sm font-medium text-gray-700">
                                            <?= isset($rdv['date_rdv']) ? date('d/m/Y', strtotime($rdv['date_rdv'])) : '-' ?>
                                        </span>
                                        <span class="block text-xs text-gray-400">
                                            <i class="fas fa-clock"></i> <?= $rdv['heure'] ?? '08:00' ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Demandes de consultation -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-clinic-medical text-blue-500"></i>
                            Demandes de consultation
                        </h3>
                        <span class="text-xs text-blue-500 bg-blue-50 px-2 py-1 rounded-full">
                            <i class="fas fa-bell mr-1"></i>En attente
                        </span>
                    </div>
                    <div class="divide-y divide-gray-100">
                        <?php if (empty($demandes)): ?>
                            <div class="p-8 text-center text-gray-400">
                                <i class="fas fa-check-circle text-3xl mb-2 block text-green-500"></i>
                                Aucune demande en attente
                            </div>
                        <?php else: ?>
                            <?php foreach (array_slice($demandes, 0, 5) as $demande): ?>
                                <div class="flex items-center justify-between p-4 hover:bg-gray-50 transition">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-user-clock text-yellow-600 text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-800">
                                                <?= htmlspecialchars(($demande['patient_nom'] ?? '') . ' ' . ($demande['patient_prenom'] ?? '')) ?>
                                            </p>
                                            <p class="text-xs text-gray-400">
                                                <i class="fas fa-comment"></i> <?= htmlspecialchars(substr($demande['motif'] ?? '', 0, 50)) ?>
                                            </p>
                                        </div>
                                    </div>
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">
                                        <i class="fas fa-hourglass-half mr-1"></i>En attente
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Troisième ligne -->
            <div class="grid lg:grid-cols-2 gap-6">
                <!-- Urgences -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-exclamation-triangle text-red-500"></i>
                            Urgences
                        </h3>
                        <span class="text-xs text-red-500 bg-red-50 px-2 py-1 rounded-full">
                            <i class="fas fa-ambulance mr-1"></i>Priorité haute
                        </span>
                    </div>
                    <div class="divide-y divide-gray-100">
                        <?php if (empty($urgences)): ?>
                            <div class="p-8 text-center text-gray-400">
                                <i class="fas fa-check-circle text-3xl mb-2 block text-green-500"></i>
                                Aucune urgence
                            </div>
                        <?php else: ?>
                            <?php foreach ($urgences as $urgence): ?>
                                <div class="flex items-center justify-between p-4 hover:bg-red-50 transition">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-heartbeat text-red-500 text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-800">
                                                <?= htmlspecialchars(($urgence['patient_nom'] ?? '') . ' ' . ($urgence['patient_prenom'] ?? '')) ?>
                                            </p>
                                            <p class="text-xs text-red-600">
                                                <i class="fas fa-thermometer-half"></i> Niveau: <?= htmlspecialchars($urgence['niveau'] ?? 'Urgent') ?>
                                            </p>
                                        </div>
                                    </div>
                                    <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">
                                        <i class="fas fa-bell mr-1"></i>URGENT
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Activité récente (stats rapides) -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-chart-pie text-purple-500"></i>
                            Aperçu rapide
                        </h3>
                    </div>
                    <div class="p-5 space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-stethoscope text-green-600"></i>
                                </div>
                                <span class="text-gray-600">Consultations</span>
                            </div>
                            <span class="font-semibold text-gray-800"><?= number_format($consultations ?? 0) ?></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-flask text-blue-600"></i>
                                </div>
                                <span class="text-gray-600">Examens</span>
                            </div>
                            <span class="font-semibold text-gray-800"><?= number_format($examens ?? 0) ?></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-prescription-bottle text-purple-600"></i>
                                </div>
                                <span class="text-gray-600">Ordonnances</span>
                            </div>
                            <span class="font-semibold text-gray-800"><?= number_format($ordonnances ?? 0) ?></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-procedures text-yellow-600"></i>
                                </div>
                                <span class="text-gray-600">Hospitalisations</span>
                            </div>
                            <span class="font-semibold text-gray-800"><?= number_format($hospitalisations ?? 0) ?></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-heartbeat text-red-600"></i>
                                </div>
                                <span class="text-gray-600">Constantes vitales</span>
                            </div>
                            <span class="font-semibold text-gray-800"><?= number_format($constantes ?? 0) ?></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-syringe text-indigo-600"></i>
                                </div>
                                <span class="text-gray-600">Soins effectués</span>
                            </div>
                            <span class="font-semibold text-gray-800"><?= number_format($soins ?? 0) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-100 mt-10 py-6">
            <div class="max-w-7xl mx-auto px-6 text-center text-xs text-gray-400">
                <p><i class="far fa-copyright mr-1"></i> 2026 MediTrace - Système de Gestion Hospitalière</p>
                <p class="mt-1">
                    <i class="fas fa-envelope mr-1"></i> support@meditrace.com
                </p>
            </div>
        </footer>
    </main>
</div>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>