<?php
class Consultation extends Model
{
    public function lister(): array
    {
        return $this->many('SELECT c.*,p.nom patient_nom,p.prenom patient_prenom,per.nom medecin_nom,per.prenom medecin_prenom FROM consultations c LEFT JOIN patients p ON p.id=c.patient_id LEFT JOIN personnel per ON per.id=c.medecin_id ORDER BY c.date_consultation DESC');
    }
    public function listerPourPatient(int $id): array
    {
        return $this->many('SELECT c.*,per.nom medecin_nom,per.prenom medecin_prenom FROM consultations c LEFT JOIN personnel per ON per.id=c.medecin_id WHERE c.patient_id=:p ORDER BY c.date_consultation DESC', [':p' => $id]);
    }
    public function ajouter(array $d): int
    {
        $this->execSql('INSERT INTO consultations(patient_id,medecin_id,type_diagnostic,diagnostic,observations) VALUES(:p,:m,:t,:d,:o)', [':p' => (int)($d['patient'] ?? $d['patient_id'] ?? 0), ':m' => !empty($d['medecin_id']) ? (int)$d['medecin_id'] : null, ':t' => $d['type_diagnostic'] ?? 'Consultation', ':d' => $d['diagnostic'] ?? '', ':o' => $d['observations'] ?? $d['notes'] ?? '']);
        return (int)$this->db->lastInsertId();
    }

    public function trouver(int $id): ?array
    {
        return $this->one('SELECT * FROM consultations WHERE id=:id', [':id' => $id]);
    }
    public function supprimer(int $id): bool
    {
        return $this->execSql('DELETE FROM consultations WHERE id=:id', [':id' => $id]);
    }
    public function modifier(int $id, array $d): bool
    {
        $params = [':id' => $id];
        foreach (['patient_id', 'medecin_id', 'type_diagnostic', 'diagnostic', 'observations'] as $k) {
            $v = $d[$k] ?? null;
            if (in_array($k, ['patient_id', 'medecin_id', 'chambre_id', 'infirmier_id', 'facture_id', 'capacite', 'tension_systole', 'tension_diastole', 'pouls', 'saturation', 'respiratoire'], true)) $v = ($v === '' || $v === null) ? null : (int)$v;
            elseif (in_array($k, ['montant', 'prix_jour', 'temperature', 'glycemie', 'poids'], true)) $v = ($v === '' || $v === null) ? null : (float)$v;
            elseif (in_array($k, ['payee'], true)) $v = !empty($v) ? 1 : 0;
            elseif ($v === '') $v = null;
            $params[':' . $k] = $v;
        }
        return $this->execSql('UPDATE consultations SET patient_id=:patient_id, medecin_id=:medecin_id, type_diagnostic=:type_diagnostic, diagnostic=:diagnostic, observations=:observations WHERE id=:id', $params);
    }
}
