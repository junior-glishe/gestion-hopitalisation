<?php
// Test de connexion et génération de hash
require_once 'config/config.php';
require_once 'core/Database.php';
require_once 'app/models/Utilisateur.php';

$password = 'password123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "===== GÉNÉRATEUR DE HASH BCRYPT =====\n";
echo "Mot de passe : " . $password . "\n";
echo "Hash généré : " . $hash . "\n\n";

// Copier ce hash et l'utiliser pour mettre à jour la base de données
echo "===== INSTRUCTIONS =====\n";
echo "1. Copiez le hash ci-dessus\n";
echo "2. Exécutez cette requête SQL dans phpMyAdmin :\n\n";
echo "UPDATE utilisateurs SET mot_de_passe = '" . $hash . "' WHERE email IN ('junior@hopital.com', 'miracle@hopital.com', 'allegresse@hopital.com', 'marino@gmail.com', 'patient.nonpaye@hopital.com');\n\n";

// Vérifier les utilisateurs en base
echo "===== UTILISATEURS EN BASE =====\n";
try {
    $db = Database::getConnection();
    $result = $db->query("SELECT id, email, role, statut FROM utilisateurs ORDER BY id");
    $rows = $result->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($rows as $row) {
        echo "ID: {$row['id']} | Email: {$row['email']} | Rôle: {$row['role']} | Statut: {$row['statut']}\n";
    }
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}

echo "\n===== TEST DE CONNEXION =====\n";
echo "Essayez avec :\n";
echo "- Email: junior@hopital.com\n";
echo "- Mot de passe: password123\n";
echo "- Rôle: administrateur\n";
?>
