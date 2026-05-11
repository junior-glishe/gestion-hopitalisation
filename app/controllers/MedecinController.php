<?php
require_once __DIR__ . '/../models/Patient.php';
require_once __DIR__ . '/../models/Personnel.php';
require_once __DIR__ . '/../models/Consultation.php';
require_once __DIR__ . '/../models/Ordonnance.php';
require_once __DIR__ . '/../models/Examen.php';
require_once __DIR__ . '/../models/Hospitalisation.php';
require_once __DIR__ . '/../models/Chambre.php';
require_once __DIR__ . '/../models/ConstantesVitales.php';
require_once __DIR__ . '/../models/RendezVous.php';
require_once __DIR__ . '/../models/Urgence.php';
class MedecinController extends Controller
{
    private function gate()
    {
        $this->requireRole('medecin');
    }
    private function medecinId(): ?int
    {
        $p = (new Personnel())->trouverParEmail($_SESSION['user']['email'] ?? '');
        return $p ? (int)$p['id'] : null;
    }
    public function dashboard(): void
    {
        $this->gate();
        $this->render('medecin/dashboard', ['patients' => (new Patient())->lister(), 'consultations' => (new Consultation())->lister(), 'rdvs' => (new RendezVous())->lister(), 'urgences' => (new Urgence())->lister()]);
    }
    public function consulter_dossier(): void
    {
        $this->gate();
        $pid = (int)($_GET['id'] ?? 0);
        $this->render('medecin/consulter_dossier', ['patients' => (new Patient())->lister(), 'patient' => $pid ? (new Patient())->trouver($pid) : null, 'consultations' => $pid ? (new Consultation())->listerPourPatient($pid) : [], 'ordonnances' => $pid ? (new Ordonnance())->listerPourPatient($pid) : [], 'examens' => $pid ? (new Examen())->listerPourPatient($pid) : [], 'constantes' => $pid ? (new ConstantesVitales())->listerPourPatient($pid) : []]);
    }
    public function poser_diagnostic(): void
    {
        $this->gate();
        if ($this->isPost()) {
            if (!$this->checkCsrf()) $this->redirect('medecin/poser_diagnostic');
            $_POST['medecin_id'] = $this->medecinId();
            if (!empty($_POST['_delete'])) {
                (new Consultation())->supprimer((int)$_POST['_delete']);
                $this->flash('Élément supprimé.');
                $this->redirect('medecin/poser_diagnostic');
            } elseif (!empty($_POST['_edit_id'])) {
                (new Consultation())->modifier((int)$_POST['_edit_id'], $_POST);
                $this->flash('Élément modifié.');
                $this->redirect('medecin/poser_diagnostic');
            }
            try {
                $id = (new Consultation())->ajouter($_POST);
                $this->flash("Diagnostic #$id enregistré.");
            } catch (Throwable $e) {
                $this->flash($e->getMessage(), 'error');
            }
            $this->redirect('medecin/poser_diagnostic');
        }
        $this->render('medecin/poser_diagnostic', ['patients' => (new Patient())->lister(), 'consultations' => (new Consultation())->lister()]);
    }
    public function prescrire_traitement(): void
    {
        $this->gate();
        if ($this->isPost()) {
            if (!$this->checkCsrf()) $this->redirect('medecin/prescrire_traitement');
            $_POST['medecin_id'] = $this->medecinId();
            if (!empty($_POST['_delete'])) {
                (new Ordonnance())->supprimer((int)$_POST['_delete']);
                $this->flash('Élément supprimé.');
                $this->redirect('medecin/prescrire_traitement');
            } elseif (!empty($_POST['_edit_id'])) {
                (new Ordonnance())->modifier((int)$_POST['_edit_id'], $_POST);
                $this->flash('Élément modifié.');
                $this->redirect('medecin/prescrire_traitement');
            }
            try {
                $id = (new Ordonnance())->ajouter($_POST);
                $this->flash("Ordonnance #$id enregistrée.");
            } catch (Throwable $e) {
                $this->flash($e->getMessage(), 'error');
            }
            $this->redirect('medecin/prescrire_traitement');
        }
        $this->render('medecin/prescrire_traitement', ['patients' => (new Patient())->lister(), 'ordonnances' => (new Ordonnance())->lister()]);
    }
    public function demander_examens(): void
    {
        $this->gate();
        if ($this->isPost()) {
            if (!$this->checkCsrf()) $this->redirect('medecin/demander_examens');
            $_POST['medecin_id'] = $this->medecinId();
            if (!empty($_POST['_delete'])) {
                (new Examen())->supprimer((int)$_POST['_delete']);
                $this->flash('Élément supprimé.');
                $this->redirect('medecin/demander_examens');
            } elseif (!empty($_POST['_edit_id'])) {
                (new Examen())->modifier((int)$_POST['_edit_id'], $_POST);
                $this->flash('Élément modifié.');
                $this->redirect('medecin/demander_examens');
            }
            try {
                $id = (new Examen())->ajouter($_POST);
                $this->flash("Examen #$id demandé.");
            } catch (Throwable $e) {
                $this->flash($e->getMessage(), 'error');
            }
            $this->redirect('medecin/demander_examens');
        }
        $this->render('medecin/demander_examens', ['patients' => (new Patient())->lister(), 'examens' => (new Examen())->lister()]);
    }
    public function interpreter_ecg(): void
    {
        $this->gate();
        if ($this->isPost()) {
            if (!$this->checkCsrf()) $this->redirect('medecin/interpreter_ecg');
            $_POST['medecin_id'] = $this->medecinId();
            try {
                $id = (new Examen())->ajouterInterpretation($_POST);
                $this->flash("ECG #$id interprété.");
            } catch (Throwable $e) {
                $this->flash($e->getMessage(), 'error');
            }
            $this->redirect('medecin/interpreter_ecg');
        }
        $this->render('medecin/interpreter_ecg', ['patients' => (new Patient())->lister(), 'examens' => (new Examen())->lister()]);
    }
    public function planifier_hospitalisation(): void
    {
        $this->gate();
        if ($this->isPost()) {
            if (!$this->checkCsrf()) $this->redirect('medecin/planifier_hospitalisation');
            $_POST['medecin_id'] = $this->medecinId();
            if (!empty($_POST['_delete'])) {
                (new Hospitalisation())->supprimer((int)$_POST['_delete']);
                $this->flash('Élément supprimé.');
                $this->redirect('medecin/planifier_hospitalisation');
            } elseif (!empty($_POST['_edit_id'])) {
                (new Hospitalisation())->modifier((int)$_POST['_edit_id'], $_POST);
                $this->flash('Élément modifié.');
                $this->redirect('medecin/planifier_hospitalisation');
            }
            try {
                $id = (new Hospitalisation())->ajouter($_POST);
                if (!empty($_POST['chambre']) && !empty($_POST['patient'])) (new Chambre())->affecter((int)$_POST['chambre'], (int)$_POST['patient']);
                $this->flash("Hospitalisation #$id planifiée.");
            } catch (Throwable $e) {
                $this->flash($e->getMessage(), 'error');
            }
            $this->redirect('medecin/planifier_hospitalisation');
        }
        $this->render('medecin/planifier_hospitalisation', ['patients' => (new Patient())->lister(), 'chambres' => (new Chambre())->listerLibres(), 'hospitalisations' => (new Hospitalisation())->lister()]);
    }
    public function compte_rendu(): void
    {
        $this->gate();
        $this->render('medecin/compte_rendu', [
            'patients' => (new Patient())->lister(),
            'consultations' => (new Consultation())->lister(),
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }

    public function transfert_patient(): void
    {
        $this->gate();
        $this->render('medecin/transfert_patient', [
            'patients' => (new Patient())->lister(),
            'consultations' => (new Consultation())->lister(),
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }
    public function autoriser_sortie(): void
    {
        $this->gate();
        if ($this->isPost()) {
            if (!$this->checkCsrf()) $this->redirect('medecin/autoriser_sortie');
            try {
                (new Hospitalisation())->autoriserSortie((int)($_POST['patient'] ?? 0), trim(($_POST['date_sortie'] ?? date('Y-m-d')) . ' ' . (($_POST['heure_sortie'] ?? '') ?: '00:00')), $_POST['observations'] ?? '');
                $this->flash('Sortie autorisée.');
            } catch (Throwable $e) {
                $this->flash($e->getMessage(), 'error');
            }
            $this->redirect('medecin/autoriser_sortie');
        }
        $this->render('medecin/autoriser_sortie', ['patients' => (new Patient())->lister(), 'hospitalisations' => (new Hospitalisation())->lister()]);
    }
}
