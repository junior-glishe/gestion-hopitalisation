<?php
// Diagnostic de connexion détaillé
require_once 'config/config.php';
require_once 'core/Database.php';

echo "===== DIAGNOSTIC DE CONNEXION =====\n\n";

try {
    $db = Database::getConnection();
    
    // 1. Vérifier la table utilisateurs
    echo "1️⃣ CONTENU DE LA TABLE UTILISATEURS :\n";
    $result = $db->query("SELECT id, nom, email, role, statut, LENGTH(mot_de_passe) as pwd_length FROM utilisateurs");
    $rows = $result->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($rows)) {
        echo "❌ Aucun utilisateur trouvé en base !\n\n";
    } else {
        foreach ($rows as $row) {
            echo "ID: {$row['id']} | Email: {$row['email']} | Rôle: '{$row['role']}' | Statut: '{$row['statut']}' | Hash: {$row['pwd_length']} caractères\n";
        }
    }
    
    echo "\n2️⃣ TEST DE HASH BCRYPT :\n";
    $password = 'password123';
    $hash = password_hash($password, PASSWORD_DEFAULT);
    echo "Nouveau hash généré : " . $hash . "\n";
    echo "Vérification du hash : " . (password_verify($password, $hash) ? "✅ OK" : "❌ ERREUR") . "\n";
    
    echo "\n3️⃣ REQUÊTE SQL À EXÉCUTER DANS phpMyAdmin :\n";
    echo "UPDATE utilisateurs SET mot_de_passe = '" . $hash . "', statut = 'actif' WHERE 1=1;\n";
    
    echo "\n4️⃣ SCRIPT DE REMPLISSAGE COMPLET :\n";
    echo "<?php\n";
    echo "\$hash = '" . $hash . "';\n";
    echo "\$db = new PDO('mysql:host=localhost;dbname=meditrace', 'root', '');\n";
    echo "\$db->exec(\"UPDATE utilisateurs SET mot_de_passe = '\$hash', statut = 'actif'\");\n";
    echo "echo 'Tous les mots de passe ont été réinitialisés';\n";
    echo "?>\n";
    
} catch (Exception $e) {
    echo "❌ Erreur : " . $e->getMessage();
}
?>
