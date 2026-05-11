<?php
class Chambre extends Model
{
    public function lister(): array
    {
        return $this->many('SELECT c.*,p.nom patient_nom,p.prenom patient_prenom FROM chambres c LEFT JOIN patients p ON p.id=c.patient_id ORDER BY c.numero');
    }
    public function listerLibres(): array
    {
        return $this->many('SELECT * FROM chambres WHERE occupee=0 ORDER BY numero');
    }
    public function affecter(int $chambreId, int $patientId): bool
    {
        return $this->execSql('UPDATE chambres SET occupee=1, patient_id=:p WHERE id=:id', [':p' => $patientId, ':id' => $chambreId]);
    }
    public function libererParPatient(int $patientId): bool
    {
        return $this->execSql('UPDATE chambres SET occupee=0, patient_id=NULL WHERE patient_id=:p', [':p' => $patientId]);
    }

    public function trouver(int $id): ?array
    {
        return $this->one('SELECT * FROM chambres WHERE id=:id', [':id' => $id]);
    }
    public function supprimer(int $id): bool
    {
        return $this->execSql('DELETE FROM chambres WHERE id=:id', [':id' => $id]);
    }
    public function modifier(int $id, array $d): bool
    {
        $params = [':id' => $id];
        foreach (['numero', 'type', 'capacite', 'prix_jour'] as $k) {
            $v = $d[$k] ?? null;
            if (in_array($k, ['patient_id', 'medecin_id', 'chambre_id', 'infirmier_id', 'facture_id', 'capacite', 'tension_systole', 'tension_diastole', 'pouls', 'saturation', 'respiratoire'], true)) $v = ($v === '' || $v === null) ? null : (int)$v;
            elseif (in_array($k, ['montant', 'prix_jour', 'temperature', 'glycemie', 'poids'], true)) $v = ($v === '' || $v === null) ? null : (float)$v;
            elseif (in_array($k, ['payee'], true)) $v = !empty($v) ? 1 : 0;
            elseif ($v === '') $v = null;
            $params[':' . $k] = $v;
        }
        return $this->execSql('UPDATE chambres SET numero=:numero, type=:type, capacite=:capacite, prix_jour=:prix_jour WHERE id=:id', $params);
    }
}
