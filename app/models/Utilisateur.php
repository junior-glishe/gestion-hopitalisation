<?php
// app/models/Utilisateur.php
class Utilisateur extends Model
{

    protected $table = 'utilisateurs';

    // Lister tous les utilisateurs
    public function lister(): array
    {
        return $this->many("SELECT * FROM {$this->table} ORDER BY id DESC");
    }

    // Trouver un utilisateur par ID
    public function trouver(int $id): ?array
    {
        return $this->one("SELECT * FROM {$this->table} WHERE id = :id", [':id' => $id]);
    }

    // Trouver par email
    public function trouverParEmail(string $email): ?array
    {
        return $this->one("SELECT * FROM {$this->table} WHERE email = :email LIMIT 1", [':email' => $email]);
    }

    // Créer un utilisateur
    public function ajouter(array $data): int
    {
        $hashed = password_hash($data['password'], PASSWORD_DEFAULT);
        $sql = "INSERT INTO {$this->table} (nom, email, mot_de_passe, role, statut) 
                VALUES (:nom, :email, :password, :role, :statut)";
        $this->execSql($sql, [
            ':nom' => $data['nom'],
            ':email' => $data['email'],
            ':password' => $hashed,
            ':role' => $data['role'] ?? 'patient',
            ':statut' => $data['statut'] ?? 'actif'
        ]);
        return (int)$this->db->lastInsertId();
    }

    // Modifier un utilisateur
    public function modifier(int $id, array $data): bool
    {
        $sql = "UPDATE {$this->table} SET role = :role, statut = :statut WHERE id = :id";
        return $this->execSql($sql, [
            ':id' => $id,
            ':role' => $data['role'],
            ':statut' => $data['statut']
        ]);
    }

    // Modifier le mot de passe
    public function modifierMotDePasse(int $id, string $password): bool
    {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        return $this->execSql("UPDATE {$this->table} SET mot_de_passe = :password WHERE id = :id", [
            ':id' => $id,
            ':password' => $hashed
        ]);
    }

    // Supprimer un utilisateur
    public function supprimer(int $id): bool
    {
        return $this->execSql("DELETE FROM {$this->table} WHERE id = :id", [':id' => $id]);
    }

    // VÉRIFIER LA CONNEXION (CORRIGÉE)
    public function verifierConnexion(string $email, string $password, string $role): ?array
    {
        // Récupérer l'utilisateur par email et rôle (peu importe le statut pour le debug)
        $user = $this->one("SELECT * FROM {$this->table} WHERE email = :email AND role = :role LIMIT 1", [
            ':email' => $email,
            ':role' => $role
        ]);

        // Debug: si l'utilisateur existe et le mot de passe correspond
        if ($user) {
            // Vérifier le mot de passe
            if (password_verify($password, $user['mot_de_passe'])) {
                // Vérifier si le compte est actif
                if ($user['statut'] === 'actif') {
                    unset($user['mot_de_passe']);
                    return $user;
                } else {
                    // Compte inactif
                    return null;
                }
            }
        }
        return null;
    }

    // Compter les utilisateurs
    public function compter(): int
    {
        return (int)$this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }
}
