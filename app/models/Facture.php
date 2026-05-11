<?php
class Facture extends Model
{
    public function lister(): array
    {
        return $this->many('SELECT f.*,p.nom patient_nom,p.prenom patient_prenom FROM factures f LEFT JOIN patients p ON p.id=f.patient_id ORDER BY f.id DESC');
    }
    public function listerPourPatient(int $id): array
    {
        return $this->many('SELECT * FROM factures WHERE patient_id=:p ORDER BY id DESC', [':p' => $id]);
    }
    public function listerImpayees(): array
    {
        return $this->many('SELECT f.*,p.nom patient_nom,p.prenom patient_prenom FROM factures f LEFT JOIN patients p ON p.id=f.patient_id WHERE payee=0 ORDER BY f.id DESC');
    }
    public function ajouter(array $d): int
    {
        $this->execSql('INSERT INTO factures(patient_id,type_prestation,description,montant) VALUES(:p,:t,:d,:m)', [':p' => (int)($d['patient'] ?? $d['patient_id'] ?? 0), ':t' => $d['type_prestation'] ?? '', ':d' => $d['description'] ?? '', ':m' => (float)($d['montant'] ?? 0)]);
        return (int)$this->db->lastInsertId();
    }
    public function marquerPayee(int $id): bool
    {
        return $this->execSql('UPDATE factures SET payee=1 WHERE id=:id', [':id' => $id]);
    }
    public function compter(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM factures')->fetchColumn();
    }
    public function totalMontant(): float
    {
        return (float)$this->db->query('SELECT COALESCE(SUM(montant),0) FROM factures')->fetchColumn();
    }

    public function trouver(int $id): ?array
    {
        return $this->one('SELECT * FROM factures WHERE id=:id', [':id' => $id]);
    }
    public function supprimer(int $id): bool
    {
        return $this->execSql('DELETE FROM factures WHERE id=:id', [':id' => $id]);
    }
    public function modifier(int $id, array $d): bool
    {
        $params = [':id' => $id];
        foreach (['patient_id', 'type_prestation', 'description', 'montant', 'payee'] as $k) {
            $v = $d[$k] ?? null;
            if (in_array($k, ['patient_id', 'medecin_id', 'chambre_id', 'infirmier_id', 'facture_id', 'capacite', 'tension_systole', 'tension_diastole', 'pouls', 'saturation', 'respiratoire'], true)) $v = ($v === '' || $v === null) ? null : (int)$v;
            elseif (in_array($k, ['montant', 'prix_jour', 'temperature', 'glycemie', 'poids'], true)) $v = ($v === '' || $v === null) ? null : (float)$v;
            elseif (in_array($k, ['payee'], true)) $v = !empty($v) ? 1 : 0;
            elseif ($v === '') $v = null;
            $params[':' . $k] = $v;
        }
        return $this->execSql('UPDATE factures SET patient_id=:patient_id, type_prestation=:type_prestation, description=:description, montant=:montant, payee=:payee WHERE id=:id', $params);
    }
}
