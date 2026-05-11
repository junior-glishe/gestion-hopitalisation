<?php
class Ordonnance extends Model
{
    public function lister(): array
    {
        return $this->many('SELECT o.*,p.nom patient_nom,p.prenom patient_prenom,per.nom medecin_nom FROM ordonnances o LEFT JOIN patients p ON p.id=o.patient_id LEFT JOIN personnel per ON per.id=o.medecin_id ORDER BY o.date_emission DESC');
    }
    public function listerPourPatient(int $id): array
    {
        return $this->many('SELECT * FROM ordonnances WHERE patient_id=:p ORDER BY date_emission DESC', [':p' => $id]);
    }
    public function ajouter(array $d): int
    {
        $contenu = $d['contenu'] ?? '';
        if (!$contenu) {
            $parts = [];
            for ($i = 1; $i <= 6; $i++) {
                if (!empty($d["medicament$i"])) $parts[] = '• ' . $d["medicament$i"] . (!empty($d["posologie$i"]) ? ' — ' . $d["posologie$i"] : '') . (!empty($d["voie$i"]) ? ' (' . $d["voie$i"] . ')' : '') . (!empty($d["duree$i"]) ? ' pendant ' . $d["duree$i"] : '');
            }
            if (!empty($d['instructions'])) $parts[] = 'Instructions : ' . $d['instructions'];
            $contenu = implode("\n", $parts);
        }
        $this->execSql('INSERT INTO ordonnances(patient_id,medecin_id,contenu) VALUES(:p,:m,:c)', [':p' => (int)($d['patient'] ?? $d['patient_id'] ?? 0), ':m' => !empty($d['medecin_id']) ? (int)$d['medecin_id'] : null, ':c' => $contenu]);
        return (int)$this->db->lastInsertId();
    }

    public function trouver(int $id): ?array
    {
        return $this->one('SELECT * FROM ordonnances WHERE id=:id', [':id' => $id]);
    }
    public function supprimer(int $id): bool
    {
        return $this->execSql('DELETE FROM ordonnances WHERE id=:id', [':id' => $id]);
    }
    public function modifier(int $id, array $d): bool
    {
        $params = [':id' => $id];
        foreach (['patient_id', 'medecin_id', 'contenu'] as $k) {
            $v = $d[$k] ?? null;
            if (in_array($k, ['patient_id', 'medecin_id', 'chambre_id', 'infirmier_id', 'facture_id', 'capacite', 'tension_systole', 'tension_diastole', 'pouls', 'saturation', 'respiratoire'], true)) $v = ($v === '' || $v === null) ? null : (int)$v;
            elseif (in_array($k, ['montant', 'prix_jour', 'temperature', 'glycemie', 'poids'], true)) $v = ($v === '' || $v === null) ? null : (float)$v;
            elseif (in_array($k, ['payee'], true)) $v = !empty($v) ? 1 : 0;
            elseif ($v === '') $v = null;
            $params[':' . $k] = $v;
        }
        return $this->execSql('UPDATE ordonnances SET patient_id=:patient_id, medecin_id=:medecin_id, contenu=:contenu WHERE id=:id', $params);
    }
}
