<?php $pageTitle = 'Poser diagnostic';
$pageSubtitle = 'Chaque ajout est sauvegardé puis visible ci-dessous.'; ?><?php require_once __DIR__ . '/../../helpers.php';
                                                                            $pageTitle = $pageTitle ?? '';
                                                                            $pageSubtitle = $pageSubtitle ?? '';
                                                                            ob_start(); ?>
<div class='grid lg:grid-cols-[420px_1fr] gap-6'>
    <div class='card p-5'>
        <?php $csrf_token = $csrf_token ?? $_SESSION['csrf_token'] ?? ''; ?>
        <form method='POST' class='space-y-4'><input type='hidden' name='_csrf' value='<?= e($csrf_token) ?>'><select class='input' name='patient' required>
                <option value=''>Patient</option><?php foreach ($patients ?? [] as $p): ?><option value='<?= e($p['id']) ?>'>#<?= e($p['id']) ?> - <?= e($p['nom'] . ' ' . $p['prenom']) ?></option><?php endforeach; ?>
            </select><input class='input' name='type_diagnostic' placeholder='Type diagnostic'><textarea class='input' name='diagnostic' placeholder='Diagnostic' required></textarea><textarea class='input' name='notes' placeholder='Observations'></textarea><button class='btn btn-primary w-full'>Enregistrer</button></form>
    </div>
    <div class='card overflow-hidden'>
        <div class='p-4 border-b font-bold'>Données enregistrées</div>
        <div class='overflow-x-auto'>
            <table class='table'>
                <tr>
                    <th>Patient</th>
                    <th>Type</th>
                    <th>Diagnostic</th>
                    <th>Date</th>
                </tr><?php foreach ($consultations ?? [] as $c): ?><tr>
                        <td><?= e($c['patient_nom'] . ' ' . $c['patient_prenom']) ?></td>
                        <td><?= e($c['type_diagnostic']) ?></td>
                        <td><?= e($c['diagnostic']) ?></td>
                        <td><?= e($c['date_consultation']) ?></td>
                    </tr><?php endforeach; ?>
            </table>
        </div>
    </div>
</div>
<?php $pageContent = ob_get_clean();
require __DIR__ . '/../partials/shell.php'; ?>