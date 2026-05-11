<!-- app/views/infirmier/soins_surveillance.php -->
<?php include __DIR__ . '/../partials/flash.php'; ?>
<?php
$titre = "Soins et surveillance - MediTrace";
$current_page = $_GET['p'] ?? 'infirmier/dashboard';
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
                <p class="text-sm font-semibold text-gray-800"><?= htmlspecialchars($_SESSION['user']['nom'] ?? 'Infirmier') ?></p>
                <span class="inline-block mt-1 px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">
                    <i class="fas fa-syringe text-xs mr-1"></i>Infirmier
                </span>
            </div>
        </div>

        <nav class="p-4">
            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Menu principal
            </p>

            <a href="index.php?p=infirmier/dashboard" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'infirmier/dashboard' ? 'active' : '' ?>">
                <i class="fas fa-chart-line w-5"></i>
                <span>Tableau de bord</span>
            </a>

            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 mt-5 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Gestion des patients
            </p>

            <a href="index.php?p=infirmier/accueillir_patient" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'infirmier/accueillir_patient' ? 'active' : '' ?>">
                <i class="fas fa-door-open w-5"></i>
                <span>Accueillir patient</span>
            </a>

            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 mt-5 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Soins & Surveillance
            </p>

            <a href="index.php?p=infirmier/constantes_vitales" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'infirmier/constantes_vitales' ? 'active' : '' ?>">
                <i class="fas fa-heartbeat w-5"></i>
                <span>Constantes vitales</span>
            </a>

            <a href="index.php?p=infirmier/soins_surveillance" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'infirmier/soins_surveillance' ? 'active' : '' ?>">
                <i class="fas fa-syringe w-5"></i>
                <span>Soins & surveillance</span>
            </a>

            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 mt-5 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Urgences
            </p>

            <a href="index.php?p=infirmier/signalement_urgence" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'infirmier/signalement_urgence' ? 'active' : '' ?>">
                <i class="fas fa-ambulance w-5"></i>
                <span>Signalement urgence</span>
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
                <i class="fas fa-syringe text-gray-400 text-xs"></i>
                <span class="text-gray-800 font-semibold">Soins et surveillance</span>
                <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                <span class="text-gray-500">Nouveau soin</span>
            </div>

            <div class="bg-gradient-to-r from-purple-700 to-purple-600 rounded-2xl p-6 mb-8 text-white shadow-xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-10 -mt-10"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full -ml-10 -mb-10"></div>
                <div class="relative z-10">
                    <h1 class="text-2xl md:text-3xl font-bold">Soins et surveillance</h1>
                    <p class="text-purple-100 mt-2">Enregistrement des soins administrés aux patients</p>
                </div>
            </div>

            <div class="grid lg:grid-cols-2 gap-6">
                <!-- Formulaire -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-plus-circle text-purple-600"></i>
                            Nouveau soin
                        </h3>
                    </div>
                    <div class="p-5">
                        <form method="POST">
                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf_token ?? '') ?>">

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-user mr-1 text-gray-400"></i>Patient *
                                </label>
                                <select name="patient" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                                    <option value="">Sélectionner un patient</option>
                                    <?php foreach ($patients ?? [] as $p): ?>
                                        <option value="<?= $p['id'] ?>">#<?= $p['id'] ?> - <?= htmlspecialchars($p['nom'] . ' ' . $p['prenom']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-bandage mr-1 text-gray-400"></i>Type de soin *
                                </label>
                                <input type="text" name="type_soin" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="Pansement, Injection, Perfusion..." required>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-align-left mr-1 text-gray-400"></i>Description
                                </label>
                                <textarea name="description" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="Détails du soin..."></textarea>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-calendar-day mr-1 text-gray-400"></i>Date
                                    </label>
                                    <input type="date" name="date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-clock mr-1 text-gray-400"></i>Heure
                                    </label>
                                    <input type="time" name="heure" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-notes-medical mr-1 text-gray-400"></i>Observation
                                </label>
                                <textarea name="observation" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="Observations après le soin..."></textarea>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-calendar-week mr-1 text-gray-400"></i>Prochain soin
                                    </label>
                                    <input type="date" name="prochain_soin" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-clock mr-1 text-gray-400"></i>Heure
                                    </label>
                                    <input type="time" name="prochain_heure" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                </div>
                            </div>

                            <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-purple-700 text-white py-2.5 px-4 rounded-lg font-medium hover:from-purple-700 hover:to-purple-800 transition shadow-md">
                                <i class="fas fa-save mr-2"></i>Enregistrer le soin
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Liste des soins -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-list text-purple-600"></i>
                            Historique des soins
                        </h3>
                        <span class="text-xs text-gray-500 bg-gray-200 px-2 py-1 rounded-full">
                            <i class="fas fa-syringe mr-1"></i><?= count($soins ?? []) ?> soins
                        </span>
                    </div>
                    <div class="overflow-x-auto max-h-[500px] overflow-y-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 sticky top-0">
                                <tr>
                                    <th class="px-4 py-2 text-left">Patient</th>
                                    <th class="px-4 py-2 text-left">Type de soin</th>
                                    <th class="px-4 py-2 text-left">Observation</th>
                                    <th class="px-4 py-2 text-left">Date</th>
                                <th class="px-4 py-3 text-left text-gray-600 font-medium"><i class="fas fa-cog mr-1"></i>Actions</th></tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach ($soins ?? [] as $s): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2 font-medium"><?= htmlspecialchars($s['patient_nom'] . ' ' . $s['patient_prenom']) ?></td>
                                        <td class="px-4 py-2">
                                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">
                                                <?= htmlspecialchars($s['type_soin']) ?>
                                            </span>
                                        </td>
                                        <td class="px-4 py-2"><?= htmlspecialchars(substr($s['observation'] ?? '', 0, 30)) ?></td>
                                        <td class="px-4 py-2 text-gray-500"><?= $s['date_soin'] ?? '-' ?></td>
                                    <td class="px-4 py-3 whitespace-nowrap"><div class="flex gap-2"><a href="index.php?p=infirmier/soins_surveillance&edit=<?= (int)($s['id']) ?>" class="px-2 py-1 text-xs rounded bg-blue-50 text-blue-600 hover:bg-blue-100" title="Modifier"><i class="fas fa-edit"></i></a><form method="POST" class="inline" onsubmit="return confirm('Confirmer la suppression ?');"><input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf_token ?? $_SESSION['csrf_token'] ?? '') ?>"><input type="hidden" name="_delete" value="<?= (int)($s['id']) ?>"><button type="submit" class="px-2 py-1 text-xs rounded bg-red-50 text-red-600 hover:bg-red-100" title="Supprimer"><i class="fas fa-trash"></i></button></form></div></td></tr>
                                <?php endforeach; ?>
                                <?php if (empty($soins)): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td colspan="5" class="px-4 py-8 text-center text-gray-400">
                                            <i class="fas fa-syringe text-3xl mb-2 block"></i>
                                            Aucun soin enregistré
                                            <p class="text-xs mt-1">Utilisez le formulaire pour ajouter des soins</p>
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