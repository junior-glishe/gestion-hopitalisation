<?php
class RendezVous extends Model {
    public function lister(): array { return $this->many('SELECT r.*,p.nom patient_nom,p.prenom patient_prenom,per.nom medecin_nom,per.prenom medecin_prenom FROM rendez_vous r LEFT JOIN patients p ON p.id=r.patient_id LEFT JOIN personnel per ON per.id=r.medecin_id ORDER BY r.date_rdv DESC'); }
    public function listerPourPatient(int $id): array { return $this->many('SELECT r.*,per.nom medecin_nom,per.prenom medecin_prenom FROM rendez_vous r LEFT JOIN personnel per ON per.id=r.medecin_id WHERE r.patient_id=:p ORDER BY r.date_rdv DESC', [':p'=>$id]); }
    public function ajouter(array $d): int { $dt=$d['date_rdv']??trim(($d['date']??'').' '.(($d['heure']??'')?:'00:00')); $this->execSql('INSERT INTO rendez_vous(patient_id,medecin_id,date_rdv,motif) VALUES(:p,:m,:d,:o)', [':p'=>(int)($d['patient']??$d['patient_id']??0),':m'=>!empty($d['medecin'])?(int)$d['medecin']:(!empty($d['medecin_id'])?(int)$d['medecin_id']:null),':d'=>$dt?:date('Y-m-d H:i:s'),':o'=>$d['motif']??'']); return (int)$this->db->lastInsertId(); }

    public function trouver(int $id): ?array { return $this->one('SELECT * FROM rendez_vous WHERE id=:id', [':id'=>$id]); }
    public function supprimer(int $id): bool { return $this->execSql('DELETE FROM rendez_vous WHERE id=:id', [':id'=>$id]); }
    public function modifier(int $id, array $d): bool {
        $params = [':id'=>$id];
        foreach (['patient_id','medecin_id','date_rdv','motif','statut'] as $k) {
            $v = $d[$k] ?? null;
            if (in_array($k, ['patient_id','medecin_id','chambre_id','infirmier_id','facture_id','capacite','tension_systole','tension_diastole','pouls','saturation','respiratoire'], true)) $v = ($v===''||$v===null)?null:(int)$v;
            elseif (in_array($k, ['montant','prix_jour','temperature','glycemie','poids'], true)) $v = ($v===''||$v===null)?null:(float)$v;
            elseif (in_array($k, ['payee'], true)) $v = !empty($v)?1:0;
            elseif ($v==='') $v = null;
            $params[':'.$k] = $v;
        }
        return $this->execSql('UPDATE rendez_vous SET patient_id=:patient_id, medecin_id=:medecin_id, date_rdv=:date_rdv, motif=:motif, statut=:statut WHERE id=:id', $params);
    }

}
