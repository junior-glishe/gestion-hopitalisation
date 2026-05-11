<?php
require_once __DIR__ . '/../models/Patient.php';
require_once __DIR__ . '/../models/Personnel.php';
require_once __DIR__ . '/../models/ConstantesVitales.php';
require_once __DIR__ . '/../models/Soin.php';
require_once __DIR__ . '/../models/Urgence.php';
require_once __DIR__ . '/../models/Hospitalisation.php';
require_once __DIR__ . '/../models/Chambre.php';
class InfirmierController extends Controller
{
    private function gate()
    {
        $this->requireRole('infirmier');
    }
    private function infirmierId(): ?int
    {
        $p = (new Personnel())->trouverParEmail($_SESSION['user']['email'] ?? '');
        return $p ? (int)$p['id'] : null;
    }
    public function dashboard(): void
    {
        $this->gate();
        $this->render('infirmier/dashboard', ['patients' => (new Patient())->lister(), 'constantes' => (new ConstantesVitales())->lister(), 'soins' => (new Soin())->lister(), 'urgences' => (new Urgence())->lister()]);
    }
    public function accueillir_patient(): void
    {
        $this->gate();
        if ($this->isPost()) {
            if (!$this->checkCsrf()) $this->redirect('infirmier/accueillir_patient');
            if (!empty($_POST['_delete'])) {
                (new Hospitalisation())->supprimer((int)$_POST['_delete']);
                $this->flash('Élément supprimé.');
                $this->redirect('infirmier/accueillir_patient');
            } elseif (!empty($_POST['_edit_id'])) {
                (new Hospitalisation())->modifier((int)$_POST['_edit_id'], $_POST);
                $this->flash('Élément modifié.');
                $this->redirect('infirmier/accueillir_patient');
            }
            try {
                $id = (new Hospitalisation())->ajouter($_POST);
                if (!empty($_POST['chambre']) && !empty($_POST['patient'])) (new Chambre())->affecter((int)$_POST['chambre'], (int)$_POST['patient']);
                $this->flash("Patient accueilli, admission #$id.");
            } catch (Throwable $e) {
                $this->flash($e->getMessage(), 'error');
            }
            $this->redirect('infirmier/accueillir_patient');
        }
        $this->render('infirmier/accueillir_patient', ['patients' => (new Patient())->lister(), 'medecins' => (new Personnel())->listerMedecins(), 'chambres' => (new Chambre())->listerLibres(), 'hospitalisations' => (new Hospitalisation())->lister()]);
    }
    public function constantes_vitales(): void
    {
        $this->gate();
        if ($this->isPost()) {
            if (!$this->checkCsrf()) $this->redirect('infirmier/constantes_vitales');
            $_POST['infirmier_id'] = $this->infirmierId();
            if (!empty($_POST['_delete'])) {
                (new ConstantesVitales())->supprimer((int)$_POST['_delete']);
                $this->flash('Élément supprimé.');
                $this->redirect('infirmier/constantes_vitales');
            } elseif (!empty($_POST['_edit_id'])) {
                (new ConstantesVitales())->modifier((int)$_POST['_edit_id'], $_POST);
                $this->flash('Élément modifié.');
                $this->redirect('infirmier/constantes_vitales');
            }
            try {
                $id = (new ConstantesVitales())->ajouter($_POST);
                $this->flash("Constantes #$id enregistrées.");
            } catch (Throwable $e) {
                $this->flash($e->getMessage(), 'error');
            }
            $this->redirect('infirmier/constantes_vitales');
        }
        $this->render('infirmier/constantes_vitales', ['patients' => (new Patient())->lister(), 'constantes' => (new ConstantesVitales())->lister()]);
    }
    public function soins_surveillance(): void
    {
        $this->gate();
        if ($this->isPost()) {
            if (!$this->checkCsrf()) $this->redirect('infirmier/soins_surveillance');
            $_POST['infirmier_id'] = $this->infirmierId();
            if (!empty($_POST['_delete'])) {
                (new Soin())->supprimer((int)$_POST['_delete']);
                $this->flash('Élément supprimé.');
                $this->redirect('infirmier/soins_surveillance');
            } elseif (!empty($_POST['_edit_id'])) {
                (new Soin())->modifier((int)$_POST['_edit_id'], $_POST);
                $this->flash('Élément modifié.');
                $this->redirect('infirmier/soins_surveillance');
            }
            try {
                $id = (new Soin())->ajouter($_POST);
                $this->flash("Soin #$id enregistré.");
            } catch (Throwable $e) {
                $this->flash($e->getMessage(), 'error');
            }
            $this->redirect('infirmier/soins_surveillance');
        }
        $this->render('infirmier/soins_surveillance', ['patients' => (new Patient())->lister(), 'soins' => (new Soin())->lister()]);
    }
    public function signalement_urgence(): void
    {
        $this->gate();
        if ($this->isPost()) {
            if (!$this->checkCsrf()) $this->redirect('infirmier/signalement_urgence');
            $_POST['infirmier_id'] = $this->infirmierId();
            if (!empty($_POST['_delete'])) {
                (new Urgence())->supprimer((int)$_POST['_delete']);
                $this->flash('Élément supprimé.');
                $this->redirect('infirmier/signalement_urgence');
            } elseif (!empty($_POST['_edit_id'])) {
                (new Urgence())->modifier((int)$_POST['_edit_id'], $_POST);
                $this->flash('Élément modifié.');
                $this->redirect('infirmier/signalement_urgence');
            }
            try {
                $id = (new Urgence())->ajouter($_POST);
                $this->flash("Urgence #$id signalée.", 'warning');
            } catch (Throwable $e) {
                $this->flash($e->getMessage(), 'error');
            }
            $this->redirect('infirmier/signalement_urgence');
        }
        $this->render('infirmier/signalement_urgence', ['patients' => (new Patient())->lister(), 'medecins' => (new Personnel())->listerMedecins(), 'urgences' => (new Urgence())->lister()]);
    }
}
