<?php
class Personnel extends Model
{
    public function lister(): array
    {
        return $this->many('SELECT * FROM personnel ORDER BY id DESC');
    }

    public function listerMedecins(): array
    {
        return $this->many("SELECT * FROM personnel WHERE fonction LIKE '%Médecin%' OR fonction LIKE '%Medecin%' OR fonction LIKE '%medecin%' ORDER BY nom");
    }

    public function trouverParEmail(string $email): ?array
    {
        return $this->one('SELECT * FROM personnel WHERE email=:e LIMIT 1', [':e' => $email]);
    }

    public function ajouter(array $d): int
    {
        $this->execSql('INSERT INTO personnel(nom,prenom,fonction,service,email,telephone) VALUES(:n,:p,:f,:s,:e,:t)', [
            ':n' => $d['nom'] ?? '',
            ':p' => $d['prenom'] ?? '',
            ':f' => $d['fonction'] ?? '',
            ':s' => $d['service'] ?? '',
            ':e' => $d['email'] ?? '',
            ':t' => $d['telephone'] ?? ''
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function modifier(int $id, array $d): bool
    {
        return $this->execSql('UPDATE personnel SET nom=:n, prenom=:p, fonction=:f, service=:s, email=:e, telephone=:t WHERE id=:id', [
            ':id' => $id,
            ':n' => $d['nom'] ?? '',
            ':p' => $d['prenom'] ?? '',
            ':f' => $d['fonction'] ?? '',
            ':s' => $d['service'] ?? '',
            ':e' => $d['email'] ?? '',
            ':t' => $d['telephone'] ?? ''
        ]);
    }

    public function supprimer(int $id): bool
    {
        return $this->execSql('DELETE FROM personnel WHERE id=:id', [':id' => $id]);
    }

    public function compter(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM personnel')->fetchColumn();
    }

    public function trouverParId(int $id): ?array
    {
        return $this->one('SELECT * FROM personnel WHERE id=:id LIMIT 1', [':id' => $id]);
    }
}
