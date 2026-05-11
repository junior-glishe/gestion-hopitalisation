<!-- app/views/administrateur/gerer_acces.php -->
<?php include __DIR__ . '/../partials/flash.php'; ?>
<?php
$titre = "Gérer les accès - MediTrace";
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
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5);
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
    .table-wrapper {
        overflow-x: auto;
    }
    table {
        width: 100%;
        font-size: 0.875rem;
    }
    table th {
        background: #f8fafc;
        padding: 0.75rem 1rem;
        text-align: left;
        font-weight: 600;
        color: #1e293b;
        border-bottom: 1px solid #e2e8f0;
    }
    table td {
        padding: 0.75rem 1rem;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
    }
    table tr:hover td {
        background: #fafbfc;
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
                <i class="fas fa-circle mr-1 text-[8px]"></i> Administration
            </p>

            <a href="index.php?p=administrateur/gerer_acces" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'administrateur/gerer_acces' ? 'active' : '' ?>">
                <i class="fas fa-lock w-5"></i>
                <span>Gérer accès</span>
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
            <div class="flex items-center gap-2 text-sm mb-6">
                <i class="fas fa-lock text-gray-400 text-xs"></i>
                <span class="text-gray-800 font-semibold">Gérer les accès</span>
                <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                <span class="text-gray-500">Utilisateurs et droits</span>
            </div>

            <div class="bg-gradient-to-r from-indigo-700 to-indigo-600 rounded-2xl p-6 mb-8 text-white shadow-xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-10 -mt-10"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full -ml-10 -mb-10"></div>
                <div class="relative z-10">
                    <h1 class="text-2xl md:text-3xl font-bold">Gestion des accès</h1>
                    <p class="text-indigo-100 mt-2">Créez, modifiez ou supprimez les comptes utilisateurs</p>
                </div>
            </div>

            <div class="grid lg:grid-cols-2 gap-6">
                <!-- Formulaire création -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-user-plus text-indigo-600"></i>
                            Créer un compte
                        </h3>
                    </div>
                    <div class="p-5">
                        <form method="POST">
                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
                            <input type="hidden" name="creer" value="1">
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-user mr-1 text-gray-400"></i>Nom complet *
                                </label>
                                <input type="text" name="nom" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Jean DUPONT" required>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-envelope mr-1 text-gray-400"></i>Email *
                                </label>
                                <input type="email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="jean@hopital.com" required>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-lock mr-1 text-gray-400"></i>Mot de passe *
                                </label>
                                <input type="password" name="password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="••••••••" required>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-tag mr-1 text-gray-400"></i>Rôle *
                                </label>
                                <select name="role" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                                    <option value="patient">Patient</option>
                                    <option value="medecin">Médecin</option>
                                    <option value="infirmier">Infirmier</option>
                                    <option value="administrateur">Administrateur</option>
                                </select>
                            </div>

                            <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-indigo-700 text-white py-2.5 px-4 rounded-lg font-medium hover:from-indigo-700 hover:to-indigo-800 transition shadow-md">
                                <i class="fas fa-save mr-2"></i>Créer le compte
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Liste des utilisateurs -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-list text-indigo-600"></i>
                            Utilisateurs du système
                        </h3>
                        <span class="text-xs text-gray-500 bg-gray-200 px-2 py-1 rounded-full">
                            <i class="fas fa-users mr-1"></i><?= count($utilisateurs ?? []) ?> utilisateur(s)
                        </span>
                    </div>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th><i class="fas fa-hashtag mr-1"></i>ID</th>
                                    <th><i class="fas fa-user mr-1"></i>Nom</th>
                                    <th><i class="fas fa-envelope mr-1"></i>Email</th>
                                    <th><i class="fas fa-tag mr-1"></i>Rôle</th>
                                    <th><i class="fas fa-circle mr-1"></i>Statut</th>
                                    <th class="text-center"><i class="fas fa-cog mr-1"></i>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($utilisateurs ?? [] as $u): ?>
                                    <tr>
                                        <td class="font-medium">#<?= $u['id'] ?></td>
                                        <td><?= htmlspecialchars($u['nom']) ?></td>
                                        <td class="text-gray-500"><?= htmlspecialchars($u['email']) ?></td>
                                        <td>
                                            <span class="px-2 py-1 rounded-full text-xs font-semibold 
                                                <?= $u['role'] == 'administrateur' ? 'bg-purple-100 text-purple-700' : 
                                                   ($u['role'] == 'medecin' ? 'bg-blue-100 text-blue-700' : 
                                                   ($u['role'] == 'infirmier' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700')) ?>">
                                                <?= ucfirst($u['role']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="px-2 py-1 rounded-full text-xs font-semibold <?= ($u['statut'] ?? 'actif') == 'actif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                                                <?= ($u['statut'] ?? 'actif') == 'actif' ? 'Actif' : 'Inactif' ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <button onclick='openModal(<?= $u['id'] ?>, "<?= htmlspecialchars($u['nom']) ?>", "<?= $u['role'] ?>", "<?= $u['statut'] ?? 'actif' ?>")' 
                                                    class="text-blue-500 hover:text-blue-700 transition" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button onclick='openPasswordModal(<?= $u['id'] ?>, "<?= htmlspecialchars($u['nom']) ?>")' 
                                                    class="text-yellow-500 hover:text-yellow-700 transition" title="Réinitialiser mot de passe">
                                                    <i class="fas fa-key"></i>
                                                </button>
                                                <form method="POST" onsubmit="return confirm('Supprimer définitivement cet utilisateur ?')" style="display: inline;">
                                                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
                                                    <input type="hidden" name="supprimer" value="1">
                                                    <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                                    <button type="submit" class="text-red-500 hover:text-red-700 transition" title="Supprimer">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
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
            </div>
        </footer>
    </main>
</div>

<!-- Modal Modification -->
<div id="editModal" class="modal-overlay">
    <div class="modal-content">
        <div class="px-5 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
            <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                <i class="fas fa-edit text-indigo-600"></i>
                Modifier l'utilisateur
            </h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-5">
            <form id="editForm" method="POST">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
                <input type="hidden" name="modifier" value="1">
                <input type="hidden" id="edit_user_id" name="user_id">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-user mr-1 text-gray-400"></i>Utilisateur
                    </label>
                    <input type="text" id="edit_nom" class="w-full px-3 py-2 bg-gray-100 border border-gray-200 rounded-lg" readonly>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-tag mr-1 text-gray-400"></i>Rôle
                    </label>
                    <select name="role" id="edit_role" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="patient">Patient</option>
                        <option value="medecin">Médecin</option>
                        <option value="infirmier">Infirmier</option>
                        <option value="administrateur">Administrateur</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-circle mr-1 text-gray-400"></i>Statut
                    </label>
                    <select name="statut" id="edit_statut" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="actif">Actif</option>
                        <option value="inactif">Inactif</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-indigo-700 text-white py-2.5 px-4 rounded-lg font-medium hover:from-indigo-700 hover:to-indigo-800 transition shadow-md">
                    <i class="fas fa-save mr-2"></i>Enregistrer les modifications
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Modal Réinitialisation Mot de Passe -->
<div id="passwordModal" class="modal-overlay">
    <div class="modal-content">
        <div class="px-5 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
            <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                <i class="fas fa-key text-yellow-600"></i>
                Réinitialiser le mot de passe
            </h3>
            <button onclick="closePasswordModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-5">
            <form id="passwordForm" method="POST">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
                <input type="hidden" name="reset_password" value="1">
                <input type="hidden" id="pwd_user_id" name="user_id">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-user mr-1 text-gray-400"></i>Utilisateur
                    </label>
                    <input type="text" id="pwd_nom" class="w-full px-3 py-2 bg-gray-100 border border-gray-200 rounded-lg" readonly>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-lock mr-1 text-gray-400"></i>Nouveau mot de passe
                    </label>
                    <input type="text" name="new_password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" value="password123">
                    <p class="text-xs text-gray-400 mt-1">Mot de passe par défaut: password123</p>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-yellow-600 to-yellow-700 text-white py-2.5 px-4 rounded-lg font-medium hover:from-yellow-700 hover:to-yellow-800 transition shadow-md">
                    <i class="fas fa-sync-alt mr-2"></i>Réinitialiser le mot de passe
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function openModal(id, nom, role, statut) {
        document.getElementById('edit_user_id').value = id;
        document.getElementById('edit_nom').value = nom;
        document.getElementById('edit_role').value = role;
        document.getElementById('edit_statut').value = statut || 'actif';
        document.getElementById('editModal').classList.add('active');
    }
    
    function closeModal() {
        document.getElementById('editModal').classList.remove('active');
    }
    
    function openPasswordModal(id, nom) {
        document.getElementById('pwd_user_id').value = id;
        document.getElementById('pwd_nom').value = nom;
        document.getElementById('passwordModal').classList.add('active');
    }
    
    function closePasswordModal() {
        document.getElementById('passwordModal').classList.remove('active');
    }
    
    // Fermer le modal en cliquant en dehors
    document.getElementById('editModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });
    document.getElementById('passwordModal').addEventListener('click', function(e) {
        if (e.target === this) closePasswordModal();
    });
</script>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
