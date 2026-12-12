<?php
class DuplicateEmailException extends RuntimeException {}
class InvalidSalaryException extends InvalidArgumentException {}
class RecordRepository {
    private string $table;
    private string $name;
    public function __construct(private PDO $pdo,private bool $employee=false) { $this->table=$employee?'employees':'students'; $this->name=$employee?'full_name':'name'; }
    public function find(int $id): ?array { $s=$this->pdo->prepare("SELECT * FROM {$this->table} WHERE id=:id"); $s->execute(['id'=>$id]); return $s->fetch()?:null; }
    public function create(array $data): int { $cols=array_keys($data); $sql="INSERT INTO {$this->table} (".implode(',',$cols).') VALUES (:'.implode(',:',$cols).')'; $this->write($sql,$data); return (int)$this->pdo->lastInsertId(); }
    public function update(int $id,array $data): void { $sets=[]; foreach($data as $col=>$value)$sets[]=$col.'=:'.$col; $this->write("UPDATE {$this->table} SET ".implode(',',$sets).' WHERE id=:id',$data+['id'=>$id]); }
    public function delete(int $id): void { $s=$this->pdo->prepare("DELETE FROM {$this->table} WHERE id=:id"); $s->execute(['id'=>$id]); }
    private function write(string $sql,array $data): void {
        try { $s=$this->pdo->prepare($sql); $s->execute($data); }
        catch(PDOException $e) { if(($e->errorInfo[1]??null)===1062)throw new DuplicateEmailException('This email is already registered.',0,$e); throw $e; }
    }
    public function search(string $q,string $department,string $sort,string $direction,int $page,int $perPage,bool $extended=false): array {
        $columns=[$this->name,'email']; if($extended)$columns[]=$this->employee?'position':'department';
        $where=[]; $params=[];
        if($q!=='') { $parts=[]; foreach($columns as $i=>$col) { $parts[]="$col LIKE :q$i"; $params['q'.$i]='%'.$q.'%'; } $where[]='('.implode(' OR ',$parts).')'; }
        if($department!=='') { $where[]='department=:department'; $params['department']=$department; }
        $where=$where?' WHERE '.implode(' AND ',$where):'';
        $count=$this->pdo->prepare("SELECT COUNT(*) FROM {$this->table}$where"); $count->execute($params); $total=(int)$count->fetchColumn();
        $pages=max(1,(int)ceil($total/$perPage)); $page=min(max(1,$page),$pages); $offset=($page-1)*$perPage;
        $sorts=['name'=>$this->name,'email'=>'email','salary'=>$this->employee?'salary':$this->name,'created_at'=>'created_at'];
        $order=$sorts[$sort]??$this->name; $direction=$direction==='DESC'?'DESC':'ASC';
        $stmt=$this->pdo->prepare("SELECT * FROM {$this->table}$where ORDER BY $order $direction,id $direction LIMIT :limit OFFSET :offset");
        foreach($params as $k=>$v)$stmt->bindValue(':'.$k,$v,PDO::PARAM_STR);
        $stmt->bindValue(':limit',$perPage,PDO::PARAM_INT); $stmt->bindValue(':offset',$offset,PDO::PARAM_INT); $stmt->execute();
        return ['rows'=>$stmt->fetchAll(),'total'=>$total,'pages'=>$pages,'page'=>$page,'offset'=>$offset];
    }
}
class StudentRepository extends RecordRepository { public function __construct(PDO $pdo) { parent::__construct($pdo,false); } }
class EmployeeRepository extends RecordRepository { public function __construct(PDO $pdo) { parent::__construct($pdo,true); } }
