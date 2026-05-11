<?php
// app/controllers/ConnexionController.php
require_once __DIR__ . '/../models/Utilisateur.php';
require_once __DIR__ . '/../models/Patient.php';

class ConnexionController extends Controller
{

    public function login(): void
    {
        if ($this->isPost()) {
            if (!$this->checkCsrf()) {
                $this->flash('Erreur de sécurité', 'error');
                $this->redirect('connexion/login');
            }

            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? '';

            if (empty($email) || empty($password) || empty($role)) {
                $this->flash('Tous les champs sont requis.', 'error');
                $this->redirect('connexion/login');
            }

            $u = (new Utilisateur())->verifierConnexion($email, $password, $role);

            if ($u) {
                $_SESSION['user'] = $u;
                $this->flash('Bienvenue ' . $u['nom'] . ' !');
                $this->redirect($u['role'] . '/dashboard');
            } else {
                $this->flash('Email, mot de passe ou rôle incorrect.', 'error');
                $this->redirect('connexion/login');
            }
        }
        $csrf_token = $this->generateCsrfToken();
        $this->render('connexion/login', ['csrf_token' => $csrf_token]);
    }

    public function inscription(): void
    {
        if ($this->isPost()) {
            if (!$this->checkCsrf()) {
                $this->flash('Erreur de sécurité', 'error');
                $this->redirect('connexion/inscription');
            }

            $email = trim($_POST['email'] ?? '');
            $pwd = $_POST['mot_de_passe'] ?? '';

            if ($pwd !== ($_POST['confirm_password'] ?? '')) {
                $this->flash('Les mots de passe ne correspondent pas.', 'error');
                $this->redirect('connexion/inscription');
            }

            if (strlen($pwd) < 6) {
                $this->flash('Le mot de passe doit contenir au moins 6 caractères.', 'error');
                $this->redirect('connexion/inscription');
            }

            try {
                $utilisateur = new Utilisateur();

                $existant = $utilisateur->trouverParEmail($email);
                if ($existant) {
                    $this->flash('Cet email est déjà utilisé.', 'error');
                    $this->redirect('connexion/inscription');
                }

                $uid = $utilisateur->ajouter([
                    'nom' => trim(($_POST['prenom'] ?? '') . ' ' . ($_POST['nom'] ?? '')),
                    'email' => $email,
                    'password' => $pwd,
                    'role' => 'patient',
                    'statut' => 'actif'
                ]);

                // Ajouter le patient
                (new Patient())->ajouter(array_merge($_POST, ['user_id' => $uid]));
                $this->flash('Compte patient créé. Connectez-vous.');
                $this->redirect('connexion/login');
            } catch (Throwable $e) {
                $this->flash($e->getMessage(), 'error');
                $this->redirect('connexion/inscription');
            }
        }
        $csrf_token = $this->generateCsrfToken();
        $this->render('connexion/inscription', ['csrf_token' => $csrf_token]);
    }

    public function logout(): void
    {
        session_destroy();
        session_start();
        $this->flash('Déconnexion réussie.', 'success');
        $this->redirect('connexion/login');
    }

    public function seed(): void
    {
        $utilisateur = new Utilisateur();

        $comptes = [
            ['nom' => 'Administrateur', 'email' => 'admin@hopital.com', 'password' => 'admin123', 'role' => 'administrateur'],
            ['nom' => 'Dr Kpossou', 'email' => 'dr.kpossou@hopital.com', 'password' => 'medecin123', 'role' => 'medecin'],
            ['nom' => 'Infirmier Glèlè', 'email' => 'inf.glele@hopital.com', 'password' => 'infirmier123', 'role' => 'infirmier'],
            ['nom' => 'Patient Test', 'email' => 'patient@test.com', 'password' => 'patient123', 'role' => 'patient']
        ];

        $ok = 0;
        foreach ($comptes as $compte) {
            $existant = $utilisateur->trouverParEmail($compte['email']);
            if ($existant) {
                if ($utilisateur->modifierMotDePasse($existant['id'], $compte['password'])) {
                    $ok++;
                }
            } else {
                $utilisateur->ajouter([
                    'nom' => $compte['nom'],
                    'email' => $compte['email'],
                    'password' => $compte['password'],
                    'role' => $compte['role'],
                    'statut' => 'actif'
                ]);
                $ok++;
            }
        }

        $this->flash("$ok comptes démo initialisés.", 'success');
        $this->redirect('connexion/login');
    }
}
