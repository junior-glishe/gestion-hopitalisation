<!-- app/views/patient/dashboard.php -->
<?php include __DIR__ . '/../partials/flash.php'; ?>
<?php
$titre = "Dashboard Patient - MediTrace";
$current_page = $_GET['p'] ?? 'patient/dashboard';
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
                <p class="text-sm font-semibold text-gray-800"><?= htmlspecialchars($_SESSION['user']['nom'] ?? 'Patient') ?></p>
                <span class="inline-block mt-1 px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                    <i class="fas fa-user-injured text-xs mr-1"></i>Patient
                </span>
            </div>
        </div>

        <nav class="p-4">
            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Menu principal
            </p>

            <a href="index.php?p=patient/dashboard" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'patient/dashboard' ? 'active' : '' ?>">
                <i class="fas fa-chart-line w-5"></i>
                <span>Tableau de bord</span>
            </a>

            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 mt-5 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Mon dossier
            </p>

            <a href="index.php?p=patient/dossier_medical" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'patient/dossier_medical' ? 'active' : '' ?>">
                <i class="fas fa-folder-open w-5"></i>
                <span>Dossier médical</span>
            </a>

            <a href="index.php?p=patient/ordonnances" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'patient/ordonnances' ? 'active' : '' ?>">
                <i class="fas fa-prescription-bottle w-5"></i>
                <span>Ordonnances</span>
            </a>

            <a href="index.php?p=patient/analyses" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'patient/analyses' ? 'active' : '' ?>">
                <i class="fas fa-microscope w-5"></i>
                <span>Analyses</span>
            </a>

            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 mt-5 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Demandes
            </p>

            <a href="index.php?p=patient/demander_consultation" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'patient/demander_consultation' ? 'active' : '' ?>">
                <i class="fas fa-calendar-plus w-5"></i>
                <span>Demander consultation</span>
            </a>

            <a href="index.php?p=patient/demander_sortie" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'patient/demander_sortie' ? 'active' : '' ?>">
                <i class="fas fa-door-open w-5"></i>
                <span>Demander sortie</span>
            </a>

            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 mt-5 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Finances
            </p>

            <a href="index.php?p=patient/payer_facture" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'patient/payer_facture' ? 'active' : '' ?>">
                <i class="fas fa-credit-card w-5"></i>
                <span>Payer facture</span>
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
                <i class="fas fa-chart-line text-gray-400 text-xs"></i>
                <span class="text-gray-800 font-semibold">Tableau de bord</span>
                <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                <span class="text-gray-500">Patient</span>
            </div>

            <!-- Section Bienvenue -->
            <div class="bg-gradient-to-r from-green-700 to-green-600 rounded-2xl p-6 mb-8 text-white shadow-xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-10 -mt-10"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full -ml-10 -mb-10"></div>
                <div class="relative z-10">
                    <h1 class="text-2xl md:text-3xl font-bold">Bonjour, <?= htmlspecialchars($_SESSION['user']['nom'] ?? 'Patient') ?></h1>
                    <p class="text-green-100 mt-2">Bienvenue sur votre espace patient</p>
                    <p class="text-green-100/70 text-sm mt-1">ID Patient: #<?= $pid ?? '' ?></p>
                </div>
            </div>

            <!-- Cartes de statistiques -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                <div class="stat-card bg-white rounded-xl p-4 shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-2xl font-bold text-gray-800"><?= number_format(count($rdvs ?? [])) ?></p>
                            <p class="text-sm text-gray-500 mt-1">Rendez-vous</p>
                        </div>
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar-check text-blue-600 text-lg"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-xl p-4 shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-2xl font-bold text-gray-800"><?= number_format(count($factures ?? [])) ?></p>
                            <p class="text-sm text-gray-500 mt-1">Factures</p>
                        </div>
                        <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-file-invoice text-yellow-600 text-lg"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-xl p-4 shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-2xl font-bold text-gray-800"><?= number_format(count($demandes ?? [])) ?></p>
                            <p class="text-sm text-gray-500 mt-1">Demandes</p>
                        </div>
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-clinic-medical text-purple-600 text-lg"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-xl p-4 shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-2xl font-bold text-gray-800"><?= number_format(count($sorties ?? [])) ?></p>
                            <p class="text-sm text-gray-500 mt-1">Sorties</p>
                        </div>
                        <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-door-open text-red-600 text-lg"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Deux colonnes -->
            <div class="grid lg:grid-cols-2 gap-6">
                <!-- Mes rendez-vous -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-3 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-calendar-alt text-blue-600"></i>
                            Mes rendez-vous
                        </h3>
                    </div>
                    <div class="divide-y divide-gray-100">
                        <?php if (empty($rdvs)): ?>
                            <div class="p-6 text-center text-gray-400">
                                <i class="fas fa-calendar-times text-2xl mb-2 block"></i>
                                Aucun rendez-vous programmé
                            </div>
                        <?php else: ?>
                            <?php foreach ($rdvs as $r): ?>
                                <div class="flex items-center justify-between p-4 hover:bg-gray-50">
                                    <div>
                                        <p class="font-medium text-gray-800">
                                            <i class="fas fa-user-md text-gray-400 mr-1"></i>
                                            Dr <?= htmlspecialchars($r['medecin_nom'] ?? 'Médecin') ?>
                                        </p>
                                        <p class="text-sm text-gray-500 mt-1">
                                            <i class="fas fa-calendar-day mr-1"></i> <?= $r['date_rdv'] ?? '-' ?>
                                            <?php if (!empty($r['heure'])): ?>
                                                à <?= $r['heure'] ?>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                                        <i class="fas fa-check-circle mr-1"></i>Confirmé
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Mes factures -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-3 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-file-invoice-dollar text-yellow-600"></i>
                            Mes factures
                        </h3>
                    </div>
                    <div class="divide-y divide-gray-100">
                        <?php if (empty($factures)): ?>
                            <div class="p-6 text-center text-gray-400">
                                <i class="fas fa-receipt text-2xl mb-2 block"></i>
                                Aucune facture disponible
                            </div>
                        <?php else: ?>
                            <?php foreach ($factures as $f): ?>
                                <div class="flex items-center justify-between p-4 hover:bg-gray-50">
                                    <div>
                                        <p class="font-medium text-gray-800"><?= htmlspecialchars($f['type_prestation']) ?></p>
                                        <p class="text-sm font-semibold text-gray-700 mt-1"><?= money($f['montant']) ?></p>
                                    </div>
                                    <?php if ($f['payee'] ?? false): ?>
                                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                                            <i class="fas fa-check-circle mr-1"></i>Payée
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">
                                            <i class="fas fa-hourglass-half mr-1"></i>Impayée
                                        </span>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <div class="px-5 py-3 bg-gray-50 border-t border-gray-100">
                        <a href="index.php?p=patient/payer_facture" class="text-sm text-green-600 hover:text-green-700 flex items-center gap-1">
                            <i class="fas fa-credit-card"></i> Voir mes factures
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <footer class="bg-white border-t border-gray-100 mt-10 py-6">
            <div class="max-w-7xl mx-auto px-6 text-center text-xs text-gray-400">
                <p><i class="far fa-copyright mr-1"></i> 2026 MediTrace - Système de Gestion Hospitalière</p>
            </div>
        </footer>
    </main>
</div>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>