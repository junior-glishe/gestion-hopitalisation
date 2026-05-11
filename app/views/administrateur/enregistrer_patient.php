<!-- app/views/administrateur/enregistrer_patient.php -->
<?php include __DIR__ . '/../partials/flash.php'; ?>
<?php
$titre = "Enregistrer patient - MediTrace";
ob_start();
$edit = $edit ?? null;
?>

<style>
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

            <a href="index.php?p=administrateur/dashboard" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1">
                <i class="fas fa-chart-line w-5"></i>
                <span>Tableau de bord</span>
            </a>

            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 mt-5 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Gestion des patients
            </p>

            <a href="index.php?p=administrateur/enregistrer_patient" class="sidebar-item active flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1">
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

    <main class="flex-1">
        <div class="max-w-7xl mx-auto px-6 py-8">
            <div class="flex items-center gap-2 text-sm mb-6">
                <i class="fas fa-user-plus text-gray-400 text-xs"></i>
                <span class="text-gray-800 font-semibold">Enregistrer patient</span>
                <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                <span class="text-gray-500">Nouveau patient</span>
            </div>

            <div class="flex flex-col lg:flex-row gap-6">
                <!-- Formulaire -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-user-plus text-green-600"></i>
                            Nouveau patient
                        </h3>
                    </div>
                    <div class="p-5">
                        <form method="POST">
                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf_token ?? $_SESSION['csrf_token'] ?? '') ?>">
                            <?php if ($edit): ?>
                                <input type="hidden" name="_edit_id" value="<?= $edit['id'] ?>">
                            <?php endif; ?>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-user mr-1 text-gray-400"></i>Nom *
                                    </label>
                                    <input type="text" name="nom" value="<?= htmlspecialchars($edit['nom'] ?? '') ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-user mr-1 text-gray-400"></i>Prénom *
                                    </label>
                                    <input type="text" name="prenom" value="<?= htmlspecialchars($edit['prenom'] ?? '') ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-calendar-alt mr-1 text-gray-400"></i>Date naissance
                                    </label>
                                    <input type="date" name="date_naissance" value="<?= htmlspecialchars($edit['date_naissance'] ?? '') ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-venus-mars mr-1 text-gray-400"></i>Sexe
                                    </label>
                                    <select name="sexe" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                        <option value="M" <?= ($edit['sexe'] ?? 'M') == 'M' ? 'selected' : '' ?>>Masculin</option>
                                        <option value="F" <?= ($edit['sexe'] ?? 'M') == 'F' ? 'selected' : '' ?>>Féminin</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-envelope mr-1 text-gray-400"></i>Email
                                    </label>
                                    <input type="email" name="email" value="<?= htmlspecialchars($edit['email'] ?? '') ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-phone mr-1 text-gray-400"></i>Téléphone
                                    </label>
                                    <input type="text" name="telephone" value="<?= htmlspecialchars($edit['telephone'] ?? '') ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-home mr-1 text-gray-400"></i>Adresse
                                </label>
                                <input type="text" name="adresse" value="<?= htmlspecialchars($edit['adresse'] ?? '') ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-phone-square-alt mr-1 text-gray-400"></i>Contact d'urgence
                                </label>
                                <input type="text" name="contact_urgence" value="<?= htmlspecialchars($edit['contact_urgence'] ?? '') ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Nom et téléphone">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-tint mr-1 text-gray-400"></i>Groupe sanguin
                                    </label>
                                    <input type="text" name="groupe_sanguin" value="<?= htmlspecialchars($edit['groupe_sanguin'] ?? '') ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="A+, O-, B+...">
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-shield-alt mr-1 text-gray-400"></i>Assurance
                                    </label>
                                    <input type="text" name="assurance" value="<?= htmlspecialchars($edit['assurance'] ?? '') ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                </div>
                            </div>

                            <button type="submit" class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white py-2 px-4 rounded-lg font-medium hover:from-green-700 hover:to-green-800 transition shadow-md">
                                <i class="fas fa-save mr-2"></i><?= $edit ? 'Mettre à jour le patient' : 'Enregistrer le patient' ?>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Liste des patients -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-list text-green-600"></i>
                            Patients enregistrés
                        </h3>
                        <span class="text-xs text-gray-500 bg-gray-200 px-2 py-1 rounded-full">
                            <i class="fas fa-users mr-1"></i><?= count($patients ?? []) ?> patients
                        </span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-gray-600 font-medium"><i class="fas fa-hashtag mr-1"></i>ID</th>
                                    <th class="px-4 py-3 text-left text-gray-600 font-medium"><i class="fas fa-user mr-1"></i>Patient</th>
                                    <th class="px-4 py-3 text-left text-gray-600 font-medium"><i class="fas fa-envelope mr-1"></i>Email</th>
                                    <th class="px-4 py-3 text-left text-gray-600 font-medium"><i class="fas fa-phone mr-1"></i>Téléphone</th>
                                    <th class="px-4 py-3 text-left text-gray-600 font-medium"><i class="fas fa-cog mr-1"></i>Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach (($patients ?? []) as $p): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 font-medium text-gray-800">#<?= $p['id'] ?></td>
                                        <td class="px-4 py-3"><?= htmlspecialchars($p['nom'] . ' ' . $p['prenom']) ?></td>
                                        <td class="px-4 py-3 text-gray-500"><?= htmlspecialchars($p['email'] ?? '-') ?></td>
                                        <td class="px-4 py-3 text-gray-500"><?= htmlspecialchars($p['telephone'] ?? '-') ?></td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="flex gap-2"><a href="index.php?p=administrateur/enregistrer_patient&edit=<?= (int)($p['id']) ?>" class="px-2 py-1 text-xs rounded bg-blue-50 text-blue-600 hover:bg-blue-100" title="Modifier"><i class="fas fa-edit"></i> Modifier</a>
                                                <form method="POST" class="inline" onsubmit="return confirm('Confirmer la suppression ?');"><input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf_token ?? $_SESSION['csrf_token'] ?? '') ?>"><input type="hidden" name="_delete" value="<?= (int)($p['id']) ?>"><button type="submit" class="px-2 py-1 text-xs rounded bg-red-50 text-red-600 hover:bg-red-100" title="Supprimer"><i class="fas fa-trash"></i> Supprimer</button></form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($patients)): ?>
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-gray-400">
                                            <i class="fas fa-user-slash text-2xl mb-1 block"></i>
                                            Aucun patient enregistré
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