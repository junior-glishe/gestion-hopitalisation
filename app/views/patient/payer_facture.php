<!-- app/views/patient/payer_facture.php -->
<?php include __DIR__ . '/../partials/flash.php'; ?>
<?php
$titre = "Payer facture - MediTrace";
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

    .facture-card {
        transition: all 0.3s ease;
    }

    .facture-card:hover {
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
                <i class="fas fa-credit-card text-gray-400 text-xs"></i>
                <span class="text-gray-800 font-semibold">Payer facture</span>
                <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                <span class="text-gray-500">Mes factures</span>
            </div>

            <div class="bg-gradient-to-r from-green-700 to-green-600 rounded-2xl p-6 mb-8 text-white shadow-xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-10 -mt-10"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full -ml-10 -mb-10"></div>
                <div class="relative z-10">
                    <h1 class="text-2xl md:text-3xl font-bold">Paiement des factures</h1>
                    <p class="text-green-100 mt-2">Consultez et payez vos factures en ligne</p>
                </div>
            </div>

            <!-- Résumé des impayés -->
            <?php
            $total_impaye = 0;
            $nb_impaye = 0;
            foreach ($factures ?? [] as $f) {
                if (!($f['payee'] ?? false)) {
                    $total_impaye += ($f['montant'] ?? 0);
                    $nb_impaye++;
                }
            }
            ?>
            <?php if ($nb_impaye > 0): ?>
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                    <div class="flex items-center justify-between flex-wrap gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-exclamation-triangle text-red-500"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-red-800">Vous avez <?= $nb_impaye ?> facture(s) impayée(s)</p>
                                <p class="text-sm text-red-600">Montant total dû: <?= money($total_impaye) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Liste des factures -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                    <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-file-invoice-dollar text-green-600"></i>
                        Mes factures
                    </h3>
                    <span class="text-xs text-gray-500 bg-gray-200 px-2 py-1 rounded-full">
                        <i class="fas fa-receipt mr-1"></i><?= count($factures ?? []) ?> facture(s)
                    </span>
                </div>
                <div class="divide-y divide-gray-100">
                    <?php if (empty($factures)): ?>
                        <div class="p-8 text-center text-gray-400">
                            <i class="fas fa-receipt text-3xl mb-2 block"></i>
                            Aucune facture disponible
                        </div>
                    <?php else: ?>
                        <?php foreach ($factures as $f): ?>
                            <div class="p-5 hover:bg-gray-50 transition facture-card">
                                <div class="flex items-center justify-between flex-wrap gap-4">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-2">
                                            <i class="fas fa-stethoscope text-gray-400"></i>
                                            <span class="font-semibold text-gray-800"><?= htmlspecialchars($f['type_prestation']) ?></span>
                                            <?php if ($f['payee'] ?? false): ?>
                                                <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                                                    <i class="fas fa-check-circle mr-1"></i>Payée
                                                </span>
                                            <?php else: ?>
                                                <span class="px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-xs font-medium">
                                                    <i class="fas fa-hourglass-half mr-1"></i>Impayée
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <?php if (!empty($f['description'])): ?>
                                            <p class="text-sm text-gray-500 mb-2"><?= htmlspecialchars($f['description']) ?></p>
                                        <?php endif; ?>
                                        <div class="flex items-center gap-4 text-sm text-gray-400">
                                            <span><i class="fas fa-calendar-alt mr-1"></i> <?= $f['date_emission'] ?? '-' ?></span>
                                            <span><i class="fas fa-hashtag mr-1"></i> Facture #<?= $f['id'] ?></span>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-2xl font-bold text-gray-800"><?= money($f['montant'] ?? 0) ?></p>
                                        <?php if (!($f['payee'] ?? false)): ?>
                                            <form method="POST" onsubmit="return confirm('Confirmez-vous le paiement de cette facture ?')">
                                                <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
                                                <input type="hidden" name="facture_id" value="<?= $f['id'] ?>">
                                                <button type="submit" class="mt-3 w-full bg-gradient-to-r from-green-600 to-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium hover:from-green-700 hover:to-green-800 transition shadow-md">
                                                    <i class="fas fa-credit-card mr-2"></i>Payer maintenant
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <div class="mt-3 text-sm text-green-600 flex items-center justify-between">
                                                <span><i class="fas fa-check-circle mr-1"></i> Facture acquittée</span>
                                                <a href="index.php?p=patient/telecharger_recu&id=<?= $f['id'] ?>" class="text-blue-600 hover:text-blue-700 text-xs flex items-center gap-1">
                                                    <i class="fas fa-download"></i> Télécharger reçu
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Informations de paiement -->
            <div class="mt-6 bg-gray-50 rounded-xl p-4 text-center text-sm text-gray-500">
                <i class="fas fa-lock mr-1 text-green-600"></i>
                Paiement sécurisé - Toutes les transactions sont cryptées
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