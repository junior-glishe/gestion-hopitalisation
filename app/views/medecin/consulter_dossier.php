<!-- app/views/medecin/consulter_dossier.php -->
<?php include __DIR__ . '/../partials/flash.php'; ?>
<?php
$titre = "Consulter dossier - MediTrace";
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
                <i class="fas fa-folder-open text-gray-400 text-xs"></i>
                <span class="text-gray-800 font-semibold">Consulter dossier</span>
                <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                <span class="text-gray-500">Patient</span>
            </div>

            <div class="bg-gradient-to-r from-teal-700 to-teal-600 rounded-2xl p-5 mb-6 text-white shadow-xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-24 bg-white/10 rounded-full -mr-8 -mt-8"></div>
                <div class="absolute bottom-0 left-0 w-20 h-20 bg-white/10 rounded-full -ml-8 -mb-8"></div>
                <div class="relative z-10">
                    <h1 class="text-xl md:text-2xl font-bold">Dossier médical</h1>
                    <p class="text-teal-100 text-sm mt-1">Consultez l'historique complet d'un patient</p>
                </div>
            </div>

            <!-- Sélection patient -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden mb-6">
                <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                    <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-search text-teal-600"></i>
                        Sélectionner un patient
                    </h3>
                </div>
                <div class="p-5">
                    <form method="GET" class="flex flex-col sm:flex-row gap-4">
                        <input type="hidden" name="p" value="medecin/consulter_dossier">
                        <select name="id" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500" onchange="this.form.submit()">
                            <option value="">-- Choisir un patient --</option>
                            <?php foreach ($patients ?? [] as $p): ?>
                                <option value="<?= $p['id'] ?>" <?= (isset($_GET['id']) && $_GET['id'] == $p['id']) ? 'selected' : '' ?>>
                                    #<?= $p['id'] ?> - <?= htmlspecialchars($p['nom'] . ' ' . $p['prenom']) ?> - <?= htmlspecialchars($p['telephone'] ?? '-') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </div>
            </div>

            <?php if (!empty($patient ?? null)): ?>
                <!-- Informations patient -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden mb-6">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-white">
                        <div class="flex items-center justify-between flex-wrap gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-teal-100 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-user-injured text-teal-700 text-xl"></i>
                                </div>
                                <div>
                                    <h2 class="text-xl font-bold text-gray-800">
                                        <?= htmlspecialchars(($patient['nom'] ?? '') . ' ' . ($patient['prenom'] ?? '')) ?>
                                    </h2>
                                    <p class="text-sm text-gray-500">
                                        <i class="fas fa-envelope mr-1"></i> <?= htmlspecialchars($patient['email'] ?? '-') ?>
                                        <span class="mx-2">•</span>
                                        <i class="fas fa-phone mr-1"></i> <?= htmlspecialchars($patient['telephone'] ?? '-') ?>
                                    </p>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">
                                    <i class="fas fa-tint mr-1"></i> Groupe: <?= htmlspecialchars($patient['groupe_sanguin'] ?? 'Non renseigné') ?>
                                </span>
                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                                    <i class="fas fa-venus-mars mr-1"></i> <?= ($patient['sexe'] ?? 'M') == 'M' ? 'Masculin' : 'Féminin' ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <?php if (!empty($patient['adresse'])): ?>
                        <div class="px-5 py-3 bg-gray-50 border-t border-gray-100">
                            <i class="fas fa-home text-gray-400 mr-2"></i> <?= htmlspecialchars($patient['adresse']) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Grille des données médicales -->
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
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <p class="font-medium text-gray-800"><?= htmlspecialchars($c['diagnostic'] ?? 'Sans diagnostic') ?></p>
                                                <?php if (!empty($c['type_diagnostic'])): ?>
                                                    <p class="text-xs text-gray-500 mt-1">
                                                        <i class="fas fa-tag mr-1"></i> <?= htmlspecialchars($c['type_diagnostic']) ?>
                                                    </p>
                                                <?php endif; ?>
                                            </div>
                                            <span class="text-xs text-gray-500"><?= $c['date_consultation'] ?? '-' ?></span>
                                        </div>
                                        <?php if (!empty($c['notes'])): ?>
                                            <p class="text-sm text-gray-500 mt-2 bg-gray-50 p-2 rounded"><?= htmlspecialchars(substr($c['notes'], 0, 100)) ?></p>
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
                                                    <i class="fas fa-calendar-day mr-1"></i> Demandé le: <?= $e['date_demande'] ?? '-' ?>
                                                </p>
                                            </div>
                                            <span class="px-2 py-1 rounded-full text-xs font-semibold <?= ($e['statut'] ?? 'en_attente') == 'termine' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' ?>">
                                                <?= htmlspecialchars($e['statut'] ?? 'en_attente') ?>
                                            </span>
                                        </div>
                                        <?php if (!empty($e['resultat'])): ?>
                                            <p class="text-sm text-gray-600 mt-2 bg-gray-50 p-2 rounded"><?= htmlspecialchars(substr($e['resultat'], 0, 100)) ?></p>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Ordonnances -->
                    <div class="bg-white rounded-xl shadow-md overflow-hidden medical-card">
                        <div class="px-5 py-3 border-b border-gray-100 bg-gray-50">
                            <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                                <i class="fas fa-prescription-bottle text-green-600"></i>
                                Ordonnances
                                <span class="ml-2 text-xs text-gray-500 bg-gray-200 px-2 py-0.5 rounded-full"><?= count($ordonnances ?? []) ?></span>
                            </h3>
                        </div>
                        <div class="divide-y divide-gray-100 max-h-80 overflow-y-auto">
                            <?php if (empty($ordonnances)): ?>
                                <div class="p-6 text-center text-gray-400">
                                    <i class="fas fa-prescription-bottle text-2xl mb-2 block"></i>
                                    Aucune ordonnance
                                </div>
                            <?php else: ?>
                                <?php foreach ($ordonnances as $o): ?>
                                    <div class="p-4 hover:bg-gray-50">
                                        <div class="flex justify-between items-start">
                                            <span class="text-xs text-gray-500"><?= $o['date_emission'] ?? '-' ?></span>
                                        </div>
                                        <pre class="text-sm text-gray-700 mt-2 whitespace-pre-wrap font-sans bg-gray-50 p-2 rounded"><?= htmlspecialchars($o['contenu'] ?? '') ?></pre>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Constantes vitales -->
                    <div class="bg-white rounded-xl shadow-md overflow-hidden medical-card">
                        <div class="px-5 py-3 border-b border-gray-100 bg-gray-50">
                            <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                                <i class="fas fa-heartbeat text-red-600"></i>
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
                                        <p class="text-xs text-gray-500 mb-2"><?= $v['date_mesure'] ?? '-' ?></p>
                                        <div class="grid grid-cols-4 gap-2 text-center">
                                            <div class="bg-blue-50 rounded p-2">
                                                <p class="text-xs text-gray-500">Temp</p>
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
                                            <div class="bg-purple-50 rounded p-2">
                                                <p class="text-xs text-gray-500">Saturation</p>
                                                <p class="font-semibold text-gray-800"><?= $v['saturation'] ?? '-' ?>%</p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="bg-white rounded-xl shadow-md p-8 text-center text-gray-400">
                    <i class="fas fa-user-search text-4xl mb-3 block"></i>
                    <p>Sélectionnez un patient pour consulter son dossier médical</p>
                </div>
            <?php endif; ?>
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