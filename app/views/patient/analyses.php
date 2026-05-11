<!-- app/views/patient/analyses.php -->
<?php include __DIR__ . '/../partials/flash.php'; ?>
<?php
$titre = "Mes analyses - MediTrace";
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

    .resultat-card {
        transition: all 0.3s ease;
    }

    .resultat-card:hover {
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
                <i class="fas fa-microscope text-gray-400 text-xs"></i>
                <span class="text-gray-800 font-semibold">Mes analyses</span>
                <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                <span class="text-gray-500">Examens et résultats</span>
            </div>

            <div class="bg-gradient-to-r from-purple-700 to-purple-600 rounded-2xl p-6 mb-8 text-white shadow-xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-10 -mt-10"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full -ml-10 -mb-10"></div>
                <div class="relative z-10">
                    <h1 class="text-2xl md:text-3xl font-bold">Mes analyses</h1>
                    <p class="text-purple-100 mt-2">Examens demandés et résultats disponibles</p>
                </div>
            </div>

            <div class="grid gap-4">
                <?php if (empty($examens)): ?>
                    <div class="bg-white rounded-xl shadow-md p-8 text-center text-gray-400">
                        <i class="fas fa-flask text-4xl mb-3 block"></i>
                        <p>Aucun examen demandé</p>
                        <p class="text-sm mt-1">Les analyses prescrites par votre médecin apparaîtront ici</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($examens as $e): ?>
                        <div class="bg-white rounded-xl shadow-md overflow-hidden resultat-card">
                            <div class="px-5 py-3 border-b border-gray-100 bg-gray-50 flex justify-between items-center flex-wrap gap-2">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-flask text-purple-600"></i>
                                    <span class="font-semibold text-gray-800"><?= htmlspecialchars($e['type_examen']) ?></span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="flex items-center gap-1 text-sm text-gray-500">
                                        <i class="fas fa-calendar-day"></i>
                                        <span><?= $e['date_demande'] ?? '-' ?></span>
                                    </div>
                                    <?php if (($e['statut'] ?? 'en_attente') == 'termine'): ?>
                                        <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                                            <i class="fas fa-check-circle mr-1"></i>Terminé
                                        </span>
                                    <?php elseif (($e['statut'] ?? 'en_attente') == 'en_cours'): ?>
                                        <span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">
                                            <i class="fas fa-spinner mr-1"></i>En cours
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2 py-0.5 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">
                                            <i class="fas fa-clock mr-1"></i>En attente
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="p-5">
                                <?php if (!empty($e['resultat'])): ?>
                                    <div class="bg-gray-50 rounded-lg p-4">
                                        <p class="text-sm font-medium text-gray-700 mb-2">
                                            <i class="fas fa-file-alt mr-1 text-gray-400"></i>Résultat:
                                        </p>
                                        <pre class="whitespace-pre-wrap font-sans text-gray-600 text-sm"><?= htmlspecialchars($e['resultat']) ?></pre>
                                    </div>
                                <?php else: ?>
                                    <div class="bg-yellow-50 rounded-lg p-4 text-center">
                                        <i class="fas fa-hourglass-half text-yellow-500 text-2xl mb-2 block"></i>
                                        <p class="text-sm text-gray-600">Résultat en cours de traitement</p>
                                        <p class="text-xs text-gray-400 mt-1">Le résultat sera disponible dès que l'analyse sera terminée</p>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($e['medecin_nom'])): ?>
                                    <div class="mt-4 text-sm text-gray-500 border-t border-gray-100 pt-3">
                                        <i class="fas fa-user-md mr-1"></i> Prescrit par: Dr <?= htmlspecialchars($e['medecin_nom'] . ' ' . ($e['medecin_prenom'] ?? '')) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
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