<!-- app/views/patient/demander_sortie.php -->
<?php include __DIR__ . '/../partials/flash.php'; ?>
<?php
$titre = "Demander sortie - MediTrace";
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
                <i class="fas fa-door-open text-gray-400 text-xs"></i>
                <span class="text-gray-800 font-semibold">Demander sortie</span>
                <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                <span class="text-gray-500">Nouvelle demande</span>
            </div>

            <div class="bg-gradient-to-r from-orange-700 to-orange-600 rounded-2xl p-6 mb-8 text-white shadow-xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-10 -mt-10"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full -ml-10 -mb-10"></div>
                <div class="relative z-10">
                    <h1 class="text-2xl md:text-3xl font-bold">Demande de sortie</h1>
                    <p class="text-orange-100 mt-2">Formulaire de demande de sortie d'hospitalisation</p>
                </div>
            </div>

            <div class="grid lg:grid-cols-2 gap-6">
                <!-- Formulaire -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-plus-circle text-orange-600"></i>
                            Nouvelle demande
                        </h3>
                    </div>
                    <div class="p-5">
                        <form method="POST">
                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf_token ?? '') ?>">

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-calendar-alt mr-1 text-gray-400"></i>Date de sortie souhaitée *
                                </label>
                                <input type="date" name="date_sortie" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-comment mr-1 text-gray-400"></i>Motif de la sortie *
                                </label>
                                <textarea name="motif" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" placeholder="Raison de la demande de sortie..." required></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-home mr-1 text-gray-400"></i>Adresse de sortie
                                </label>
                                <input type="text" name="adresse_sortie" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" placeholder="Votre adresse après la sortie">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-truck mr-1 text-gray-400"></i>Transport
                                    </label>
                                    <select name="transport" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                                        <option value="Personnel">Personnel</option>
                                        <option value="Ambulance">Ambulance</option>
                                        <option value="Famille">Famille</option>
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-user mr-1 text-gray-400"></i>Nom du contact
                                    </label>
                                    <input type="text" name="contact_nom" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" placeholder="Personne à contacter">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-phone mr-1 text-gray-400"></i>Téléphone du contact
                                </label>
                                <input type="tel" name="contact_tel" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" placeholder="Numéro de téléphone">
                            </div>

                            <button type="submit" class="w-full bg-gradient-to-r from-orange-600 to-orange-700 text-white py-2.5 px-4 rounded-lg font-medium hover:from-orange-700 hover:to-orange-800 transition shadow-md">
                                <i class="fas fa-paper-plane mr-2"></i>Envoyer la demande
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Liste des demandes de sortie -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-list text-orange-600"></i>
                            Mes demandes de sortie
                        </h3>
                        <span class="text-xs text-gray-500 bg-gray-200 px-2 py-1 rounded-full">
                            <i class="fas fa-door-open mr-1"></i><?= count($sorties ?? []) ?> demande(s)
                        </span>
                    </div>
                    <div class="divide-y divide-gray-100 max-h-96 overflow-y-auto">
                        <?php if (empty($sorties)): ?>
                            <div class="p-8 text-center text-gray-400">
                                <i class="fas fa-door-closed text-3xl mb-2 block"></i>
                                Aucune demande de sortie
                            </div>
                        <?php else: ?>
                            <?php foreach ($sorties as $s): ?>
                                <div class="p-4 hover:bg-gray-50">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <p class="font-medium text-gray-800">
                                                <i class="fas fa-calendar-day text-orange-500 mr-1"></i>
                                                Sortie prévue: <?= $s['date_sortie'] ?? '-' ?>
                                            </p>
                                            <p class="text-sm text-gray-600 mt-1"><?= htmlspecialchars(substr($s['motif'] ?? '', 0, 80)) ?>...</p>
                                            <div class="flex items-center gap-3 mt-2 text-xs text-gray-400">
                                                <span><i class="fas fa-truck mr-1"></i> <?= $s['transport'] ?? 'Personnel' ?></span>
                                                <?php if (!empty($s['contact_nom'])): ?>
                                                    <span><i class="fas fa-user mr-1"></i> <?= htmlspecialchars($s['contact_nom']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div>
                                            <?php if (($s['statut'] ?? 'en_attente') == 'approuve'): ?>
                                                <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                                                    <i class="fas fa-check-circle mr-1"></i>Approuvée
                                                </span>
                                            <?php elseif (($s['statut'] ?? 'en_attente') == 'refuse'): ?>
                                                <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">
                                                    <i class="fas fa-times-circle mr-1"></i>Refusée
                                                </span>
                                            <?php else: ?>
                                                <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">
                                                    <i class="fas fa-clock mr-1"></i>En attente
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <p class="text-xs text-gray-400 mt-2">
                                        <i class="fas fa-calendar-alt mr-1"></i> Demandée le: <?= $s['cree_le'] ?? '-' ?>
                                    </p>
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