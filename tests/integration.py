"""HTTP checks against an isolated MySQL test database and a running PHP server."""
import os, re, json, subprocess, urllib.request, urllib.parse, urllib.error, http.cookiejar, pathlib, uuid
ROOT=pathlib.Path(__file__).resolve().parents[1]
BASE=os.environ.get('TEST_BASE_URL','http://127.0.0.1:8765')
PHP=os.environ.get('PHP_BIN',r'C:\xampp\php\php.exe')
DB=os.environ.get('DB_NAME','homeworks_test')
assert DB.startswith('homeworks_test'), 'Only a homeworks_test* database may be used.'
ENV=os.environ.copy(); ENV['DB_NAME']=DB
class NoRedirect(urllib.request.HTTPRedirectHandler):
 def redirect_request(self,*args): return None
class Client:
 def __init__(self):
  self.jar=http.cookiejar.CookieJar(); self.opener=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(self.jar),NoRedirect)
 def request(self,path,data=None,files=None):
  headers={}; body=None
  if files:
   boundary='----'+uuid.uuid4().hex; chunks=[]
   for k,v in (data or {}).items():chunks.append(f'--{boundary}\r\nContent-Disposition: form-data; name="{k}"\r\n\r\n{v}\r\n'.encode())
   for field,(name,content,mime) in files.items():chunks.append(f'--{boundary}\r\nContent-Disposition: form-data; name="{field}"; filename="{name}"\r\nContent-Type: {mime}\r\n\r\n'.encode()+content+b'\r\n')
   body=b''.join(chunks)+f'--{boundary}--\r\n'.encode();headers['Content-Type']='multipart/form-data; boundary='+boundary
  elif data is not None:body=urllib.parse.urlencode(data,doseq=True).encode()
  try:r=self.opener.open(urllib.request.Request(BASE+path,data=body,headers=headers),timeout=25)
  except urllib.error.HTTPError as e:r=e
  return r.status,r.read().decode('utf-8','replace'),r.headers
 def get(self,path):return self.request(path)
 def post(self,path,data,files=None):return self.request(path,data,files)
 def token(self,path):
  status,body,_=self.get(path);assert status==200,(path,status,body[:300])
  m=re.search(r'name="csrf" value="([a-f0-9]+)"',body);assert m,(path,'Missing CSRF token');return m[1]
passed=[]
def check(name,test):
 test();passed.append(name);print('PASS',name)
def php(code,extra=None):
 env=ENV.copy();env.update(extra or {});p=subprocess.run([PHP,'-r',code],cwd=ROOT,env=env,capture_output=True,text=True)
 assert p.returncode==0,p.stderr+p.stdout;return p.stdout
# The schema is imported by CLI; the web server must use the same DB_* settings.
schema=(ROOT/'database/schema.sql').read_text().replace('webdev2',DB)
seed=(ROOT/'database/seed.sql').read_text().replace('webdev2',DB)
config=php("$c=require 'config/database.php';echo json_encode($c);")
cfg=json.loads(config)
assert cfg['name']==DB
# Bootstrap only the isolated database, never drop an existing database.
php("$c=require 'config/database.php';$p=new PDO('mysql:host='.$c['host'].';port='.$c['port'],$c['user'],$c['password']);$p->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);$p->exec(getenv('TEST_SQL'));",{'TEST_SQL':schema+'\n'+seed})
admin='admin-test@example.com'; regular='user-test@example.com'; password='SemesterTest123!'
php("require 'shared/Database.php';$p=(new Database)->connect();foreach(['admin','user'] as $role){$s=$p->prepare('INSERT INTO users(name,email,password,role) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE password=VALUES(password),role=VALUES(role)');$s->execute([$role,$role.'-test@example.com',password_hash('SemesterTest123!',PASSWORD_DEFAULT),$role]);}")
c=Client()
def smoke():
 paths=sorted(p for p in ROOT.glob('Lecture*/**/index.php') if 'Original' not in p.parts)
 for p in paths:
  path='/'+p.relative_to(ROOT).as_posix();status,body,_=c.get(path)
  assert status in (200,303),(path,status,body[:500])
  assert not re.search(r'Fatal error|Parse error|Warning:|Service unavailable',body),(path,body[:500])
 print(' ',len(paths),'exercise and lecture pages checked')
check('Every exercise opens or redirects to login',smoke)
def all_assert(body,terms):
 for term in terms:assert term in body,term
check('Grade boundaries and loop totals',lambda: (all_assert(c.get('/Lecture01/Lab04_GradeChecker/index.php')[1],['49','50','59','60','79','80','Excellent','Failed']),all_assert(c.get('/Lecture02/Lab01_Loops/index.php')[1],['5050'])))
def registration():
 path='/Lecture03/Assignment/index.php';token=c.token(path)
 status,body,_=c.post(path,{'csrf':token,'student_name':'<script>alert(1)</script>','student_id':'S100','email':'invalid','semester':'5','course':'PHP','gender':'Male','credits':'3','skills[]':['PHP']})
 assert status==200 and 'Enter a valid email' in body and '<script>alert(1)</script>' not in body
 token=c.token(path)
 status,body,h=c.post(path,{'csrf':token,'student_name':'Baryalai','student_id':'S100','email':'student@example.com','semester':'5','course':'PHP','gender':'Male','credits':'3','skills[]':['PHP','MySQL']})
 assert status==303 and h['Location']=='success.php',(status,body[:500])
 assert 'Baryalai' in c.get('/Lecture03/Assignment/success.php')[1]
check('Sticky validation, escaping and redirect',registration)
def uploads():
 path='/Lecture04/Assignment/index.php';token=c.token(path);data={'csrf':token,'title':'Assignment','category':'PHP'}
 status,body,_=c.post(path,data,{'document':('fake.png',b'not an image','image/png')});assert status==200 and 'content type' in body
 token=c.token(path);data['csrf']=token
 status,body,_=c.post(path,data,{'document':('homework.pdf',b'%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n%%EOF','application/pdf')});assert status==303,(status,body[:300])
 status,body,_=c.get(path);m=re.search(r'name="stored" value="([a-f0-9]+\.pdf)"',body);assert m
 status,body,_=c.post(path,{'csrf':c.token(path),'action':'delete','stored':'../../README.md'});assert 'Invalid filename' in body
 status,body,_=c.post(path,{'csrf':c.token(path),'action':'delete','stored':m[1]});assert status==303
 data['csrf']=c.token(path)
 status,body,_=c.post(path,data,{'document':('large.pdf',b'%PDF-1.4\n'+b'0'*(3*1024*1024),'application/pdf')});assert 'exceeds' in body
check('Upload validation, storage and controlled deletion',uploads)
def dates():
 path='/Lecture05/Assignment/index.php'
 for date in ['2000-01-01','2099-02-30']:
  status,body,_=c.post(path,{'csrf':c.token(path),'event_title':'PHP event','organizer':'Student','date':date,'time':'10:00'});assert status==200 and ('future' in body or 'valid date' in body)
 status,body,_=c.post(path,{'csrf':c.token(path),'event_title':'PHP event','organizer':'Student','date':'2099-12-20','time':'10:00'});assert status==303
 assert 'PHP event' in c.get(path)[1]
check('Strict dates, past dates and event persistence',dates)
def oop():
 body=c.get('/Lecture06/Lab02_BankAccount/index.php')[1];all_assert(body,['Invalid withdrawal','Deposit must be positive','750'])
 path='/Lecture06/Assignment/index.php'
 status,body,_=c.post(path,{'csrf':c.token(path),'id':'1','name':'Book','price':'-1','stock':'2','type':'physical'});assert 'negative' in body
 status,body,_=c.post(path,{'csrf':c.token(path),'id':'1','name':'Book','price':'100','stock':'2','type':'digital'});assert 'Download link' in body and '200.00' in body
check('OOP validation and polymorphism',oop)
def login(client,email):
 path='/Lecture10/Assignment/login.php';token=client.token(path);status,body,h=client.post(path,{'csrf':token,'email':email,'password':password});assert status==303,(status,body[:500])
def crud():
 path='/Lecture08/Assignment/'; email='crud-'+uuid.uuid4().hex[:8]+'@example.com'
 data={'csrf':c.token(path+'create.php'),'full_name':'Test Employee','email':email,'phone':'0701234567','position':'Developer','salary':'30000','department':'IT'}
 status,body,_=c.post(path+'store.php',data);assert status==303,(status,body[:400])
 body=c.get(path+'index.php?q='+urllib.parse.quote(email))[1];id=re.search(r'show.php\?id=(\d+)',body).group(1)
 data['csrf']=c.token(path+'create.php');status,body,_=c.post(path+'store.php',data);assert 'already registered' in body
 data['id']=id;data['salary']='35000';data['csrf']=c.token(path+'edit.php?id='+id)
 assert c.post(path+'update.php',data)[0]==303
 assert '35000.00' in c.get(path+'show.php?id='+id)[1]
 assert c.get(path+'show.php?id=0')[0]==400
 assert c.get(path+'show.php?id=999999999')[0]==404
 assert c.get(path+'delete.php?id='+id)[0]==405
 assert c.post(path+'delete.php',{'id':id,'csrf':'bad'})[0]==403
 assert c.post(path+'delete.php',{'id':id,'csrf':c.token(path+'index.php')})[0]==303
 assert c.get(path+'show.php?id='+id)[0]==404
check('CRUD, duplicates, PRG, IDs and CSRF',crud)
def auth():
 guest=Client();assert guest.get('/Lecture10/Assignment/dashboard.php')[0]==303
 path='/Lecture10/Assignment/register.php';email='new-'+uuid.uuid4().hex[:8]+'@example.com'
 status,body,_=guest.post(path,{'csrf':guest.token(path),'name':'New Student','email':email,'password':password,'password_confirmation':password,'role':'admin'});assert status==303
 role=php("require 'shared/Database.php';$p=(new Database)->connect();$s=$p->prepare('SELECT role FROM users WHERE email=?');$s->execute([getenv('TEST_EMAIL')]);echo $s->fetchColumn();",{'TEST_EMAIL':email});assert role=='user'
 login(guest,email)
 assert guest.get('/Lecture10/Assignment/dashboard.php')[0]==200
 assert guest.post('/Lecture10/Assignment/delete.php',{'id':'1','csrf':guest.token('/Lecture10/Assignment/dashboard.php')})[0]==403
 assert guest.post('/Lecture10/MiniProject_StudentPortal/store.php',{'csrf':guest.token('/Lecture10/Assignment/dashboard.php')})[0]==403
 status,body,_=guest.post('/Lecture10/Assignment/logout.php',{'csrf':guest.token('/Lecture10/Assignment/dashboard.php')});assert status==303
 assert guest.get('/Lecture10/Assignment/dashboard.php')[0]==303
 login(guest,email);sid=next(x.value for x in guest.jar if x.name=='PHPSESSID')
 php("session_save_path(__DIR__.'/storage');session_id(getenv('TEST_SID'));session_start();$_SESSION['last_activity']=time()-1801;session_write_close();",{'TEST_SID':sid})
 assert guest.get('/Lecture10/Assignment/dashboard.php')[0]==303
check('Registration, role restriction, logout and timeout',auth)
a=Client();login(a,admin)
def pagination():
 path='/Lecture11/Assignment/index.php'
 for query in ['?page=0','?page=-4','?page=99999','?per_page=999','?sort=DROP+TABLE','?q=no-such-employee']:
  status,body,_=a.get(path+query);assert status==200 and 'Service unavailable' not in body,(query,status)
 status,body,_=a.get(path+'?q=Employee&sort=salary&direction=DESC&per_page=10&page=2')
 all_assert(body,['Page 2','Previous','Next','First','Last','per_page=10','sort=salary','q=Employee'])
 status,body,_=a.get('/Lecture12/Assignment/index.php?q=%27+OR+1%3D1+--');assert '0 matching records' in body
 status,body,_=a.get('/Lecture12/Assignment/index.php?department=IT&sort=salary&direction=DESC');assert status==200 and '7 matching records' in body
 for mode in ['natural','boolean']:
  status,body,_=a.get('/Lecture12/Assignment/articles.php?q=php&mode='+mode);all_assert(body,['PHP and MySQL workshop','Relevance:'])
check('Pagination boundaries, filters, injection text and FULLTEXT',pagination)
def errors_mail():
 assert c.post('/Lecture09/Lab06_GlobalHandler/index.php',{'csrf':c.token('/Lecture09/Lab06_GlobalHandler/index.php')})[0]==500
 path='/Lecture09/Assignment/contact.php';status,body,_=c.post(path,{'csrf':c.token(path),'name':'Student','email':'student@example.com','subject':'Course question','message':'Please confirm the deadline.'});assert 'Mail is unavailable' in body
 status,body,_=c.post('/Lecture09/Lab05_PdoException/index.php',{'csrf':c.token('/Lecture09/Lab05_PdoException/index.php')});assert status==200 and 'requested data is unavailable' in body
check('Safe exception and mail failure responses',errors_mail)
(ROOT/'tests/results.json').write_text(json.dumps({'passed':len(passed),'checks':passed},indent=2))
print('All',len(passed),'test groups passed.')
