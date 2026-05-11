<?php
class Examen extends Model
{
    public function lister(): array
    {
        return $this->many('SELECT e.*,p.nom patient_nom,p.prenom patient_prenom FROM examens e LEFT JOIN patients p ON p.id=e.patient_id ORDER BY e.date_demande DESC');
    }
    public function listerPourPatient(int $id): array
    {
        return $this->many('SELECT * FROM examens WHERE patient_id=:p ORDER BY date_demande DESC', [':p' => $id]);
    }
    public function ajouter(array $d): int
    {
        $this->execSql('INSERT INTO examens(patient_id,medecin_id,type_examen,indications,date_examen) VALUES(:p,:m,:t,:i,:de)', [':p' => (int)($d['patient'] ?? $d['patient_id'] ?? 0), ':m' => !empty($d['medecin_id']) ? (int)$d['medecin_id'] : null, ':t' => $d['examen1'] ?? $d['type_examen'] ?? $d['examen'] ?? '', ':i' => $d['indications1'] ?? $d['indications'] ?? '', ':de' => ($d['date_examen1'] ?? $d['date_examen'] ?? '') ?: null]);
        return (int)$this->db->lastInsertId();
    }
    public function ajouterInterpretation(array $d): int
    {
        $res = 'Rythme: ' . ($d['rythme'] ?? '') . "\nFréquence: " . ($d['frequence'] ?? '') . "\nInterprétation: " . ($d['interpretation'] ?? '') . "\nConclusion: " . ($d['conclusion'] ?? '');
        $this->execSql("INSERT INTO examens(patient_id,medecin_id,type_examen,resultat,statut) VALUES(:p,:m,'ECG',:r,'interprete')", [':p' => (int)($d['patient'] ?? $d['patient_id'] ?? $d['examen'] ?? 0), ':m' => !empty($d['medecin_id']) ? (int)$d['medecin_id'] : null, ':r' => $res]);
        return (int)$this->db->lastInsertId();
    }

    public function trouver(int $id): ?array
    {
        return $this->one('SELECT * FROM examens WHERE id=:id', [':id' => $id]);
    }
    public function supprimer(int $id): bool
    {
        return $this->execSql('DELETE FROM examens WHERE id=:id', [':id' => $id]);
    }
    public function modifier(int $id, array $d): bool
    {
        $params = [':id' => $id];
        foreach (['patient_id', 'medecin_id', 'type_examen', 'indications', 'resultat', 'date_examen', 'statut'] as $k) {
            $v = $d[$k] ?? null;
            if (in_array($k, ['patient_id', 'medecin_id', 'chambre_id', 'infirmier_id', 'facture_id', 'capacite', 'tension_systole', 'tension_diastole', 'pouls', 'saturation', 'respiratoire'], true)) $v = ($v === '' || $v === null) ? null : (int)$v;
            elseif (in_array($k, ['montant', 'prix_jour', 'temperature', 'glycemie', 'poids'], true)) $v = ($v === '' || $v === null) ? null : (float)$v;
            elseif (in_array($k, ['payee'], true)) $v = !empty($v) ? 1 : 0;
            elseif ($v === '') $v = null;
            $params[':' . $k] = $v;
        }
        return $this->execSql('UPDATE examens SET patient_id=:patient_id, medecin_id=:medecin_id, type_examen=:type_examen, indications=:indications, resultat=:resultat, date_examen=:date_examen, statut=:statut WHERE id=:id', $params);
    }
}
