<!-- app/views/medecin/dashboard.php -->
<?php include __DIR__ . '/../partials/flash.php'; ?>
<?php
$titre = "Dashboard Médecin - MediTrace";
$current_page = $_GET['p'] ?? 'medecin/dashboard';
ob_start();
?>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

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

    .stat-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.15);
    }

    .chart-card {
        transition: all 0.3s ease;
    }

    .chart-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .chart-wrapper {
        max-height: 220px;
    }

    .pie-chart-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .pie-chart-wrapper canvas {
        max-width: 180px !important;
        max-height: 180px !important;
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
            <!-- Fil d'Ariane -->
            <div class="flex items-center gap-2 text-sm mb-6">
                <i class="fas fa-chart-line text-gray-400 text-xs"></i>
                <span class="text-gray-800 font-semibold">Tableau de bord</span>
                <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                <span class="text-gray-500">Médecin</span>
            </div>

            <!-- Section Bienvenue -->
            <div class="bg-gradient-to-r from-blue-700 to-blue-600 rounded-2xl p-5 mb-6 text-white shadow-xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-24 bg-white/10 rounded-full -mr-8 -mt-8"></div>
                <div class="absolute bottom-0 left-0 w-20 h-20 bg-white/10 rounded-full -ml-8 -mb-8"></div>
                <div class="relative z-10">
                    <h1 class="text-xl md:text-2xl font-bold">Bonjour, Dr <?= htmlspecialchars($_SESSION['user']['nom'] ?? 'Médecin') ?></h1>
                    <p class="text-blue-100 text-sm mt-1">Bienvenue sur votre espace médecin</p>
                </div>
            </div>

            <!-- Cartes de statistiques -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
                <div class="stat-card bg-white rounded-xl p-3 shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xl font-bold text-gray-800"><?= number_format(count($patients ?? [])) ?></p>
                            <p class="text-xs text-gray-500">Patients</p>
                        </div>
                        <div class="w-9 h-9 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-users text-blue-600 text-sm"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-xl p-3 shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xl font-bold text-gray-800"><?= number_format(count($consultations ?? [])) ?></p>
                            <p class="text-xs text-gray-500">Consultations</p>
                        </div>
                        <div class="w-9 h-9 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-stethoscope text-green-600 text-sm"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-xl p-3 shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xl font-bold text-gray-800"><?= number_format(count($rdvs ?? [])) ?></p>
                            <p class="text-xs text-gray-500">Rendez-vous</p>
                        </div>
                        <div class="w-9 h-9 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar-check text-purple-600 text-sm"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-xl p-3 shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xl font-bold text-gray-800"><?= number_format(count($urgences ?? [])) ?></p>
                            <p class="text-xs text-gray-500">Urgences</p>
                        </div>
                        <div class="w-9 h-9 bg-red-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-ambulance text-red-600 text-sm"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Graphiques -->
            <div class="grid lg:grid-cols-2 gap-4 mb-6">
                <!-- Graphique en barres - Consultations par mois -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden chart-card">
                    <div class="px-4 py-2 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 text-sm flex items-center gap-2">
                            <i class="fas fa-chart-bar text-blue-600"></i>
                            Consultations par mois
                        </h3>
                    </div>
                    <div class="p-3 chart-wrapper">
                        <canvas id="consultationsChart" height="160"></canvas>
                    </div>
                </div>

                <!-- Graphique circulaire - Répartition des diagnostics -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden chart-card">
                    <div class="px-4 py-2 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 text-sm flex items-center gap-2">
                            <i class="fas fa-chart-pie text-green-600"></i>
                            Types de diagnostics
                        </h3>
                    </div>
                    <div class="p-3 pie-chart-wrapper">
                        <canvas id="diagnosticsChart" height="150" width="150"></canvas>
                    </div>
                </div>
            </div>

            <!-- Deuxième ligne de graphiques -->
            <div class="grid lg:grid-cols-2 gap-4 mb-6">
                <!-- Graphique en barres - Niveaux d'urgence -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden chart-card">
                    <div class="px-4 py-2 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 text-sm flex items-center gap-2">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                            Urgences par niveau
                        </h3>
                    </div>
                    <div class="p-3 chart-wrapper">
                        <canvas id="urgencesChart" height="160"></canvas>
                    </div>
                </div>

                <!-- Graphique circulaire - Rendez-vous par statut -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden chart-card">
                    <div class="px-4 py-2 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 text-sm flex items-center gap-2">
                            <i class="fas fa-calendar-alt text-purple-600"></i>
                            Activité médicale
                        </h3>
                    </div>
                    <div class="p-3 pie-chart-wrapper">
                        <canvas id="activiteChart" height="150" width="150"></canvas>
                    </div>
                </div>
            </div>

            <!-- Derniers rendez-vous et urgences -->
            <div class="grid lg:grid-cols-2 gap-4">
                <!-- Prochains rendez-vous -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-4 py-2 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 text-sm flex items-center gap-2">
                            <i class="fas fa-calendar-check text-blue-600"></i>
                            Prochains rendez-vous
                        </h3>
                    </div>
                    <div class="divide-y divide-gray-100">
                        <?php if (empty($rdvs)): ?>
                            <div class="p-6 text-center text-gray-400">
                                <i class="fas fa-calendar-times text-2xl mb-2 block"></i>
                                Aucun rendez-vous programmé
                            </div>
                        <?php else: ?>
                            <?php foreach (array_slice($rdvs, 0, 4) as $r): ?>
                                <div class="flex items-center justify-between p-3 hover:bg-gray-50">
                                    <div>
                                        <p class="font-medium text-gray-800 text-sm"><?= htmlspecialchars($r['patient_nom'] . ' ' . ($r['patient_prenom'] ?? '')) ?></p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            <i class="fas fa-calendar-day mr-1"></i> <?= $r['date_rdv'] ?? '-' ?>
                                        </p>
                                    </div>
                                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                                        <i class="fas fa-clock mr-1"></i><?= $r['heure'] ?? '08:00' ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Dernières urgences -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-4 py-2 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 text-sm flex items-center gap-2">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                            Urgences en cours
                        </h3>
                    </div>
                    <div class="divide-y divide-gray-100">
                        <?php if (empty($urgences)): ?>
                            <div class="p-6 text-center text-gray-400">
                                <i class="fas fa-check-circle text-2xl mb-2 block text-green-500"></i>
                                Aucune urgence
                            </div>
                        <?php else: ?>
                            <?php foreach (array_slice($urgences, 0, 4) as $u): ?>
                                <div class="flex items-center justify-between p-3 hover:bg-red-50">
                                    <div>
                                        <p class="font-medium text-gray-800 text-sm"><?= htmlspecialchars($u['patient_nom'] . ' ' . ($u['patient_prenom'] ?? '')) ?></p>
                                        <p class="text-xs text-red-600 mt-1">
                                            <i class="fas fa-thermometer-half mr-1"></i> Niveau: <?= htmlspecialchars($u['niveau'] ?? 'Urgent') ?>
                                        </p>
                                    </div>
                                    <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">
                                        <i class="fas fa-ambulance mr-1"></i>URGENT
                                    </span>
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

<script>
    // Données PHP pour JavaScript
    const consultationsData = <?= json_encode($consultations ?? []) ?>;
    const urgencesData = <?= json_encode($urgences ?? []) ?>;

    // 1. Graphique - Consultations par mois
    (function() {
        const ctx = document.getElementById('consultationsChart');
        if (!ctx) return;

        const mois = {
            1: 'Jan',
            2: 'Fév',
            3: 'Mar',
            4: 'Avr',
            5: 'Mai',
            6: 'Juin',
            7: 'Juil',
            8: 'Aoû',
            9: 'Sep',
            10: 'Oct',
            11: 'Nov',
            12: 'Déc'
        };
        const consultationsParMois = {};

        consultationsData.forEach(c => {
            if (c.date_consultation) {
                const date = new Date(c.date_consultation);
                const moisNum = date.getMonth() + 1;
                consultationsParMois[moisNum] = (consultationsParMois[moisNum] || 0) + 1;
            }
        });

        const labels = Object.keys(consultationsParMois).sort().map(m => mois[m]);
        const counts = Object.keys(consultationsParMois).sort().map(m => consultationsParMois[m]);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Consultations',
                    data: counts,
                    backgroundColor: 'rgba(59, 130, 246, 0.7)',
                    borderColor: 'rgb(37, 99, 235)',
                    borderWidth: 1,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            boxWidth: 10,
                            font: {
                                size: 10
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: {
                                size: 9
                            }
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 9
                            }
                        }
                    }
                }
            }
        });
    })();

    // 2. Graphique - Types de diagnostics
    (function() {
        const ctx = document.getElementById('diagnosticsChart');
        if (!ctx) return;

        const diagTypes = {};
        consultationsData.forEach(c => {
            if (c.type_diagnostic) {
                const type = c.type_diagnostic;
                diagTypes[type] = (diagTypes[type] || 0) + 1;
            }
        });

        const labels = Object.keys(diagTypes);
        const counts = Object.values(diagTypes);
        const colors = ['#3b82f6', '#ef4444', '#22c55e', '#f59e0b', '#8b5cf6', '#ec4899'];

        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    data: counts,
                    backgroundColor: colors.slice(0, labels.length),
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 8,
                            font: {
                                size: 9
                            }
                        }
                    }
                }
            }
        });
    })();

    // 3. Graphique - Urgences par niveau
    (function() {
        const ctx = document.getElementById('urgencesChart');
        if (!ctx) return;

        const niveaux = {
            faible: 0,
            moyen: 0,
            eleve: 0,
            critique: 0
        };
        urgencesData.forEach(u => {
            if (u.niveau && niveaux[u.niveau] !== undefined) niveaux[u.niveau]++;
        });

        const labels = ['Faible', 'Moyen', 'Élevé', 'Critique'];
        const counts = [niveaux.faible, niveaux.moyen, niveaux.eleve, niveaux.critique];
        const colors = ['#22c55e', '#f59e0b', '#ef4444', '#dc2626'];

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    data: counts,
                    backgroundColor: colors,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        stepSize: 1,
                        ticks: {
                            font: {
                                size: 9
                            }
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 9
                            }
                        }
                    }
                }
            }
        });
    })();

    // 4. Graphique - Activité médicale
    (function() {
        const ctx = document.getElementById('activiteChart');
        if (!ctx) return;

        const totalPatients = <?= (int)($patients ?? 0) ?>;
        const totalConsultations = <?= (int)($consultations ?? 0) ?>;
        const totalRendezVous = <?= (int)($rdvs ?? 0) ?>;

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Patients', 'Consultations', 'Rendez-vous'],
                datasets: [{
                    data: [totalPatients, totalConsultations, totalRendezVous],
                    backgroundColor: ['#3b82f6', '#22c55e', '#8b5cf6'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 8,
                            font: {
                                size: 9
                            }
                        }
                    }
                }
            }
        });
    })();
</script>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>