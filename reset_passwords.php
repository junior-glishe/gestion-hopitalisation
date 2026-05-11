<?php
// Script de réinitialisation des mots de passe
require_once 'config/config.php';
require_once 'core/Database.php';

echo "===== RÉINITIALISATION DES MOTS DE PASSE =====\n\n";

try {
    $db = Database::getConnection();
    
    // Générer le hash pour "password123"
    $password = 'password123';
    $hash = password_hash($password, PASSWORD_DEFAULT);
    
    echo "Nouveau hash : " . $hash . "\n\n";
    
    // Mettre à jour tous les utilisateurs
    $stmt = $db->prepare("UPDATE utilisateurs SET mot_de_passe = :hash, statut = 'actif'");
    $stmt->execute([':hash' => $hash]);
    
    echo "✅ Tous les mots de passe ont été réinitialisés !\n";
    echo "✅ Tous les comptes sont maintenant actifs !\n\n";
    
    // Afficher les utilisateurs
    echo "===== UTILISATEURS DISPONIBLES =====\n";
    $result = $db->query("SELECT email, role, statut FROM utilisateurs ORDER BY id");
    $rows = $result->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($rows as $row) {
        echo "Email: {$row['email']} | Rôle: {$row['role']} | Statut: {$row['statut']}\n";
    }
    
    echo "\n===== ESSAYEZ CES IDENTIFIANTS =====\n";
    echo "Mot de passe pour TOUS : password123\n\n";
    echo "1️⃣ ADMINISTRATEUR\n";
    echo "   Email: junior@hopital.com\n";
    echo "   Rôle: administrateur\n\n";
    echo "2️⃣ MÉDECIN\n";
    echo "   Email: allegresse@hopital.com\n";
    echo "   Rôle: medecin\n\n";
    echo "3️⃣ INFIRMIER\n";
    echo "   Email: miracle@hopital.com\n";
    echo "   Rôle: infirmier\n\n";
    echo "4️⃣ PATIENT PAYÉ\n";
    echo "   Email: marino@gmail.com\n";
    echo "   Rôle: patient\n\n";
    echo "5️⃣ PATIENT NON PAYÉ\n";
    echo "   Email: patient.nonpaye@hopital.com\n";
    echo "   Rôle: patient\n\n";
    
} catch (Exception $e) {
    echo "❌ Erreur : " . $e->getMessage();
    exit;
}

// Redirection après 3 secondes
echo "⏳ Redirection vers la page de connexion dans 3 secondes...\n";
echo "<script>setTimeout(function() { window.location.href = 'index.php?p=connexion/login'; }, 3000);</script>";
?>
