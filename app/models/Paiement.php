<?php
class Paiement extends Model
{
    public function lister(): array
    {
        return $this->many('SELECT pa.*,f.patient_id,p.nom patient_nom,p.prenom patient_prenom FROM paiements pa LEFT JOIN factures f ON f.id=pa.facture_id LEFT JOIN patients p ON p.id=f.patient_id ORDER BY pa.date_paiement DESC');
    }
    public function ajouter(array $d): int
    {
        $this->execSql('INSERT INTO paiements(facture_id,montant,mode_paiement,reference,date_paiement) VALUES(:f,:m,:mp,:r,:dp)', [':f' => (int)($d['facture'] ?? $d['facture_id'] ?? 0), ':m' => (float)($d['montant'] ?? 0), ':mp' => $d['mode_paiement'] ?? '', ':r' => $d['reference'] ?? '', ':dp' => ($d['date_paiement'] ?? '') ?: date('Y-m-d H:i:s')]);
        return (int)$this->db->lastInsertId();
    }

    public function trouver(int $id): ?array
    {
        return $this->one('SELECT * FROM paiements WHERE id=:id', [':id' => $id]);
    }
    public function supprimer(int $id): bool
    {
        return $this->execSql('DELETE FROM paiements WHERE id=:id', [':id' => $id]);
    }
    public function modifier(int $id, array $d): bool
    {
        $params = [':id' => $id];
        foreach (['facture_id', 'montant', 'mode_paiement', 'reference'] as $k) {
            $v = $d[$k] ?? null;
            if (in_array($k, ['patient_id', 'medecin_id', 'chambre_id', 'infirmier_id', 'facture_id', 'capacite', 'tension_systole', 'tension_diastole', 'pouls', 'saturation', 'respiratoire'], true)) $v = ($v === '' || $v === null) ? null : (int)$v;
            elseif (in_array($k, ['montant', 'prix_jour', 'temperature', 'glycemie', 'poids'], true)) $v = ($v === '' || $v === null) ? null : (float)$v;
            elseif (in_array($k, ['payee'], true)) $v = !empty($v) ? 1 : 0;
            elseif ($v === '') $v = null;
            $params[':' . $k] = $v;
        }
        return $this->execSql('UPDATE paiements SET facture_id=:facture_id, montant=:montant, mode_paiement=:mode_paiement, reference=:reference WHERE id=:id', $params);
    }
}
