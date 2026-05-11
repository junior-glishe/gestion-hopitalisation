<!-- app/views/administrateur/gerer_personnel.php -->
<?php include __DIR__ . '/../partials/flash.php'; ?>
<?php
require_once __DIR__ . '/../../models/Utilisateur.php';
$titre = "Gérer personnel - MediTrace";
$current_page = $_GET['p'] ?? 'administrateur/dashboard';
$personnels = $personnels ?? [];
// Récupérer le personnel à modifier s'il y a un paramètre edit
$edit_id = $_GET['edit'] ?? null;
$edit_personnel = null;
if ($edit_id && !empty($personnels)) {
    foreach ($personnels as $p) {
        if ($p['id'] == $edit_id) {
            $edit_personnel = $p;
            break;
        }
    }
}

// Vérifier les comptes utilisateur pour chaque personnel
$utilisateur_model = new Utilisateur();
foreach ($personnels as &$p) {
    $user = null;
    if (!empty($p['email'])) {
        $user = $utilisateur_model->trouverParEmail($p['email']);
    }
    $p['has_account'] = $user !== null;
    $p['account_status'] = $user ? $user['statut'] : null;
}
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

    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }

    .modal-overlay.active {
        display: flex;
    }

    .modal-content {
        background: white;
        border-radius: 1rem;
        max-width: 500px;
        width: 90%;
        max-height: 90vh;
        overflow-y: auto;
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
                <i class="fas fa-users text-gray-400 text-xs"></i>
                <span class="text-gray-800 font-semibold">Gérer personnel</span>
                <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                <span class="text-gray-500">Membres de l'équipe</span>
            </div>

            <!-- Section Bienvenue -->
            <div class="bg-gradient-to-r from-green-700 to-green-600 rounded-2xl p-6 mb-8 text-white shadow-xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-10 -mt-10"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full -ml-10 -mb-10"></div>
                <div class="relative z-10">
                    <h1 class="text-2xl md:text-3xl font-bold">Gestion du personnel</h1>
                    <p class="text-green-100 mt-2">Ajoutez, modifiez ou supprimez les membres de votre équipe médicale</p>
                </div>
            </div>

            <div class="flex flex-col lg:flex-row lg:items-start gap-6">
                <!-- Formulaire d'ajout -->
                <div class="flex-1 min-w-0 bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-user-plus text-green-600"></i>
                            <?= $edit_personnel ? 'Modifier un membre' : 'Ajouter un membre' ?>
                        </h3>
                    </div>
                    <div class="p-5">
                        <form method="POST">
                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
                            <?php if ($edit_personnel): ?>
                                <input type="hidden" name="_edit_id" value="<?= $edit_personnel['id'] ?>">
                            <?php endif; ?>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-user mr-1 text-gray-400"></i>Nom *
                                    </label>
                                    <input type="text" name="nom" value="<?= htmlspecialchars($edit_personnel['nom'] ?? '') ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required>
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-user mr-1 text-gray-400"></i>Prénom *
                                    </label>
                                    <input type="text" name="prenom" value="<?= htmlspecialchars($edit_personnel['prenom'] ?? '') ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-briefcase mr-1 text-gray-400"></i>Fonction
                                    </label>
                                    <select name="fonction" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                        <option value="Médecin" <?= ($edit_personnel['fonction'] ?? '') == 'Médecin' ? 'selected' : '' ?>>Médecin</option>
                                        <option value="Infirmier" <?= ($edit_personnel['fonction'] ?? '') == 'Infirmier' ? 'selected' : '' ?>>Infirmier</option>
                                        <option value="Administrateur" <?= ($edit_personnel['fonction'] ?? '') == 'Administrateur' ? 'selected' : '' ?>>Administrateur</option>
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-building mr-1 text-gray-400"></i>Service
                                    </label>
                                    <input type="text" name="service" value="<?= htmlspecialchars($edit_personnel['service'] ?? '') ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Cardiologie, Pédiatrie...">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-envelope mr-1 text-gray-400"></i>Email *
                                    </label>
                                    <input type="email" name="email" value="<?= htmlspecialchars($edit_personnel['email'] ?? '') ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required>
                                    <p class="text-xs text-gray-500 mt-1">Requis pour la création du compte utilisateur</p>
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-phone mr-1 text-gray-400"></i>Téléphone
                                    </label>
                                    <input type="text" name="telephone" value="<?= htmlspecialchars($edit_personnel['telephone'] ?? '') ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-lock mr-1 text-gray-400"></i>Mot de passe <?= $edit_personnel ? '(laisser vide pour garder l\'actuel)' : '*' ?>
                                </label>
                                <input type="password" name="mot_de_passe" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" <?= $edit_personnel ? '' : 'required' ?>>
                                <p class="text-xs text-gray-500 mt-1">Minimum 6 caractères</p>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-lock mr-1 text-gray-400"></i>Confirmer le mot de passe <?= $edit_personnel ? '(laisser vide pour garder l\'actuel)' : '*' ?>
                                </label>
                                <input type="password" name="mot_de_passe_confirm" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" <?= $edit_personnel ? '' : 'required' ?>>
                            </div>

                            <div class="flex gap-3">
                                <button type="submit" class="flex-1 bg-gradient-to-r from-green-600 to-green-700 text-white py-2.5 px-4 rounded-lg font-medium hover:from-green-700 hover:to-green-800 transition shadow-md">
                                    <i class="fas fa-save mr-2"></i><?= $edit_personnel ? 'Mettre à jour' : 'Ajouter le personnel' ?>
                                </button>
                                <?php if ($edit_personnel): ?>
                                    <a href="index.php?p=administrateur/gerer_personnel" class="bg-gray-300 text-gray-700 py-2.5 px-4 rounded-lg font-medium hover:bg-gray-400 transition">
                                        <i class="fas fa-times mr-2"></i>Annuler
                                    </a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>

                <script>
                document.querySelector('form').addEventListener('submit', function(e) {
                    const password = document.querySelector('input[name="mot_de_passe"]').value;
                    const confirmPassword = document.querySelector('input[name="mot_de_passe_confirm"]').value;
                    
                    if (password && password !== confirmPassword) {
                        e.preventDefault();
                        alert('Les mots de passe ne correspondent pas.');
                        return false;
                    }
                    
                    if (password && password.length < 6) {
                        e.preventDefault();
                        alert('Le mot de passe doit contenir au moins 6 caractères.');
                        return false;
                    }
                });
                </script>
                    </div>
                </div>

                <!-- Liste du personnel -->
                <div class="flex-1 min-w-0 bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-list text-green-600"></i>
                            Personnel enregistré
                        </h3>
                        <span class="text-xs text-gray-500 bg-gray-200 px-2 py-1 rounded-full">
                            <i class="fas fa-users mr-1"></i><?= count($personnels ?? []) ?> membres
                        </span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-gray-600 font-medium"><i class="fas fa-hashtag mr-1"></i>ID</th>
                                    <th class="px-4 py-3 text-left text-gray-600 font-medium"><i class="fas fa-user mr-1"></i>Nom complet</th>
                                    <th class="px-4 py-3 text-left text-gray-600 font-medium"><i class="fas fa-briefcase mr-1"></i>Fonction</th>
                                    <th class="px-4 py-3 text-left text-gray-600 font-medium"><i class="fas fa-building mr-1"></i>Service</th>
                                    <th class="px-4 py-3 text-left text-gray-600 font-medium"><i class="fas fa-user-check mr-1"></i>Compte</th>
                                    <th class="px-4 py-3 text-center text-gray-600 font-medium"><i class="fas fa-cog mr-1"></i>Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php if (!empty($personnels)): ?>
                                    <?php foreach ($personnels as $p): ?>
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-4 py-3 font-medium text-gray-800">#<?= $p['id'] ?></td>
                                            <td class="px-4 py-3 font-medium text-gray-800"><?= htmlspecialchars($p['nom'] . ' ' . $p['prenom']) ?></td>
                                            <td class="px-4 py-3">
                                                <span class="px-2 py-1 rounded-full text-xs font-semibold <?= $p['fonction'] == 'Médecin' ? 'bg-blue-100 text-blue-700' : ($p['fonction'] == 'Infirmier' ? 'bg-green-100 text-green-700' : 'bg-purple-100 text-purple-700') ?>">
                                                    <i class="fas <?= $p['fonction'] == 'Médecin' ? 'fa-user-md' : ($p['fonction'] == 'Infirmier' ? 'fa-syringe' : 'fa-shield-alt') ?> mr-1"></i>
                                                    <?= htmlspecialchars($p['fonction']) ?>
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-gray-500"><?= htmlspecialchars($p['service'] ?? '-') ?></td>
                                            <td class="px-4 py-3">
                                                <?php if ($p['has_account']): ?>
                                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                        <i class="fas fa-check-circle mr-1"></i>Actif
                                                    </span>
                                                <?php else: ?>
                                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                                        <i class="fas fa-times-circle mr-1"></i>Aucun
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <div class="flex items-center justify-center gap-2">
                                                    <a href="index.php?p=administrateur/gerer_personnel&edit=<?= $p['id'] ?>" class="text-blue-500 hover:text-blue-700 transition" title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce membre du personnel ?')" style="display: inline;">
                                                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
                                                        <input type="hidden" name="_delete" value="<?= $p['id'] ?>">
                                                        <button type="submit" class="text-red-500 hover:text-red-700 transition" title="Supprimer">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-gray-400">
                                            <i class="fas fa-user-slash text-3xl mb-2 block"></i>
                                            Aucun personnel enregistré
                                            <p class="text-xs mt-1">Utilisez le formulaire à gauche pour ajouter des membres</p>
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