<?php
class DemandeSortie extends Model
{
    public function lister(): array
    {
        return $this->many('SELECT d.*,p.nom patient_nom,p.prenom patient_prenom FROM demandes_sortie d LEFT JOIN patients p ON p.id=d.patient_id ORDER BY d.cree_le DESC');
    }
    public function listerPourPatient(int $id): array
    {
        return $this->many('SELECT * FROM demandes_sortie WHERE patient_id=:p ORDER BY cree_le DESC', [':p' => $id]);
    }
    public function ajouter(array $d): int
    {
        $this->execSql('INSERT INTO demandes_sortie(patient_id,date_sortie,motif,adresse_sortie,transport,contact_nom,contact_tel) VALUES(:p,:ds,:m,:a,:t,:cn,:ct)', [':p' => (int)($d['patient_id'] ?? 0), ':ds' => ($d['date_sortie'] ?? '') ?: date('Y-m-d H:i:s'), ':m' => $d['motif'] ?? '', ':a' => $d['adresse_sortie'] ?? '', ':t' => $d['transport'] ?? '', ':cn' => $d['contact_nom'] ?? '', ':ct' => $d['contact_tel'] ?? '']);
        return (int)$this->db->lastInsertId();
    }

    public function trouver(int $id): ?array
    {
        return $this->one('SELECT * FROM demandes_sortie WHERE id=:id', [':id' => $id]);
    }
    public function supprimer(int $id): bool
    {
        return $this->execSql('DELETE FROM demandes_sortie WHERE id=:id', [':id' => $id]);
    }
    public function modifier(int $id, array $d): bool
    {
        $params = [':id' => $id];
        foreach (['date_sortie', 'motif', 'adresse_sortie', 'transport', 'contact_nom', 'contact_tel', 'statut'] as $k) {
            $v = $d[$k] ?? null;
            if (in_array($k, ['patient_id', 'medecin_id', 'chambre_id', 'infirmier_id', 'facture_id', 'capacite', 'tension_systole', 'tension_diastole', 'pouls', 'saturation', 'respiratoire'], true)) $v = ($v === '' || $v === null) ? null : (int)$v;
            elseif (in_array($k, ['montant', 'prix_jour', 'temperature', 'glycemie', 'poids'], true)) $v = ($v === '' || $v === null) ? null : (float)$v;
            elseif (in_array($k, ['payee'], true)) $v = !empty($v) ? 1 : 0;
            elseif ($v === '') $v = null;
            $params[':' . $k] = $v;
        }
        return $this->execSql('UPDATE demandes_sortie SET date_sortie=:date_sortie, motif=:motif, adresse_sortie=:adresse_sortie, transport=:transport, contact_nom=:contact_nom, contact_tel=:contact_tel, statut=:statut WHERE id=:id', $params);
    }
}
