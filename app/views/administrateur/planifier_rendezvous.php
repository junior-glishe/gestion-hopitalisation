<!-- app/views/administrateur/planifier_rendezvous.php -->
<?php include __DIR__ . '/../partials/flash.php'; ?>
<?php
$titre = "Planifier rendez-vous - MediTrace";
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
                <i class="fas fa-calendar-alt text-gray-400 text-xs"></i>
                <span class="text-gray-800 font-semibold">Planifier rendez-vous</span>
                <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                <span class="text-gray-500">Nouveau rendez-vous</span>
            </div>

            <!-- Section Bienvenue -->
            <div class="bg-gradient-to-r from-green-700 to-green-600 rounded-2xl p-6 mb-8 text-white shadow-xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-10 -mt-10"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full -ml-10 -mb-10"></div>
                <div class="relative z-10">
                    <h1 class="text-2xl md:text-3xl font-bold">Planification des rendez-vous</h1>
                    <p class="text-green-100 mt-2">Organisez les consultations entre patients et médecins</p>
                </div>
            </div>

            <div class="grid lg:grid-cols-2 gap-6">
                <!-- Formulaire -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-plus-circle text-green-600"></i>
                            Nouveau rendez-vous
                        </h3>
                    </div>
                    <div class="p-5">
                        <form method="POST">
                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf_token ?? $_SESSION['csrf_token'] ?? '') ?>">
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-user mr-1 text-gray-400"></i>Patient *
                                </label>
                                <select name="patient" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required>
                                    <option value="">Sélectionner un patient</option>
                                    <?php foreach ($patients ?? [] as $p): ?>
                                        <option value="<?= $p['id'] ?>">#<?= $p['id'] ?> - <?= htmlspecialchars($p['nom'] . ' ' . $p['prenom']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-user-md mr-1 text-gray-400"></i>Médecin
                                </label>
                                <select name="medecin" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                    <option value="">Sélectionner un médecin</option>
                                    <?php foreach ($medecins ?? [] as $m): ?>
                                        <option value="<?= $m['id'] ?>">Dr <?= htmlspecialchars($m['nom'] . ' ' . $m['prenom']) ?> - <?= htmlspecialchars($m['service'] ?? '') ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-calendar-day mr-1 text-gray-400"></i>Date *
                                    </label>
                                    <input type="date" name="date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required>
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-clock mr-1 text-gray-400"></i>Heure
                                    </label>
                                    <input type="time" name="heure" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-stethoscope mr-1 text-gray-400"></i>Motif
                                </label>
                                <textarea name="motif" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Consultation générale, suivi, urgence..."></textarea>
                            </div>

                            <button type="submit" class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white py-2.5 px-4 rounded-lg font-medium hover:from-green-700 hover:to-green-800 transition shadow-md">
                                <i class="fas fa-save mr-2"></i>Planifier le rendez-vous
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Liste des rendez-vous -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-list text-green-600"></i>
                            Rendez-vous programmés
                        </h3>
                        <span class="text-xs text-gray-500 bg-gray-200 px-2 py-1 rounded-full">
                            <i class="fas fa-calendar-alt mr-1"></i><?= count($rdvs ?? []) ?> rendez-vous
                        </span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-gray-600 font-medium"><i class="fas fa-user mr-1"></i>Patient</th>
                                    <th class="px-4 py-3 text-left text-gray-600 font-medium"><i class="fas fa-user-md mr-1"></i>Médecin</th>
                                    <th class="px-4 py-3 text-left text-gray-600 font-medium"><i class="fas fa-calendar mr-1"></i>Date</th>
                                    <th class="px-4 py-3 text-left text-gray-600 font-medium"><i class="fas fa-stethoscope mr-1"></i>Motif</th>
                                <th class="px-4 py-3 text-left text-gray-600 font-medium"><i class="fas fa-cog mr-1"></i>Actions</th></tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php if (!empty($rdvs)): ?>
                                    <?php foreach ($rdvs as $r): ?>
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-4 py-3 font-medium text-gray-800">
                                                <?= htmlspecialchars(($r['patient_nom'] ?? '') . ' ' . ($r['patient_prenom'] ?? '')) ?>
                                            </td>
                                            <td class="px-4 py-3">
                                                <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs">
                                                    <i class="fas fa-user-md mr-1"></i>
                                                    Dr <?= htmlspecialchars(($r['medecin_nom'] ?? '') . ' ' . ($r['medecin_prenom'] ?? '')) ?>
                                                </span>
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="flex items-center gap-1">
                                                    <i class="fas fa-calendar-day text-gray-400 text-xs"></i>
                                                    <?= isset($r['date_rdv']) ? date('d/m/Y', strtotime($r['date_rdv'])) : '-' ?>
                                                    <?php if (!empty($r['heure'])): ?>
                                                        <span class="text-gray-400 ml-1"><?= date('H:i', strtotime($r['heure'])) ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-gray-500 max-w-xs truncate">
                                                <?= htmlspecialchars(substr($r['motif'] ?? '', 0, 50)) ?>
                                            </td>
                                        <td class="px-4 py-3 whitespace-nowrap"><div class="flex gap-2"><a href="index.php?p=administrateur/planifier_rendezvous&edit=<?= (int)($r['id']) ?>" class="px-2 py-1 text-xs rounded bg-blue-50 text-blue-600 hover:bg-blue-100" title="Modifier"><i class="fas fa-edit"></i></a><form method="POST" class="inline" onsubmit="return confirm('Confirmer la suppression ?');"><input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf_token ?? $_SESSION['csrf_token'] ?? '') ?>"><input type="hidden" name="_delete" value="<?= (int)($r['id']) ?>"><button type="submit" class="px-2 py-1 text-xs rounded bg-red-50 text-red-600 hover:bg-red-100" title="Supprimer"><i class="fas fa-trash"></i></button></form></div></td></tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-gray-400">
                                            <i class="fas fa-calendar-times text-3xl mb-2 block"></i>
                                            Aucun rendez-vous programmé
                                            <p class="text-xs mt-1">Utilisez le formulaire à gauche pour en créer un</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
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