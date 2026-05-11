<?php
// app/helpers.php

require_once __DIR__ . '/../vendor/tcpdf/tcpdf.php';

// Échapper les caractères HTML
function e($string)
{
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

// Formater les montants en FCFA
function money($amount)
{
    return number_format($amount ?? 0, 0, ',', ' ') . ' FCFA';
}

// Badge de statut
function badge($text, $color = 'blue')
{
    $colors = [
        'green' => 'bg-green-100 text-green-700',
        'red' => 'bg-red-100 text-red-700',
        'yellow' => 'bg-yellow-100 text-yellow-700',
        'blue' => 'bg-blue-100 text-blue-700',
        'purple' => 'bg-purple-100 text-purple-700'
    ];
    $class = $colors[$color] ?? $colors['blue'];
    return '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ' . $class . '">' . e($text) . '</span>';
}

// Générer un PDF d'ordonnance
function generatePrescriptionPDF($ordonnance, $patient, $medecin)
{
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

    // Configuration du PDF
    $pdf->SetCreator('MediTrace');
    $pdf->SetAuthor('MediTrace - Système Hospitalier');
    $pdf->SetTitle('Ordonnance #' . $ordonnance['id']);
    $pdf->SetSubject('Ordonnance médicale');

    // Supprimer les en-têtes et pieds de page par défaut
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);

    // Ajouter une page
    $pdf->AddPage();

    // Contenu de l'ordonnance
    $html = '
    <style>
        .header { text-align: center; margin-bottom: 30px; }
        .title { font-size: 24px; font-weight: bold; color: #0d6b4e; margin-bottom: 10px; }
        .subtitle { font-size: 14px; color: #666; }
        .info-section { margin: 20px 0; }
        .info-title { font-weight: bold; font-size: 12px; color: #333; margin-bottom: 5px; }
        .info-content { font-size: 11px; color: #555; }
        .prescription-content { margin: 30px 0; padding: 15px; border: 1px solid #ddd; background: #f9f9f9; }
        .footer { text-align: center; margin-top: 40px; font-size: 10px; color: #999; }
        .signature { margin-top: 40px; text-align: right; }
    </style>

    <div class="header">
        <div class="title">MediTrace</div>
        <div class="subtitle">Système de Gestion Hospitalière</div>
        <div class="subtitle">Ordonnance Médicale</div>
    </div>

    <div class="info-section">
        <div class="info-title">PATIENT</div>
        <div class="info-content">Nom: ' . e($patient['nom'] ?? '') . ' ' . e($patient['prenom'] ?? '') . '</div>
        <div class="info-content">Date de naissance: ' . e($patient['date_naissance'] ?? '') . '</div>
        <div class="info-content">Téléphone: ' . e($patient['telephone'] ?? '') . '</div>
    </div>

    <div class="info-section">
        <div class="info-title">MÉDECIN PRESCRIPTEUR</div>
        <div class="info-content">Dr. ' . e($medecin['nom'] ?? '') . ' ' . e($medecin['prenom'] ?? '') . '</div>
        <div class="info-content">Spécialité: ' . e($medecin['fonction'] ?? '') . '</div>
    </div>

    <div class="info-section">
        <div class="info-title">DATE D\'ÉMISSION</div>
        <div class="info-content">' . e($ordonnance['date_emission'] ?? '') . '</div>
    </div>

    <div class="prescription-content">
        <strong>PRESCRIPTION:</strong><br><br>
        ' . nl2br(e($ordonnance['contenu'] ?? '')) . '
    </div>

    <div class="signature">
        <div style="border-top: 1px solid #000; width: 200px; margin-left: auto; padding-top: 5px; font-size: 11px;">
            Signature du médecin
        </div>
    </div>

    <div class="footer">
        Ordonnance générée automatiquement par MediTrace<br>
        Date: ' . date('d/m/Y H:i') . '
    </div>
    ';

    $pdf->writeHTML($html, true, false, true, false, '');

    // Générer le PDF
    $filename = 'ordonnance_' . $ordonnance['id'] . '.pdf';
    $pdf->Output($filename, 'D'); // 'D' pour download
    exit();
}

// Générer un PDF de reçu de paiement
function generateReceiptPDF($facture, $patient, $paiement = null)
{
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

    // Configuration du PDF
    $pdf->SetCreator('MediTrace');
    $pdf->SetAuthor('MediTrace - Système Hospitalier');
    $pdf->SetTitle('Reçu de paiement #' . $facture['id']);
    $pdf->SetSubject('Reçu de paiement');

    // Supprimer les en-têtes et pieds de page par défaut
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);

    // Ajouter une page
    $pdf->AddPage();

    // Contenu du reçu
    $html = '
    <style>
        .header { text-align: center; margin-bottom: 30px; }
        .title { font-size: 24px; font-weight: bold; color: #0d6b4e; margin-bottom: 10px; }
        .subtitle { font-size: 14px; color: #666; }
        .info-section { margin: 20px 0; }
        .info-title { font-weight: bold; font-size: 12px; color: #333; margin-bottom: 5px; }
        .info-content { font-size: 11px; color: #555; }
        .amount-section { margin: 30px 0; padding: 20px; border: 2px solid #0d6b4e; background: #f0f9f0; text-align: center; }
        .amount { font-size: 24px; font-weight: bold; color: #0d6b4e; }
        .footer { text-align: center; margin-top: 40px; font-size: 10px; color: #999; }
        .status { margin: 20px 0; text-align: center; }
        .paid { color: #22c55e; font-weight: bold; }
    </style>

    <div class="header">
        <div class="title">MediTrace</div>
        <div class="subtitle">Système de Gestion Hospitalière</div>
        <div class="subtitle">Reçu de Paiement</div>
    </div>

    <div class="info-section">
        <div class="info-title">PATIENT</div>
        <div class="info-content">Nom: ' . e($patient['nom'] ?? '') . ' ' . e($patient['prenom'] ?? '') . '</div>
        <div class="info-content">Téléphone: ' . e($patient['telephone'] ?? '') . '</div>
    </div>

    <div class="info-section">
        <div class="info-title">FACTURE</div>
        <div class="info-content">Numéro: #' . e($facture['id']) . '</div>
        <div class="info-content">Type de prestation: ' . e($facture['type_prestation'] ?? '') . '</div>
        <div class="info-content">Date d\'émission: ' . e($facture['date_emission'] ?? '') . '</div>
        ' . (!empty($facture['description']) ? '<div class="info-content">Description: ' . e($facture['description']) . '</div>' : '') . '
    </div>

    <div class="amount-section">
        <div class="amount">' . money($facture['montant'] ?? 0) . '</div>
        <div style="margin-top: 10px; font-size: 14px;">Montant total</div>
    </div>

    <div class="status">
        <div class="paid">
            <i style="font-size: 16px;">✓</i> PAIEMENT CONFIRMÉ
        </div>
        <div style="margin-top: 10px; font-size: 12px; color: #666;">
            Date de paiement: ' . e($paiement['date_paiement'] ?? date('Y-m-d H:i:s')) . '
        </div>
    </div>

    <div class="footer">
        Reçu généré automatiquement par MediTrace<br>
        Date: ' . date('d/m/Y H:i') . '<br>
        Merci pour votre confiance
    </div>
    ';

    $pdf->writeHTML($html, true, false, true, false, '');

    // Générer le PDF
    $filename = 'recu_paiement_' . $facture['id'] . '.pdf';
    $pdf->Output($filename, 'D'); // 'D' pour download
    exit();
}
