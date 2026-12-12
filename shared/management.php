<?php
require_once __DIR__.'/bootstrap.php';
require_once __DIR__.'/Database.php';
require_once __DIR__.'/RecordRepository.php';
require_once __DIR__.'/auth.php';
require_once __DIR__.'/contact.php';
$employee=$settings['entity']==='employees'; $week=$settings['week']; $auth=$week>=10; $paginated=$week>=11; $extended=$week>=12;
$nameKey=$employee?'full_name':'name'; $entity=$employee?'Employee':'Student';
$action=$route??input('action',$_GET); if($action==='')$action='index';
if(in_array($action,['store','update','delete','logout'],true)&&!isPost()) { http_response_code(405); header('Allow: POST'); exit('Use POST for this action.'); }
set_exception_handler(function(Throwable $exception): void {
    error_log(date(DATE_ATOM).' '.get_class($exception).': '.$exception->getMessage()."\n",3,__DIR__.'/../storage/errors.log');
    http_response_code(500); pageHeader('Service unavailable'); echo '<p>We could not complete your request. Check the database setup or try again later.</p>'; pageFooter();
});
$user=$auth?currentUser():null;
if($auth&&!in_array($action,['login','register'],true))$user=requireLogin();
if($action==='logout') { verifyCsrf(); logoutUser(); redirect('login.php'); }
if($auth&&$user) {
    $write=in_array($action,['create','store','edit','update','delete'],true);
    if(($employee&&$action==='delete')||(!$employee&&$write)||$action==='admin')requireRole('admin');
}
$pdo=(new Database())->connect(); $repository=$employee?new EmployeeRepository($pdo):new StudentRepository($pdo);
$errors=[]; $data=[];
if($action==='register'||$action==='login') {
    if(!$auth) { http_response_code(404); exit('Not found'); }
    if(isPost()) {
        verifyCsrf(); $email=input('email'); $password=input('password');
        if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>150)$errors['email']='Enter a valid email.';
        if($action==='register') {
            $name=input('name'); if($name===''||strlen($name)>100)$errors['name']='Name is required (maximum 100 characters).';
            if(strlen($password)<8||strlen($password)>72)$errors['password']='Use 8–72 characters.';
            if($password!==input('password_confirmation'))$errors['password_confirmation']='Passwords must match.';
            if(!$errors)try { $s=$pdo->prepare('INSERT INTO users(name,email,password,role) VALUES(:name,:email,:password,\'user\')'); $s->execute(['name'=>$name,'email'=>$email,'password'=>password_hash($password,PASSWORD_DEFAULT)]); $_SESSION['flash']='Account created. You can log in.'; redirect('login.php'); }catch(PDOException $e){if(($e->errorInfo[1]??null)===1062)$errors['email']='This email is already registered.';else throw $e;}
        } else {
            $s=$pdo->prepare('SELECT id,name,email,password,role FROM users WHERE email=:email'); $s->execute(['email'=>$email]); $account=$s->fetch();
            if(!$errors&&$account&&password_verify($password,$account['password'])) { session_regenerate_id(true); $_SESSION['csrf']=bin2hex(random_bytes(32)); $_SESSION['user']=array_intersect_key($account,array_flip(['id','name','email','role'])); $_SESSION['last_activity']=time(); redirect('dashboard.php'); }
            $errors['login']='Invalid email or password.';
        }
    }
    pageHeader($action==='register'?'Create account':'Login');
    if(isset($_SESSION['flash'])) { echo '<p class="success">'.e($_SESSION['flash']).'</p>'; unset($_SESSION['flash']); }
    errors($errors); echo '<form method="post">'; csrfField(); if($action==='register')field('name','Name','text',input('name')); field('email','Email','email',input('email')); field('password','Password','password'); if($action==='register')field('password_confirmation','Confirm password','password'); echo '<button>'.($action==='register'?'Register':'Login').'</button></form><p><a href="login.php">Login</a> / <a href="register.php">Register</a></p>'; pageFooter(); return;
}
if(in_array($action,['show','edit','update','delete'],true)) {
    $raw=isPost()?input('id'):input('id',$_GET); $id=filter_var($raw,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
    if($id===false) { http_response_code(400); pageHeader('Invalid record ID'); echo '<p>Use a positive whole-number ID.</p>'; pageFooter(); return; }
    $data=$repository->find($id);
    if(!$data) { http_response_code(404); pageHeader('Record not found'); echo '<p>This record does not exist.</p>'; pageFooter(); return; }
}
if(isPost()&&in_array($action,['create','store','edit','update','delete'],true)) {
    verifyCsrf();
    if($action==='delete') { $repository->delete($id); $_SESSION['flash']='Record deleted.'; redirect('index.php'); }
    $data=[$nameKey=>input($nameKey),'email'=>input('email'),'phone'=>input('phone'),'department'=>input('department')];
    if($data[$nameKey]===''||strlen($data[$nameKey])>100)$errors[$nameKey]='Name is required (maximum 100 characters).';
    if(!filter_var($data['email'],FILTER_VALIDATE_EMAIL)||strlen($data['email'])>150)$errors['email']='Enter a valid email.';
    if(strlen($data['phone'])>30||($data['phone']!==''&&!preg_match('/^[+0-9() -]{5,30}$/D',$data['phone'])))$errors['phone']='Use a valid phone number.';
    if(!in_array($data['department'],['SE','IT','CS','HR','Finance'],true))$errors['department']='Choose an allowed department.';
    if($employee) {
        $data['position']=input('position'); $data['salary']=input('salary');
        if($data['position']===''||strlen($data['position'])>100)$errors['position']='Position is required (maximum 100 characters).';
        try { if(!is_numeric($data['salary'])||!is_finite((float)$data['salary'])||(float)$data['salary']<0||(float)$data['salary']>9999999999.99)throw new InvalidSalaryException('Salary must be a non-negative number within the supported range.'); }
        catch(InvalidSalaryException $e){$errors['salary']=$e->getMessage();}
    }
    if(!$errors)try {
        if(in_array($action,['edit','update'],true)) { $repository->update($id,$data); $message='Record updated.'; }
        else { $newId=$repository->create($data); $message='Record created. Generated ID: '.$newId; }
        $_SESSION['flash']=$message; redirect('index.php');
    }catch(DuplicateEmailException $e){$errors['email']=$e->getMessage();}
}
pageHeader($settings['title']);
if($auth&&$user) {
    echo '<p>Signed in as '.e($user['name']).' ('.e($user['role']).')</p><nav><a href="dashboard.php">Dashboard</a> / <a href="index.php">Records</a> / <a href="contact.php">Contact</a>';
    if($extended)echo ' / <a href="articles.php">'.($employee?'Announcements':'Articles').'</a>';
    echo '</nav><form class="inline" action="logout.php" method="post">';csrfField();echo '<button>Logout</button></form>';
}
if(isset($_SESSION['flash'])) { echo '<p class="success">'.e($_SESSION['flash']).'</p>'; unset($_SESSION['flash']); }
errors($errors);
if($action==='contact') { contactForm(); pageFooter(); return; }
if($action==='dashboard'||$action==='admin') { echo '<h2>Welcome, '.e($user['name']).'</h2><p>Your role is '.e($user['role']).'. Sessions expire after 30 minutes without activity.</p><a class="button" href="index.php">Open '.$entity.' management</a>'; pageFooter(); return; }
if($action==='articles') {
    if(!$extended) { http_response_code(404); echo '<p>Not found.</p>'; pageFooter(); return; }
    $q=substr(input('q',$_GET),0,100); $boolean=input('mode',$_GET)==='boolean'; $mode=$boolean?'BOOLEAN MODE':'NATURAL LANGUAGE MODE'; $table=$employee?'announcements':'articles';
    echo '<form method="get">';field('q','Search text','search',$q,false);selectField('mode','Search mode',['natural'=>'Natural language','boolean'=>'Boolean'],$boolean?'boolean':'natural');echo '<button>Search</button></form>';
    if($q==='')echo '<p>Enter a search term.</p>';
    else { $s=$pdo->prepare("SELECT id,title,body,MATCH(title,body) AGAINST(:score IN $mode) AS relevance FROM $table WHERE MATCH(title,body) AGAINST(:query IN $mode) ORDER BY relevance DESC,id DESC"); $s->execute(['score'=>$q,'query'=>$q]); $articles=$s->fetchAll(); echo '<p>'.count($articles).' matching articles.</p>'; foreach($articles as $a)echo '<article><h2>'.e($a['title']).'</h2><p>'.e($a['body']).'</p><small>Relevance: '.e($a['relevance']).'</small></article>'; }
    echo '<p>Boolean examples: +php, -javascript, databas*. LIKE matches character patterns; FULLTEXT matches indexed words and ranks relevance. Stopwords and short tokens may be omitted by MySQL.</p>'; pageFooter(); return;
}
if(in_array($action,['create','store','edit','update'],true)) {
    echo '<form method="post" action="'.(in_array($action,['edit','update'],true)?'update.php':'store.php').'">'; csrfField();
    if(isset($id))echo '<input type="hidden" name="id" value="'.e($id).'">';
    field($nameKey,'Full name','text',$data[$nameKey]??'');field('email','Email','email',$data['email']??'');field('phone','Phone','tel',$data['phone']??'',false);
    selectField('department','Department',['SE'=>'Software Engineering','IT'=>'Information Technology','CS'=>'Computer Science','HR'=>'Human Resources','Finance'=>'Finance'],$data['department']??'SE');
    if($employee) { field('position','Job title','text',$data['position']??'');field('salary','Salary AFN','number',$data['salary']??''); }
    echo '<button>Save '.$entity.'</button></form><a href="index.php">Back to records</a>';pageFooter();return;
}
if($action==='show') { $rows=[];foreach($data as $k=>$v)$rows[]=[$k,$v];table(['Field','Value'],$rows);echo '<a href="index.php">Back to records</a>';pageFooter();return; }
$q=input('q',$_GET); $department=$extended?input('department',$_GET):''; $sort=input('sort',$_GET)?:'name';$direction=input('direction',$_GET)?:'ASC';
$perPage=$paginated?(int)(input('per_page',$_GET)?:10):100000; if($paginated&&!in_array($perPage,[10,20,50],true)) { $perPage=10; $errors[]='Page size reset to 10.'; }
$raw=input('page',$_GET)?:'1';$page=filter_var($raw,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);if($page===false){$page=1;$errors[]='Invalid page reset to 1.';}
$sorts=$employee?['name'=>'Name','salary'=>'Salary','created_at'=>'Created date']:['name'=>'Name','email'=>'Email','created_at'=>'Created date'];
if(!isset($sorts[$sort])){$sort='name';$errors[]='Invalid sorting reset to name.';}
if(!in_array($direction,['ASC','DESC'],true)){$direction='ASC';$errors[]='Invalid direction reset to ascending.';}
if(!in_array($department,['','SE','IT','CS','HR','Finance'],true)){$department='';$errors[]='Invalid department filter removed.';}
if(strlen($q)>100){$q=substr($q,0,100);$errors[]='Search shortened to 100 characters.';}
$result=$repository->search($q,$department,$sort,$direction,$page,$perPage,$extended); errors($errors);
$canWrite=!$auth||$employee||$user['role']==='admin';$canDelete=!$auth||$user['role']==='admin';
if($canWrite)echo '<a class="button" href="create.php">Add '.$entity.'</a>';
if($week>=9)echo ' <a href="contact.php">Contact '.($employee?'HR':'us').'</a>';
if($extended)echo ' <a href="articles.php">Full-text search</a>';
echo '<form class="search-form" method="get">';field('q','Search','search',$q,false);
if($extended)selectField('department','Department',[''=>'All departments','SE'=>'SE','IT'=>'IT','CS'=>'CS','HR'=>'HR','Finance'=>'Finance'],$department);
if($paginated) { selectField('sort','Sort by',$sorts,$sort);selectField('direction','Direction',['ASC'=>'Ascending','DESC'=>'Descending'],$direction);selectField('per_page','Rows per page',[10=>10,20=>20,50=>50],(string)$perPage); }
echo '<button>Search</button> <a href="index.php">Clear search</a></form><p>'.e($result['total']).' matching records';if($paginated)echo ' · Page '.$result['page'].' of '.$result['pages'];echo '</p>';
if(!$result['rows'])echo '<p>No matching records found.</p>';
echo '<div class="table-wrap"><table><tr><th>ID</th><th>Name</th><th>Email</th><th>Department</th>'.($employee?'<th>Job title</th><th>Salary</th>':'').'<th>Actions</th></tr>';
foreach($result['rows'] as $row) {
    echo '<tr><td>'.e($row['id']).'</td><td>'.e($row[$nameKey]).'</td><td>'.e($row['email']).'</td><td>'.e($row['department']).'</td>';
    if($employee)echo '<td>'.e($row['position']).'</td><td>'.e($row['salary']).'</td>';
    echo '<td><a href="show.php?id='.e($row['id']).'">View</a> ';
    if($canWrite)echo '<a href="edit.php?id='.e($row['id']).'">Edit</a> ';
    if($canDelete){echo '<form class="inline" action="delete.php" method="post" data-confirm="Delete this record?">';csrfField();echo '<input type="hidden" name="id" value="'.e($row['id']).'"><button>Delete</button></form>';}
    echo '</td></tr>';
} echo '</table></div>';
if($paginated) {
    $current=$result['page'];$pages=$result['pages'];$params=['q'=>$q,'department'=>$department,'sort'=>$sort,'direction'=>$direction,'per_page'=>$perPage];
    $link=function(int $number,string $text)use($params,$current):void { echo '<a class="'.($number===$current?'active':'').'" href="?'.e(http_build_query($params+['page'=>$number])).'">'.e($text).'</a>'; };
    echo '<nav class="pagination" aria-label="Pagination">';
    if($current>1){$link(1,'First');$link($current-1,'Previous');}
    $start=max(1,min($current-2,$pages-4));$end=min($pages,$start+4);
    for($i=$start;$i<=$end;$i++)$link($i,(string)$i);
    if($current<$pages){$link($current+1,'Next');$link($pages,'Last');}echo '</nav>';
}
pageFooter();
