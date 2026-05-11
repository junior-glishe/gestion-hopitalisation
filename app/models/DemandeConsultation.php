<?php
class DemandeConsultation extends Model
{
    public function lister(): array
    {
        return $this->many('SELECT d.*,p.nom patient_nom,p.prenom patient_prenom FROM demandes_consultation d LEFT JOIN patients p ON p.id=d.patient_id ORDER BY d.cree_le DESC');
    }
    public function listerPourPatient(int $id): array
    {
        return $this->many('SELECT * FROM demandes_consultation WHERE patient_id=:p ORDER BY cree_le DESC', [':p' => $id]);
    }
    public function ajouter(array $d): int
    {
        $motif = trim(($d['motif'] ?? '') . (!empty($d['antecedents']) ? "\nAntécédents: " . $d['antecedents'] : '') . (!empty($d['traitements']) ? "\nTraitements: " . $d['traitements'] : ''));
        $this->execSql('INSERT INTO demandes_consultation(patient_id,service,medecin_id,date_souhaitee,motif) VALUES(:p,:s,:m,:ds,:o)', [':p' => (int)($d['patient_id'] ?? 0), ':s' => $d['service'] ?? '', ':m' => !empty($d['medecin']) ? (int)$d['medecin'] : null, ':ds' => ($d['date_admission'] ?? '') ?: null, ':o' => $motif]);
        return (int)$this->db->lastInsertId();
    }

    public function trouver(int $id): ?array
    {
        return $this->one('SELECT * FROM demandes_consultation WHERE id=:id', [':id' => $id]);
    }
    public function supprimer(int $id): bool
    {
        return $this->execSql('DELETE FROM demandes_consultation WHERE id=:id', [':id' => $id]);
    }
    public function modifier(int $id, array $d): bool
    {
        $params = [':id' => $id];
        foreach (['service', 'medecin_id', 'date_souhaitee', 'motif', 'statut'] as $k) {
            $v = $d[$k] ?? null;
            if (in_array($k, ['patient_id', 'medecin_id', 'chambre_id', 'infirmier_id', 'facture_id', 'capacite', 'tension_systole', 'tension_diastole', 'pouls', 'saturation', 'respiratoire'], true)) $v = ($v === '' || $v === null) ? null : (int)$v;
            elseif (in_array($k, ['montant', 'prix_jour', 'temperature', 'glycemie', 'poids'], true)) $v = ($v === '' || $v === null) ? null : (float)$v;
            elseif (in_array($k, ['payee'], true)) $v = !empty($v) ? 1 : 0;
            elseif ($v === '') $v = null;
            $params[':' . $k] = $v;
        }
        return $this->execSql('UPDATE demandes_consultation SET service=:service, medecin_id=:medecin_id, date_souhaitee=:date_souhaitee, motif=:motif, statut=:statut WHERE id=:id', $params);
    }
}
