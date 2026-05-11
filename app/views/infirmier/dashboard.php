<!-- app/views/infirmier/dashboard.php -->
<?php include __DIR__ . '/../partials/flash.php'; ?>
<?php
$titre = "Dashboard Infirmier - MediTrace";
$current_page = $_GET['p'] ?? 'infirmier/dashboard';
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

    .chart-wrapper canvas {
        max-height: 180px;
        width: 100% !important;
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
            <!-- Fil d'Ariane -->
            <div class="flex items-center gap-2 text-sm mb-6">
                <i class="fas fa-chart-line text-gray-400 text-xs"></i>
                <span class="text-gray-800 font-semibold">Tableau de bord</span>
                <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                <span class="text-gray-500">Infirmier</span>
            </div>

            <!-- Section Bienvenue -->
            <div class="bg-gradient-to-r from-blue-700 to-blue-600 rounded-2xl p-5 mb-6 text-white shadow-xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-24 bg-white/10 rounded-full -mr-8 -mt-8"></div>
                <div class="absolute bottom-0 left-0 w-20 h-20 bg-white/10 rounded-full -ml-8 -mb-8"></div>
                <div class="relative z-10">
                    <h1 class="text-xl md:text-2xl font-bold">Bonjour, <?= htmlspecialchars($_SESSION['user']['nom'] ?? 'Infirmier') ?></h1>
                    <p class="text-blue-100 text-sm mt-1">Bienvenue sur votre espace infirmier</p>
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
                            <p class="text-xl font-bold text-gray-800"><?= number_format(count($constantes ?? [])) ?></p>
                            <p class="text-xs text-gray-500">Constantes</p>
                        </div>
                        <div class="w-9 h-9 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-heartbeat text-green-600 text-sm"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-xl p-3 shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xl font-bold text-gray-800"><?= number_format(count($soins ?? [])) ?></p>
                            <p class="text-xs text-gray-500">Soins</p>
                        </div>
                        <div class="w-9 h-9 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-syringe text-purple-600 text-sm"></i>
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

            <!-- Graphiques - Première ligne -->
            <div class="grid lg:grid-cols-2 gap-4 mb-6">
                <!-- Graphique en barres - Évolution des constantes -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden chart-card">
                    <div class="px-4 py-2 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 text-sm flex items-center gap-2">
                            <i class="fas fa-chart-bar text-blue-600"></i>
                            Évolution des températures
                        </h3>
                    </div>
                    <div class="p-3 chart-wrapper">
                        <canvas id="constantesChart" height="160"></canvas>
                    </div>
                </div>

                <!-- Graphique circulaire - Répartition des soins -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden chart-card">
                    <div class="px-4 py-2 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 text-sm flex items-center gap-2">
                            <i class="fas fa-chart-pie text-purple-600"></i>
                            Répartition des soins
                        </h3>
                    </div>
                    <div class="p-3 pie-chart-wrapper">
                        <canvas id="soinsChart" height="150" width="150"></canvas>
                    </div>
                </div>
            </div>

            <!-- Graphiques - Deuxième ligne -->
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

                <!-- Graphique circulaire - Activité globale -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden chart-card">
                    <div class="px-4 py-2 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 text-sm flex items-center gap-2">
                            <i class="fas fa-chart-simple text-green-600"></i>
                            Activité globale
                        </h3>
                    </div>
                    <div class="p-3 pie-chart-wrapper">
                        <canvas id="activiteChart" height="150" width="150"></canvas>
                    </div>
                </div>
            </div>

            <!-- Dernières activités -->
            <div class="grid lg:grid-cols-2 gap-4">
                <!-- Dernières constantes -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-4 py-2 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 text-sm flex items-center gap-2">
                            <i class="fas fa-heartbeat text-green-600"></i>
                            Dernières constantes
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 py-2 text-left">Patient</th>
                                    <th class="px-3 py-2 text-left">Temp</th>
                                    <th class="px-3 py-2 text-left">Tension</th>
                                    <th class="px-3 py-2 text-left">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach (array_slice($constantes ?? [], 0, 4) as $v): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-3 py-2 font-medium"><?= htmlspecialchars(substr(($v['patient_nom'] ?? '') . ' ' . ($v['patient_prenom'] ?? ''), 0, 20)) ?></td>
                                        <td class="px-3 py-2"><?= $v['temperature'] ?? '-' ?>°C</td>
                                        <td class="px-3 py-2"><?= ($v['tension_systole'] ?? '-') . '/' . ($v['tension_diastole'] ?? '-') ?></td>
                                        <td class="px-3 py-2 text-gray-500 text-xs"><?= $v['date_mesure'] ?? '-' ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Dernières urgences -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-4 py-2 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800 text-sm flex items-center gap-2">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                            Dernières urgences
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 py-2 text-left">Patient</th>
                                    <th class="px-3 py-2 text-left">Niveau</th>
                                    <th class="px-3 py-2 text-left">Description</th>
                                    <th class="px-3 py-2 text-left">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach (array_slice($urgences ?? [], 0, 4) as $u): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-3 py-2 font-medium"><?= htmlspecialchars(substr(($u['patient_nom'] ?? '') . ' ' . ($u['patient_prenom'] ?? ''), 0, 20)) ?></td>
                                        <td class="px-3 py-2">
                                            <span class="px-1.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                <?= htmlspecialchars($u['niveau'] ?? 'Urgent') ?>
                                            </span>
                                        </td>
                                        <td class="px-3 py-2"><?= htmlspecialchars(substr($u['description'] ?? '', 0, 25)) ?></td>
                                        <td class="px-3 py-2 text-gray-500 text-xs"><?= $u['cree_le'] ?? '-' ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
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
    // Préparer les données PHP pour JavaScript
    const constantesData = <?= json_encode(array_slice($constantes ?? [], 0, 7)) ?>;
    const soinsData = <?= json_encode($soins ?? []) ?>;
    const urgencesData = <?= json_encode($urgences ?? []) ?>;

    // 1. Graphique en barres - Évolution des températures
    (function() {
        const ctx = document.getElementById('constantesChart');
        if (!ctx) return;

        const tempsByDate = {};
        constantesData.forEach(c => {
            if (c.date_mesure && c.temperature) {
                const date = c.date_mesure;
                if (!tempsByDate[date]) {
                    tempsByDate[date] = {
                        sum: 0,
                        count: 0
                    };
                }
                tempsByDate[date].sum += parseFloat(c.temperature);
                tempsByDate[date].count++;
            }
        });

        const labels = Object.keys(tempsByDate).slice(-5);
        const avgTemps = labels.map(date => (tempsByDate[date].sum / tempsByDate[date].count).toFixed(1));

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Température (°C)',
                    data: avgTemps,
                    backgroundColor: 'rgba(34, 197, 94, 0.7)',
                    borderColor: 'rgb(22, 163, 74)',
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
                    },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => `${ctx.raw} °C`
                        }
                    }
                },
                scales: {
                    y: {
                        min: 35,
                        max: 40,
                        ticks: {
                            font: {
                                size: 9
                            }
                        },
                        title: {
                            display: false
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

    // 2. Graphique circulaire - Répartition des soins
    (function() {
        const ctx = document.getElementById('soinsChart');
        if (!ctx) return;

        const soinsByType = {};
        soinsData.forEach(s => {
            if (s.type_soin) {
                const type = s.type_soin;
                soinsByType[type] = (soinsByType[type] || 0) + 1;
            }
        });

        const labels = Object.keys(soinsByType);
        const counts = Object.values(soinsByType);
        const colors = ['#3b82f6', '#ef4444', '#22c55e', '#f59e0b', '#8b5cf6', '#ec4899', '#06b6d4'];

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
                    },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => `${ctx.label}: ${ctx.raw}`
                        }
                    }
                }
            }
        });
    })();

    // 3. Graphique en barres - Niveaux d'urgence
    (function() {
        const ctx = document.getElementById('urgencesChart');
        if (!ctx) return;

        const urgenceLevels = {
            faible: 0,
            moyen: 0,
            eleve: 0,
            critique: 0
        };
        urgencesData.forEach(u => {
            if (u.niveau && urgenceLevels[u.niveau] !== undefined) {
                urgenceLevels[u.niveau]++;
            }
        });

        const labels = ['Faible', 'Moyen', 'Élevé', 'Critique'];
        const counts = [urgenceLevels.faible, urgenceLevels.moyen, urgenceLevels.eleve, urgenceLevels.critique];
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
                    },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => `${ctx.raw} urgences`
                        }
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
                        },
                        title: {
                            display: false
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

    // 4. Graphique circulaire - Activité globale
    (function() {
        const ctx = document.getElementById('activiteChart');
        if (!ctx) return;

        const totalPatients = <?= (int)($patients ?? 0) ?>;
        const totalSoins = <?= (int)($soins ?? 0) ?>;
        const totalUrgences = <?= (int)($urgences ?? 0) ?>;

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Patients', 'Soins', 'Urgences'],
                datasets: [{
                    data: [totalPatients, totalSoins, totalUrgences],
                    backgroundColor: ['#3b82f6', '#22c55e', '#ef4444'],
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
                    },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => `${ctx.label}: ${ctx.raw}`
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