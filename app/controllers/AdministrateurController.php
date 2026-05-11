<?php
// app/controllers/AdministrateurController.php
require_once __DIR__ . '/../models/Patient.php';
require_once __DIR__ . '/../models/Personnel.php';
require_once __DIR__ . '/../models/RendezVous.php';
require_once __DIR__ . '/../models/Chambre.php';
require_once __DIR__ . '/../models/Facture.php';
require_once __DIR__ . '/../models/Paiement.php';
require_once __DIR__ . '/../models/Hospitalisation.php';
require_once __DIR__ . '/../models/DemandeConsultation.php';
require_once __DIR__ . '/../models/DemandeSortie.php';
require_once __DIR__ . '/../models/Consultation.php';
require_once __DIR__ . '/../models/Examen.php';
require_once __DIR__ . '/../models/Ordonnance.php';
require_once __DIR__ . '/../models/ConstantesVitales.php';
require_once __DIR__ . '/../models/Soin.php';
require_once __DIR__ . '/../models/Urgence.php';
require_once __DIR__ . '/../models/Utilisateur.php';

class AdministrateurController extends Controller
{

    private function gate()
    {
        $this->requireRole('administrateur');
    }

    public function dashboard(): void
    {
        $this->gate();
        $this->render('administrateur/dashboard', [
            'patients' => (new Patient())->compter(),
            'personnels' => (new Personnel())->compter(),
            'factures' => (new Facture())->compter(),
            'total' => (new Facture())->totalMontant(),
            'rdvs' => (new RendezVous())->lister(),
            'demandes' => (new DemandeConsultation())->lister(),
            'urgences' => (new Urgence())->lister()
        ]);
    }

    public function enregistrer_patient(): void
    {
        $this->gate();
        if ($this->isPost()) {
            if (!$this->checkCsrf()) $this->redirect('administrateur/enregistrer_patient');
            if(!empty($_POST['_delete'])){(new Patient())->supprimer((int)$_POST['_delete']);$this->flash('Élément supprimé.');$this->redirect('administrateur/enregistrer_patient');} elseif(!empty($_POST['_edit_id'])){(new Patient())->modifier((int)$_POST['_edit_id'], $_POST);$this->flash('Élément modifié.');$this->redirect('administrateur/enregistrer_patient');} try { $id = (new Patient())->ajouter($_POST); $this->flash("Patient #$id enregistré.");
            } catch (Throwable $e) {
                $this->flash($e->getMessage(), 'error');
            }
            $this->redirect('administrateur/enregistrer_patient');
        }
        $this->render('administrateur/enregistrer_patient', [
            'patients' => (new Patient())->lister(),
            'edit' => !empty($_GET['edit']) ? (new Patient())->trouver((int)$_GET['edit']) : null,
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }

    public function gerer_personnel(): void
    {
        $this->gate();

        if ($this->isPost()) {
            if (!$this->checkCsrf()) {
                $this->redirect('administrateur/gerer_personnel');
            }

            try {
                if (!empty($_POST['_delete'])) {
                    // Supprimer le personnel et son compte utilisateur
                    $personnel = (new Personnel())->trouverParId((int)$_POST['_delete']);
                    if ($personnel && !empty($personnel['email'])) {
                        $user = (new Utilisateur())->trouverParEmail($personnel['email']);
                        if ($user) {
                            (new Utilisateur())->supprimer($user['id']);
                        }
                    }
                    (new Personnel())->supprimer((int)$_POST['_delete']);
                    $this->flash('Personnel supprimé avec succès.');
                } elseif (!empty($_POST['_edit_id'])) {
                    // Modifier le personnel
                    (new Personnel())->modifier((int)$_POST['_edit_id'], $_POST);
                    
                    // Gérer le compte utilisateur
                    $personnel = (new Personnel())->trouverParId((int)$_POST['_edit_id']);
                    if ($personnel && !empty($personnel['email'])) {
                        $user = (new Utilisateur())->trouverParEmail($personnel['email']);
                        if ($user) {
                            // Modifier le rôle selon la fonction
                            $role = $this->getRoleFromFonction($_POST['fonction'] ?? '');
                            (new Utilisateur())->modifier($user['id'], [
                                'role' => $role,
                                'statut' => 'actif'
                            ]);
                            
                            // Changer le mot de passe si fourni
                            if (!empty($_POST['mot_de_passe'])) {
                                (new Utilisateur())->modifierMotDePasse($user['id'], $_POST['mot_de_passe']);
                            }
                        }
                    }
                    
                    $this->flash('Personnel modifié avec succès.');
                } else {
                    // Ajouter du nouveau personnel
                    $personnel_id = (new Personnel())->ajouter($_POST);
                    
                    // Créer un compte utilisateur si email fourni
                    if (!empty($_POST['email']) && !empty($_POST['mot_de_passe'])) {
                        $role = $this->getRoleFromFonction($_POST['fonction'] ?? '');
                        (new Utilisateur())->ajouter([
                            'nom' => $_POST['nom'] . ' ' . $_POST['prenom'],
                            'email' => $_POST['email'],
                            'password' => $_POST['mot_de_passe'],
                            'role' => $role,
                            'statut' => 'actif'
                        ]);
                    }
                    
                    $this->flash("Personnel #$personnel_id ajouté avec succès.");
                }
            } catch (Throwable $e) {
                $this->flash($e->getMessage(), 'error');
            }
            $this->redirect('administrateur/gerer_personnel');
        }

        $this->render('administrateur/gerer_personnel', [
            'personnels' => (new Personnel())->lister(),
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }

    private function getRoleFromFonction(string $fonction): string
    {
        $roleMap = [
            'Médecin' => 'medecin',
            'Infirmier' => 'infirmier',
            'Administrateur' => 'administrateur'
        ];
        return $roleMap[$fonction] ?? 'patient';
    }

    public function planifier_rendezvous(): void
    {
        $this->gate();
        if ($this->isPost()) {
            if (!$this->checkCsrf()) $this->redirect('administrateur/planifier_rendezvous');
            if(!empty($_POST['_delete'])){(new RendezVous())->supprimer((int)$_POST['_delete']);$this->flash('Élément supprimé.');$this->redirect('administrateur/planifier_rendezvous');} elseif(!empty($_POST['_edit_id'])){(new RendezVous())->modifier((int)$_POST['_edit_id'], $_POST);$this->flash('Élément modifié.');$this->redirect('administrateur/planifier_rendezvous');} try { $id = (new RendezVous())->ajouter($_POST); $this->flash("Rendez-vous #$id planifié.");
            } catch (Throwable $e) {
                $this->flash($e->getMessage(), 'error');
            }
            $this->redirect('administrateur/planifier_rendezvous');
        }
        $this->render('administrateur/planifier_rendezvous', [
            'patients' => (new Patient())->lister(),
            'medecins' => (new Personnel())->listerMedecins(),
            'rdvs' => (new RendezVous())->lister(),
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }

    public function affecter_chambre(): void
    {
        $this->gate();
        if ($this->isPost()) {
            if (!$this->checkCsrf()) $this->redirect('administrateur/affecter_chambre');
            try {
                $hid = (new Hospitalisation())->ajouter($_POST);
                if (!empty($_POST['chambre']) && !empty($_POST['patient'])) {
                    (new Chambre())->affecter((int)$_POST['chambre'], (int)$_POST['patient']);
                }
                $this->flash("Chambre affectée, admission #$hid créée.");
            } catch (Throwable $e) {
                $this->flash($e->getMessage(), 'error');
            }
            $this->redirect('administrateur/affecter_chambre');
        }
        $this->render('administrateur/affecter_chambre', [
            'patients' => (new Patient())->lister(),
            'medecins' => (new Personnel())->listerMedecins(),
            'chambres' => (new Chambre())->lister(),
            'libres' => (new Chambre())->listerLibres(),
            'hospitalisations' => (new Hospitalisation())->lister(),
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }

    public function generer_facture(): void
    {
        $this->gate();
        if ($this->isPost()) {
            if (!$this->checkCsrf()) $this->redirect('administrateur/generer_facture');
            if(!empty($_POST['_delete'])){(new Facture())->supprimer((int)$_POST['_delete']);$this->flash('Élément supprimé.');$this->redirect('administrateur/generer_facture');} elseif(!empty($_POST['_edit_id'])){(new Facture())->modifier((int)$_POST['_edit_id'], $_POST);$this->flash('Élément modifié.');$this->redirect('administrateur/generer_facture');} try { $id = (new Facture())->ajouter($_POST); $this->flash("Facture #$id générée.");
            } catch (Throwable $e) {
                $this->flash($e->getMessage(), 'error');
            }
            $this->redirect('administrateur/generer_facture');
        }
        $this->render('administrateur/generer_facture', [
            'patients' => (new Patient())->lister(),
            'factures' => (new Facture())->lister(),
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }

    public function enregistrer_paiement(): void
    {
        $this->gate();
        if ($this->isPost()) {
            if (!$this->checkCsrf()) $this->redirect('administrateur/enregistrer_paiement');
            if(!empty($_POST['_delete'])){(new Paiement())->supprimer((int)$_POST['_delete']);$this->flash('Élément supprimé.');$this->redirect('administrateur/enregistrer_paiement');} elseif(!empty($_POST['_edit_id'])){(new Paiement())->modifier((int)$_POST['_edit_id'], $_POST);$this->flash('Élément modifié.');$this->redirect('administrateur/enregistrer_paiement');} try { $id = (new Paiement())->ajouter($_POST); if (!empty($_POST['facture'])) {
                    (new Facture())->marquerPayee((int)$_POST['facture']);
                }
                $this->flash("Paiement #$id enregistré.");
            } catch (Throwable $e) {
                $this->flash($e->getMessage(), 'error');
            }
            $this->redirect('administrateur/enregistrer_paiement');
        }
        $this->render('administrateur/enregistrer_paiement', [
            'factures' => (new Facture())->listerImpayees(),
            'paiements' => (new Paiement())->lister(),
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }

    public function statistiques(): void
    {
        $this->gate();
        $this->render('administrateur/statistiques', [
            'patients' => (new Patient())->lister(),
            'personnels' => (new Personnel())->lister(),
            'factures' => (new Facture())->lister(),
            'paiements' => (new Paiement())->lister(),
            'consultations' => (new Consultation())->lister(),
            'examens' => (new Examen())->lister(),
            'ordonnances' => (new Ordonnance())->lister(),
            'hospitalisations' => (new Hospitalisation())->lister(),
            'constantes' => (new ConstantesVitales())->lister(),
            'soins' => (new Soin())->lister(),
            'urgences' => (new Urgence())->lister(),
            'demandes' => (new DemandeConsultation())->lister(),
            'sorties' => (new DemandeSortie())->lister(),
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }

    // GESTION DES ACCÈS (CRUD Utilisateurs)
    public function gerer_acces(): void
    {
        $this->gate();

        if ($this->isPost()) {
            if (!$this->checkCsrf()) {
                $this->redirect('administrateur/gerer_acces');
            }

            try {
                $utilisateur = new Utilisateur();

                // CRÉATION
                if (!empty($_POST['creer'])) {
                    $nom = trim($_POST['nom'] ?? '');
                    $email = trim($_POST['email'] ?? '');
                    $password = $_POST['password'] ?? '';
                    $role = $_POST['role'] ?? 'patient';

                    if (empty($nom) || empty($email) || empty($password)) {
                        $this->flash('Tous les champs sont requis.', 'error');
                    } else {
                        $existant = $utilisateur->trouverParEmail($email);
                        if ($existant) {
                            $this->flash('Cet email est déjà utilisé.', 'error');
                        } else {
                            $data = [
                                'nom' => $nom,
                                'email' => $email,
                                'password' => $password,
                                'role' => $role,
                                'statut' => 'actif'
                            ];
                            $id = $utilisateur->ajouter($data);
                            $this->flash("Utilisateur #$id créé avec succès.");
                        }
                    }
                }
                // MODIFICATION
                elseif (!empty($_POST['modifier'])) {
                    $id = (int)$_POST['user_id'];
                    $role = $_POST['role'] ?? 'patient';
                    $statut = $_POST['statut'] ?? 'actif';

                    $utilisateur->modifier($id, ['role' => $role, 'statut' => $statut]);
                    $this->flash("Utilisateur #$id modifié avec succès.");
                }
                // SUPPRESSION
                elseif (!empty($_POST['supprimer'])) {
                    $id = (int)$_POST['user_id'];

                    // Éviter de supprimer son propre compte
                    if ($id == ($_SESSION['user']['id'] ?? 0)) {
                        $this->flash('Vous ne pouvez pas supprimer votre propre compte.', 'error');
                    } else {
                        $utilisateur->supprimer($id);
                        $this->flash("Utilisateur #$id supprimé.");
                    }
                }
                // RÉINITIALISATION MOT DE PASSE
                elseif (!empty($_POST['reset_password'])) {
                    $id = (int)$_POST['user_id'];
                    $newPassword = $_POST['new_password'] ?? 'password123';
                    $utilisateur->modifierMotDePasse($id, $newPassword);
                    $this->flash("Mot de passe réinitialisé pour l'utilisateur #$id. Nouveau mot de passe: $newPassword");
                }
            } catch (Throwable $e) {
                $this->flash($e->getMessage(), 'error');
            }
            $this->redirect('administrateur/gerer_acces');
        }

        $utilisateur = new Utilisateur();
        $this->render('administrateur/gerer_acces', [
            'utilisateurs' => $utilisateur->lister(),
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }
}
