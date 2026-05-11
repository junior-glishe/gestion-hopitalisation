<?php
class Soin extends Model {
    public function lister(): array { return $this->many('SELECT s.*,p.nom patient_nom,p.prenom patient_prenom FROM soins s LEFT JOIN patients p ON p.id=s.patient_id ORDER BY s.date_soin DESC'); }
    public function listerPourPatient(int $id): array { return $this->many('SELECT * FROM soins WHERE patient_id=:p ORDER BY date_soin DESC', [':p'=>$id]); }
    public function ajouter(array $d): int { $date=trim(($d['date']??date('Y-m-d')).' '.(($d['heure']??'')?:date('H:i'))); $proch=!empty($d['prochain_soin'])?trim($d['prochain_soin'].' '.(($d['prochain_heure']??'')?:'00:00')):null; $this->execSql('INSERT INTO soins(patient_id,infirmier_id,type_soin,description,observation,date_soin,prochain_soin) VALUES(:p,:i,:t,:d,:o,:ds,:ps)', [':p'=>(int)($d['patient']??0),':i'=>!empty($d['infirmier_id'])?(int)$d['infirmier_id']:null,':t'=>$d['type_soin']??'',':d'=>$d['description']??'',':o'=>$d['observation']??'',':ds'=>$date,':ps'=>$proch]); return (int)$this->db->lastInsertId(); }

    public function trouver(int $id): ?array { return $this->one('SELECT * FROM soins WHERE id=:id', [':id'=>$id]); }
    public function supprimer(int $id): bool { return $this->execSql('DELETE FROM soins WHERE id=:id', [':id'=>$id]); }
    public function modifier(int $id, array $d): bool {
        $params = [':id'=>$id];
        foreach (['patient_id','type_soin','description','observation'] as $k) {
            $v = $d[$k] ?? null;
            if (in_array($k, ['patient_id','medecin_id','chambre_id','infirmier_id','facture_id','capacite','tension_systole','tension_diastole','pouls','saturation','respiratoire'], true)) $v = ($v===''||$v===null)?null:(int)$v;
            elseif (in_array($k, ['montant','prix_jour','temperature','glycemie','poids'], true)) $v = ($v===''||$v===null)?null:(float)$v;
            elseif (in_array($k, ['payee'], true)) $v = !empty($v)?1:0;
            elseif ($v==='') $v = null;
            $params[':'.$k] = $v;
        }
        return $this->execSql('UPDATE soins SET patient_id=:patient_id, type_soin=:type_soin, description=:description, observation=:observation WHERE id=:id', $params);
    }

}
