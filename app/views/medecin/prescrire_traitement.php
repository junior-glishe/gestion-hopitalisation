<!-- app/views/medecin/prescrire_traitement.php -->
<?php include __DIR__ . '/../partials/flash.php'; ?>
<?php
$titre = "Prescrire traitement - MediTrace";
$current_page = $_GET['p'] ?? 'medecin/dashboard';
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
                <p class="text-sm font-semibold text-gray-800"><?= htmlspecialchars($_SESSION['user']['nom'] ?? 'Médecin') ?></p>
                <span class="inline-block mt-1 px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">
                    <i class="fas fa-user-md text-xs mr-1"></i>Médecin
                </span>
            </div>
        </div>

        <nav class="p-4">
            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Menu principal
            </p>

            <a href="index.php?p=medecin/dashboard" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'medecin/dashboard' ? 'active' : '' ?>">
                <i class="fas fa-chart-line w-5"></i>
                <span>Tableau de bord</span>
            </a>

            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 mt-5 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Dossiers patients
            </p>

            <a href="index.php?p=medecin/consulter_dossier" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'medecin/consulter_dossier' ? 'active' : '' ?>">
                <i class="fas fa-folder-open w-5"></i>
                <span>Consulter dossier</span>
            </a>

            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 mt-5 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Consultations
            </p>

            <a href="index.php?p=medecin/poser_diagnostic" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'medecin/poser_diagnostic' ? 'active' : '' ?>">
                <i class="fas fa-stethoscope w-5"></i>
                <span>Poser diagnostic</span>
            </a>

            <a href="index.php?p=medecin/prescrire_traitement" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'medecin/prescrire_traitement' ? 'active' : '' ?>">
                <i class="fas fa-prescription-bottle w-5"></i>
                <span>Prescrire traitement</span>
            </a>

            <a href="index.php?p=medecin/demander_examens" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'medecin/demander_examens' ? 'active' : '' ?>">
                <i class="fas fa-flask w-5"></i>
                <span>Demander examens</span>
            </a>

            <a href="index.php?p=medecin/interpreter_ecg" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'medecin/interpreter_ecg' ? 'active' : '' ?>">
                <i class="fas fa-heartbeat w-5"></i>
                <span>Interpréter ECG</span>
            </a>

            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3 mt-5 px-3">
                <i class="fas fa-circle mr-1 text-[8px]"></i> Hospitalisation
            </p>

            <a href="index.php?p=medecin/planifier_hospitalisation" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'medecin/planifier_hospitalisation' ? 'active' : '' ?>">
                <i class="fas fa-procedures w-5"></i>
                <span>Planifier hospitalisation</span>
            </a>

            <a href="index.php?p=medecin/autoriser_sortie" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 mb-1 <?= $current_page == 'medecin/autoriser_sortie' ? 'active' : '' ?>">
                <i class="fas fa-sign-out-alt w-5"></i>
                <span>Autoriser sortie</span>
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
                <i class="fas fa-prescription-bottle text-gray-400 text-xs"></i>
                <span class="text-gray-800 font-semibold">Prescrire traitement</span>
                <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                <span class="text-gray-500">Nouvelle ordonnance</span>
            </div>

            <div class="bg-gradient-to-r from-green-700 to-green-600 rounded-2xl p-5 mb-6 text-white shadow-xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-24 bg-white/10 rounded-full -mr-8 -mt-8"></div>
                <div class="absolute bottom-0 left-0 w-20 h-20 bg-white/10 rounded-full -ml-8 -mb-8"></div>
                <div class="relative z-10">
                    <h1 class="text-xl md:text-2xl font-bold">Prescription médicale</h1>
                    <p class="text-green-100 text-sm mt-1">Établir une ordonnance pour un patient</p>
                </div>
            </div>

            <div class="grid lg:grid-cols-2 gap-6">
                <!-- Formulaire -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-plus-circle text-green-600"></i>
                            Nouvelle ordonnance
                        </h3>
                    </div>
                    <div class="p-5">
                        <form method="POST">
                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf_token ?? '') ?>">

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
                                    <i class="fas fa-capsules mr-1 text-gray-400"></i>Médicament *
                                </label>
                                <input type="text" name="medicament1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Nom du médicament" required>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-clock mr-1 text-gray-400"></i>Posologie
                                    </label>
                                    <input type="text" name="posologie1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Ex: 2 comprimés par jour">
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-route mr-1 text-gray-400"></i>Voie
                                    </label>
                                    <input type="text" name="voie1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Orale, IV, IM">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-hourglass-half mr-1 text-gray-400"></i>Durée
                                </label>
                                <input type="text" name="duree1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Ex: 7 jours, à vie">
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-file-alt mr-1 text-gray-400"></i>Instructions
                                </label>
                                <textarea name="instructions" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Instructions particulières, prises avec repas, etc."></textarea>
                            </div>

                            <button type="submit" class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white py-2.5 px-4 rounded-lg font-medium hover:from-green-700 hover:to-green-800 transition shadow-md">
                                <i class="fas fa-save mr-2"></i>Générer l'ordonnance
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Liste des ordonnances -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-list text-green-600"></i>
                            Ordonnances récentes
                        </h3>
                        <span class="text-xs text-gray-500 bg-gray-200 px-2 py-1 rounded-full">
                            <i class="fas fa-prescription-bottle mr-1"></i><?= count($ordonnances ?? []) ?> ordonnance(s)
                        </span>
                    </div>
                    <div class="divide-y divide-gray-100 max-h-96 overflow-y-auto">
                        <?php if (empty($ordonnances)): ?>
                            <div class="p-8 text-center text-gray-400">
                                <i class="fas fa-prescription-bottle text-3xl mb-2 block"></i>
                                Aucune ordonnance enregistrée
                            </div>
                        <?php else: ?>
                            <?php foreach ($ordonnances as $o): ?>
                                <div class="p-4 hover:bg-gray-50">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <p class="font-medium text-gray-800"><?= htmlspecialchars($o['patient_nom'] . ' ' . ($o['patient_prenom'] ?? '')) ?></p>
                                            <p class="text-xs text-gray-400 mt-1">
                                                <i class="fas fa-calendar-day mr-1"></i> <?= $o['date_emission'] ?? '-' ?>
                                            </p>
                                        </div>
                                        <button onclick="this.nextElementSibling.classList.toggle('hidden')" class="text-blue-600 text-sm">
                                            <i class="fas fa-eye"></i> Voir
                                        </button>
                                    </div>
                                    <div class="hidden mt-3 bg-gray-50 p-3 rounded-lg">
                                        <pre class="whitespace-pre-wrap font-sans text-sm text-gray-700"><?= htmlspecialchars($o['contenu'] ?? '') ?></pre>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <footer class="bg-white border-t border-gray-100 mt-6 py-4">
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