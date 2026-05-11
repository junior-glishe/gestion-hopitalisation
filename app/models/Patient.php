<?php
class Patient extends Model {
    public function lister(): array { return $this->many('SELECT * FROM patients ORDER BY id DESC'); }
    public function trouver(int $id): ?array { return $this->one('SELECT * FROM patients WHERE id=:id', [':id'=>$id]); }
    public function trouverParUserId(int $userId): ?array { return $this->one('SELECT * FROM patients WHERE user_id=:u LIMIT 1', [':u'=>$userId]); }
    public function ajouter(array $d): int {
        $sexe = $d['sexe'] ?? $d['genre'] ?? 'M'; if ($sexe === 'Homme') $sexe='M'; if ($sexe === 'Femme') $sexe='F';
        $this->execSql('INSERT INTO patients(user_id,nom,prenom,date_naissance,sexe,email,telephone,adresse,groupe_sanguin,assurance,contact_urgence) VALUES(:u,:n,:p,:dn,:s,:e,:t,:a,:g,:as,:c)', [':u'=>!empty($d['user_id'])?(int)$d['user_id']:null,':n'=>trim($d['nom']??''),':p'=>trim($d['prenom']??''),':dn'=>($d['date_naissance']??'')?:null,':s'=>in_array($sexe,['M','F'])?$sexe:'M',':e'=>$d['email']??null,':t'=>$d['telephone']??null,':a'=>$d['adresse']??null,':g'=>$d['groupe_sanguin']??null,':as'=>$d['assurance']??null,':c'=>$d['contact_urgence']??null]);
        return (int)$this->db->lastInsertId();
    }
    public function modifier(int $id, array $d): bool {
        $sexe = $d['sexe'] ?? $d['genre'] ?? 'M'; if ($sexe === 'Homme') $sexe='M'; if ($sexe === 'Femme') $sexe='F';
        return $this->execSql('UPDATE patients SET nom=:n,prenom=:p,date_naissance=:dn,sexe=:s,email=:e,telephone=:t,adresse=:a,groupe_sanguin=:g,assurance=:as,contact_urgence=:c WHERE id=:id',
            [':id'=>$id,':n'=>trim($d['nom']??''),':p'=>trim($d['prenom']??''),':dn'=>($d['date_naissance']??'')?:null,':s'=>in_array($sexe,['M','F'])?$sexe:'M',':e'=>$d['email']??null,':t'=>$d['telephone']??null,':a'=>$d['adresse']??null,':g'=>$d['groupe_sanguin']??null,':as'=>$d['assurance']??null,':c'=>$d['contact_urgence']??null]);
    }
    public function supprimer(int $id): bool { return $this->execSql('DELETE FROM patients WHERE id=:id', [':id'=>$id]); }
    public function compter(): int { return (int)$this->db->query('SELECT COUNT(*) FROM patients')->fetchColumn(); }
}
