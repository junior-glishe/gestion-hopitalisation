<?php
class Urgence extends Model {
    public function lister(): array { return $this->many('SELECT u.*,p.nom patient_nom,p.prenom patient_prenom FROM urgences u LEFT JOIN patients p ON p.id=u.patient_id ORDER BY u.cree_le DESC'); }
    public function ajouter(array $d): int { $niveau=$d['niveau']??'moyen'; if($niveau==='modere')$niveau='moyen'; if($niveau==='important')$niveau='eleve'; $desc=trim(($d['description']??'').(!empty($d['constantes'])?"\nConstantes: ".$d['constantes']:'')); $this->execSql('INSERT INTO urgences(patient_id,infirmier_id,medecin_id,niveau,description,action) VALUES(:p,:i,:m,:n,:d,:a)', [':p'=>(int)($d['patient']??0),':i'=>!empty($d['infirmier_id'])?(int)$d['infirmier_id']:null,':m'=>!empty($d['medecin'])?(int)$d['medecin']:null,':n'=>in_array($niveau,['faible','moyen','eleve','critique'])?$niveau:'moyen',':d'=>$desc,':a'=>$d['action']??'']); return (int)$this->db->lastInsertId(); }

    public function trouver(int $id): ?array { return $this->one('SELECT * FROM urgences WHERE id=:id', [':id'=>$id]); }
    public function supprimer(int $id): bool { return $this->execSql('DELETE FROM urgences WHERE id=:id', [':id'=>$id]); }
    public function modifier(int $id, array $d): bool {
        $params = [':id'=>$id];
        foreach (['patient_id','niveau','description','action'] as $k) {
            $v = $d[$k] ?? null;
            if (in_array($k, ['patient_id','medecin_id','chambre_id','infirmier_id','facture_id','capacite','tension_systole','tension_diastole','pouls','saturation','respiratoire'], true)) $v = ($v===''||$v===null)?null:(int)$v;
            elseif (in_array($k, ['montant','prix_jour','temperature','glycemie','poids'], true)) $v = ($v===''||$v===null)?null:(float)$v;
            elseif (in_array($k, ['payee'], true)) $v = !empty($v)?1:0;
            elseif ($v==='') $v = null;
            $params[':'.$k] = $v;
        }
        return $this->execSql('UPDATE urgences SET patient_id=:patient_id, niveau=:niveau, description=:description, action=:action WHERE id=:id', $params);
    }

}
