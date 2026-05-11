<!-- app/views/patient/dossier_medical.php -->
<?php include __DIR__ . '/../partials/flash.php'; ?>
<?php
$titre = "Dossier médical - MediTrace";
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

    .medical-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .medical-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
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
            <div class="flex items-center gap-2 text-sm mb-6">
                <i class="fas fa-folder-open text-gray-400 text-xs"></i>
                <span class="text-gray-800 font-semibold">Dossier médical</span>
                <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                <span class="text-gray-500">Mon historique</span>
            </div>

            <div class="bg-gradient-to-r from-teal-700 to-teal-600 rounded-2xl p-6 mb-8 text-white shadow-xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-10 -mt-10"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full -ml-10 -mb-10"></div>
                <div class="relative z-10">
                    <h1 class="text-2xl md:text-3xl font-bold">Mon dossier médical</h1>
                    <p class="text-teal-100 mt-2">Consultations, examens, constantes et soins</p>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <!-- Consultations -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden medical-card">
                    <div class="px-5 py-3 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-stethoscope text-blue-600"></i>
                            Consultations
                            <span class="ml-2 text-xs text-gray-500 bg-gray-200 px-2 py-0.5 rounded-full"><?= count($consultations ?? []) ?></span>
                        </h3>
                    </div>
                    <div class="divide-y divide-gray-100 max-h-80 overflow-y-auto">
                        <?php if (empty($consultations)): ?>
                            <div class="p-6 text-center text-gray-400">
                                <i class="fas fa-stethoscope text-2xl mb-2 block"></i>
                                Aucune consultation
                            </div>
                        <?php else: ?>
                            <?php foreach ($consultations as $c): ?>
                                <div class="p-4 hover:bg-gray-50">
                                    <p class="text-sm text-gray-500">
                                        <i class="fas fa-calendar-day mr-1"></i> <?= $c['date_consultation'] ?? '-' ?>
                                    </p>
                                    <p class="font-medium text-gray-800 mt-1"><?= htmlspecialchars($c['diagnostic'] ?? 'Sans diagnostic') ?></p>
                                    <?php if (!empty($c['notes'])): ?>
                                        <p class="text-sm text-gray-500 mt-1"><?= htmlspecialchars(substr($c['notes'], 0, 100)) ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Examens -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden medical-card">
                    <div class="px-5 py-3 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-microscope text-purple-600"></i>
                            Examens
                            <span class="ml-2 text-xs text-gray-500 bg-gray-200 px-2 py-0.5 rounded-full"><?= count($examens ?? []) ?></span>
                        </h3>
                    </div>
                    <div class="divide-y divide-gray-100 max-h-80 overflow-y-auto">
                        <?php if (empty($examens)): ?>
                            <div class="p-6 text-center text-gray-400">
                                <i class="fas fa-flask text-2xl mb-2 block"></i>
                                Aucun examen
                            </div>
                        <?php else: ?>
                            <?php foreach ($examens as $e): ?>
                                <div class="p-4 hover:bg-gray-50">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <p class="font-medium text-gray-800"><?= htmlspecialchars($e['type_examen']) ?></p>
                                            <p class="text-xs text-gray-500 mt-1">
                                                <i class="fas fa-calendar-day mr-1"></i> <?= $e['date_demande'] ?? '-' ?>
                                            </p>
                                        </div>
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold <?= ($e['statut'] ?? 'en_attente') == 'termine' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' ?>">
                                            <?= htmlspecialchars($e['statut'] ?? 'en_attente') ?>
                                        </span>
                                    </div>
                                    <?php if (!empty($e['resultat'])): ?>
                                        <p class="text-sm text-gray-600 mt-2 bg-gray-50 p-2 rounded"><?= htmlspecialchars($e['resultat']) ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Constantes vitales -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden medical-card">
                    <div class="px-5 py-3 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-heartbeat text-green-600"></i>
                            Constantes vitales
                            <span class="ml-2 text-xs text-gray-500 bg-gray-200 px-2 py-0.5 rounded-full"><?= count($constantes ?? []) ?></span>
                        </h3>
                    </div>
                    <div class="divide-y divide-gray-100 max-h-80 overflow-y-auto">
                        <?php if (empty($constantes)): ?>
                            <div class="p-6 text-center text-gray-400">
                                <i class="fas fa-heartbeat text-2xl mb-2 block"></i>
                                Aucune constante
                            </div>
                        <?php else: ?>
                            <?php foreach ($constantes as $v): ?>
                                <div class="p-4 hover:bg-gray-50">
                                    <p class="text-xs text-gray-500"><?= $v['date_mesure'] ?? '-' ?></p>
                                    <div class="grid grid-cols-3 gap-2 mt-2 text-center">
                                        <div class="bg-blue-50 rounded p-2">
                                            <p class="text-xs text-gray-500">Température</p>
                                            <p class="font-semibold text-gray-800"><?= $v['temperature'] ?? '-' ?>°C</p>
                                        </div>
                                        <div class="bg-red-50 rounded p-2">
                                            <p class="text-xs text-gray-500">Tension</p>
                                            <p class="font-semibold text-gray-800"><?= ($v['tension_systole'] ?? '-') . '/' . ($v['tension_diastole'] ?? '-') ?></p>
                                        </div>
                                        <div class="bg-green-50 rounded p-2">
                                            <p class="text-xs text-gray-500">Pouls</p>
                                            <p class="font-semibold text-gray-800"><?= $v['pouls'] ?? '-' ?> bpm</p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Soins -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden medical-card">
                    <div class="px-5 py-3 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-syringe text-orange-600"></i>
                            Soins reçus
                            <span class="ml-2 text-xs text-gray-500 bg-gray-200 px-2 py-0.5 rounded-full"><?= count($soins ?? []) ?></span>
                        </h3>
                    </div>
                    <div class="divide-y divide-gray-100 max-h-80 overflow-y-auto">
                        <?php if (empty($soins)): ?>
                            <div class="p-6 text-center text-gray-400">
                                <i class="fas fa-syringe text-2xl mb-2 block"></i>
                                Aucun soin
                            </div>
                        <?php else: ?>
                            <?php foreach ($soins as $s): ?>
                                <div class="p-4 hover:bg-gray-50">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <p class="font-medium text-gray-800"><?= htmlspecialchars($s['type_soin']) ?></p>
                                            <p class="text-xs text-gray-500 mt-1">
                                                <i class="fas fa-calendar-day mr-1"></i> <?= $s['date_soin'] ?? '-' ?>
                                            </p>
                                        </div>
                                    </div>
                                    <?php if (!empty($s['observation'])): ?>
                                        <p class="text-sm text-gray-500 mt-2"><?= htmlspecialchars($s['observation']) ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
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