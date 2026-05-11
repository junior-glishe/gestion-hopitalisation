<?php
class Hospitalisation extends Model
{
    public function lister(): array
    {
        return $this->many('SELECT h.*,p.nom patient_nom,p.prenom patient_prenom,c.numero chambre_numero FROM hospitalisations h LEFT JOIN patients p ON p.id=h.patient_id LEFT JOIN chambres c ON c.id=h.chambre_id ORDER BY h.date_admission DESC');
    }
    public function ajouter(array $d): int
    {
        $this->execSql('INSERT INTO hospitalisations(patient_id,medecin_id,chambre_id,date_admission,motif,diagnostic) VALUES(:p,:m,:c,:da,:mot,:diag)', [':p' => (int)($d['patient'] ?? 0), ':m' => !empty($d['medecin_id']) ? (int)$d['medecin_id'] : (!empty($d['medecin']) ? (int)$d['medecin'] : null), ':c' => !empty($d['chambre']) ? (int)$d['chambre'] : null, ':da' => ($d['date_admission'] ?? '') ?: date('Y-m-d H:i:s'), ':mot' => $d['motif'] ?? '', ':diag' => $d['diagnostic'] ?? $d['notes'] ?? '']);
        return (int)$this->db->lastInsertId();
    }
    public function autoriserSortie(int $patientId, string $date, string $obs = ''): bool
    {
        (new Chambre())->libererParPatient($patientId);
        return $this->execSql("UPDATE hospitalisations SET date_sortie=:d, statut='sortie', diagnostic=CONCAT(IFNULL(diagnostic,''),'\n[Sortie] ',:o) WHERE patient_id=:p AND statut='en_cours'", [':d' => $date, ':o' => $obs, ':p' => $patientId]);
    }

    public function trouver(int $id): ?array
    {
        return $this->one('SELECT * FROM hospitalisations WHERE id=:id', [':id' => $id]);
    }
    public function supprimer(int $id): bool
    {
        return $this->execSql('DELETE FROM hospitalisations WHERE id=:id', [':id' => $id]);
    }
    public function modifier(int $id, array $d): bool
    {
        $params = [':id' => $id];
        foreach (['patient_id', 'medecin_id', 'chambre_id', 'date_admission', 'motif', 'diagnostic', 'statut'] as $k) {
            $v = $d[$k] ?? null;
            if (in_array($k, ['patient_id', 'medecin_id', 'chambre_id', 'infirmier_id', 'facture_id', 'capacite', 'tension_systole', 'tension_diastole', 'pouls', 'saturation', 'respiratoire'], true)) $v = ($v === '' || $v === null) ? null : (int)$v;
            elseif (in_array($k, ['montant', 'prix_jour', 'temperature', 'glycemie', 'poids'], true)) $v = ($v === '' || $v === null) ? null : (float)$v;
            elseif (in_array($k, ['payee'], true)) $v = !empty($v) ? 1 : 0;
            elseif ($v === '') $v = null;
            $params[':' . $k] = $v;
        }
        return $this->execSql('UPDATE hospitalisations SET patient_id=:patient_id, medecin_id=:medecin_id, chambre_id=:chambre_id, date_admission=:date_admission, motif=:motif, diagnostic=:diagnostic, statut=:statut WHERE id=:id', $params);
    }
}
