<?php
class ConstantesVitales extends Model
{
    public function lister(): array
    {
        return $this->many('SELECT v.*,p.nom patient_nom,p.prenom patient_prenom FROM constantes_vitales v LEFT JOIN patients p ON p.id=v.patient_id ORDER BY v.date_mesure DESC');
    }
    public function listerPourPatient(int $id): array
    {
        return $this->many('SELECT * FROM constantes_vitales WHERE patient_id=:p ORDER BY date_mesure DESC', [':p' => $id]);
    }
    public function ajouter(array $d): int
    {
        $this->execSql('INSERT INTO constantes_vitales(patient_id,infirmier_id,temperature,tension_systole,tension_diastole,pouls,saturation,glycemie,poids,respiratoire,observations) VALUES(:p,:i,:te,:ts,:td,:po,:sa,:g,:w,:r,:o)', [':p' => (int)($d['patient'] ?? 0), ':i' => !empty($d['infirmier_id']) ? (int)$d['infirmier_id'] : null, ':te' => ($d['temperature'] ?? '') ?: null, ':ts' => ($d['tension_systole'] ?? '') ?: null, ':td' => ($d['tension_diastole'] ?? '') ?: null, ':po' => ($d['pouls'] ?? '') ?: null, ':sa' => ($d['saturation'] ?? '') ?: null, ':g' => ($d['glycemie'] ?? '') ?: null, ':w' => ($d['poids'] ?? '') ?: null, ':r' => ($d['respiratoire'] ?? '') ?: null, ':o' => $d['observations'] ?? '']);
        return (int)$this->db->lastInsertId();
    }

    public function trouver(int $id): ?array
    {
        return $this->one('SELECT * FROM constantes_vitales WHERE id=:id', [':id' => $id]);
    }
    public function supprimer(int $id): bool
    {
        return $this->execSql('DELETE FROM constantes_vitales WHERE id=:id', [':id' => $id]);
    }
    public function modifier(int $id, array $d): bool
    {
        $params = [':id' => $id];
        foreach (['patient_id', 'temperature', 'tension_systole', 'tension_diastole', 'pouls', 'saturation', 'glycemie', 'poids', 'respiratoire', 'observations'] as $k) {
            $v = $d[$k] ?? null;
            if (in_array($k, ['patient_id', 'medecin_id', 'chambre_id', 'infirmier_id', 'facture_id', 'capacite', 'tension_systole', 'tension_diastole', 'pouls', 'saturation', 'respiratoire'], true)) $v = ($v === '' || $v === null) ? null : (int)$v;
            elseif (in_array($k, ['montant', 'prix_jour', 'temperature', 'glycemie', 'poids'], true)) $v = ($v === '' || $v === null) ? null : (float)$v;
            elseif (in_array($k, ['payee'], true)) $v = !empty($v) ? 1 : 0;
            elseif ($v === '') $v = null;
            $params[':' . $k] = $v;
        }
        return $this->execSql('UPDATE constantes_vitales SET patient_id=:patient_id, temperature=:temperature, tension_systole=:tension_systole, tension_diastole=:tension_diastole, pouls=:pouls, saturation=:saturation, glycemie=:glycemie, poids=:poids, respiratoire=:respiratoire, observations=:observations WHERE id=:id', $params);
    }
}
