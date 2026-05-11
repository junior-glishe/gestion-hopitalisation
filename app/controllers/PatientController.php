<?php
require_once __DIR__ . '/../models/Patient.php';
require_once __DIR__ . '/../models/RendezVous.php';
require_once __DIR__ . '/../models/Ordonnance.php';
require_once __DIR__ . '/../models/Facture.php';
require_once __DIR__ . '/../models/Examen.php';
require_once __DIR__ . '/../models/Consultation.php';
require_once __DIR__ . '/../models/DemandeConsultation.php';
require_once __DIR__ . '/../models/DemandeSortie.php';
require_once __DIR__ . '/../models/Personnel.php';
require_once __DIR__ . '/../models/ConstantesVitales.php';
require_once __DIR__ . '/../models/Soin.php';
class PatientController extends Controller
{
    private function gate()
    {
        $this->requireRole('patient');
    }
    private function pid(): int
    {
        $u = (int)($_SESSION['user']['id'] ?? 0);
        $p = (new Patient())->trouverParUserId($u);
        if ($p) return (int)$p['id'];
        return (new Patient())->ajouter(['user_id' => $u, 'nom' => $_SESSION['user']['nom'] ?? 'Patient', 'prenom' => '', 'email' => $_SESSION['user']['email'] ?? '']);
    }
    public function dashboard(): void
    {
        $this->gate();
        $id = $this->pid();
        $this->render('patient/dashboard', ['pid' => $id, 'rdvs' => (new RendezVous())->listerPourPatient($id), 'factures' => (new Facture())->listerPourPatient($id), 'demandes' => (new DemandeConsultation())->listerPourPatient($id), 'sorties' => (new DemandeSortie())->listerPourPatient($id)]);
    }
    public function dossier_medical(): void
    {
        $this->gate();
        $id = $this->pid();
        $this->render('patient/dossier_medical', ['consultations' => (new Consultation())->listerPourPatient($id), 'examens' => (new Examen())->listerPourPatient($id), 'constantes' => (new ConstantesVitales())->listerPourPatient($id), 'soins' => (new Soin())->listerPourPatient($id)]);
    }
    public function ordonnances(): void
    {
        $this->gate();
        $this->render('patient/ordonnances', ['ordonnances' => (new Ordonnance())->listerPourPatient($this->pid())]);
    }

    public function telecharger_ordonnance(): void
    {
        $this->gate();
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) {
            $this->flash('ID d\'ordonnance manquant.', 'error');
            $this->redirect('patient/ordonnances');
        }

        $ordonnance = (new Ordonnance())->trouver($id);
        if (!$ordonnance || $ordonnance['patient_id'] != $this->pid()) {
            $this->flash('Ordonnance introuvable.', 'error');
            $this->redirect('patient/ordonnances');
        }

        $patient = (new Patient())->trouver($ordonnance['patient_id']);
        $medecin = (new Personnel())->trouverParId($ordonnance['medecin_id']);

        generatePrescriptionPDF($ordonnance, $patient, $medecin);
    }
    public function analyses(): void
    {
        $this->gate();
        $this->render('patient/analyses', ['examens' => (new Examen())->listerPourPatient($this->pid())]);
    }
    public function demander_consultation(): void
    {
        $this->gate();
        if ($this->isPost()) {
            if (!$this->checkCsrf()) $this->redirect('patient/demander_consultation');
            $_POST['patient_id'] = $this->pid();
            if (!empty($_POST['_delete'])) {
                (new DemandeConsultation())->supprimer((int)$_POST['_delete']);
                $this->flash('Élément supprimé.');
                $this->redirect('patient/demander_consultation');
            } elseif (!empty($_POST['_edit_id'])) {
                (new DemandeConsultation())->modifier((int)$_POST['_edit_id'], $_POST);
                $this->flash('Élément modifié.');
                $this->redirect('patient/demander_consultation');
            }
            try {
                $id = (new DemandeConsultation())->ajouter($_POST);
                $this->flash("Demande #$id envoyée.");
            } catch (Throwable $e) {
                $this->flash($e->getMessage(), 'error');
            }
            $this->redirect('patient/demander_consultation');
        }
        $this->render('patient/demander_consultation', ['medecins' => (new Personnel())->listerMedecins(), 'demandes' => (new DemandeConsultation())->listerPourPatient($this->pid())]);
    }
    public function demander_sortie(): void
    {
        $this->gate();
        if ($this->isPost()) {
            if (!$this->checkCsrf()) $this->redirect('patient/demander_sortie');
            $_POST['patient_id'] = $this->pid();
            if (!empty($_POST['_delete'])) {
                (new DemandeSortie())->supprimer((int)$_POST['_delete']);
                $this->flash('Élément supprimé.');
                $this->redirect('patient/demander_sortie');
            } elseif (!empty($_POST['_edit_id'])) {
                (new DemandeSortie())->modifier((int)$_POST['_edit_id'], $_POST);
                $this->flash('Élément modifié.');
                $this->redirect('patient/demander_sortie');
            }
            try {
                $id = (new DemandeSortie())->ajouter($_POST);
                $this->flash("Demande de sortie #$id envoyée.");
            } catch (Throwable $e) {
                $this->flash($e->getMessage(), 'error');
            }
            $this->redirect('patient/demander_sortie');
        }
        $this->render('patient/demander_sortie', ['sorties' => (new DemandeSortie())->listerPourPatient($this->pid())]);
    }
    public function payer_facture(): void
    {
        $this->gate();
        if ($this->isPost()) {
            if (!$this->checkCsrf()) $this->redirect('patient/payer_facture');
            $facture_id = (int)($_POST['facture_id'] ?? 0);
            try {
                (new Facture())->marquerPayee($facture_id);
                // Générer automatiquement le reçu PDF après paiement
                $facture = (new Facture())->trouver($facture_id);
                if ($facture && $facture['patient_id'] == $this->pid()) {
                    $patient = (new Patient())->trouver($facture['patient_id']);
                    $paiement = ['date_paiement' => date('Y-m-d H:i:s')];
                    generateReceiptPDF($facture, $patient, $paiement);
                } else {
                    $this->flash('Erreur lors de la génération du reçu.', 'error');
                    $this->redirect('patient/payer_facture');
                }
            } catch (Throwable $e) {
                $this->flash($e->getMessage(), 'error');
                $this->redirect('patient/payer_facture');
            }
        } else {
            $this->render('patient/payer_facture', ['factures' => (new Facture())->listerPourPatient($this->pid())]);
        }
    }

    public function telecharger_recu(): void
    {
        $this->gate();
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) {
            $this->flash('ID de facture manquant.', 'error');
            $this->redirect('patient/payer_facture');
        }

        $facture = (new Facture())->trouver($id);
        if (!$facture || $facture['patient_id'] != $this->pid()) {
            $this->flash('Facture introuvable.', 'error');
            $this->redirect('patient/payer_facture');
        }

        if (!$facture['payee']) {
            $this->flash('Cette facture n\'est pas encore payée.', 'error');
            $this->redirect('patient/payer_facture');
        }

        $patient = (new Patient())->trouver($facture['patient_id']);
        // For now, use current date as payment date since payment records may not exist
        $paiement = ['date_paiement' => date('Y-m-d H:i:s')];

        generateReceiptPDF($facture, $patient, $paiement);
    }
}
