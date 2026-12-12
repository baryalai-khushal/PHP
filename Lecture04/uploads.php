<?php
require_once __DIR__.'/../shared/bootstrap.php';
function formatBytes(int $bytes): string { return number_format($bytes/1024,1).' KB'; }
function generateFileName(string $extension): string { return bin2hex(random_bytes(16)).'.'.$extension; }
function validateUpload(?array $file,array $allowed,int $limit): array {
    if(!$file||!isset($file['error'])||is_array($file['error'])||$file['error']!==UPLOAD_ERR_OK) return ['Select a file and check the server upload limit.'];
    if(!is_uploaded_file($file['tmp_name']))return ['Invalid uploaded file.'];
    $size=filesize($file['tmp_name']); if($size===false||$size<1||$size>$limit)return ['File exceeds the allowed size or is empty.'];
    $ext=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION)); $mime=(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if(!isset($allowed[$ext])||$allowed[$ext]!==$mime)return ['File extension and content type must match an allowed format.'];
    return [];
}
function uploadManager(array $allowed,int $limit,array $fields,bool $deletable=false,bool $allowUpload=true): void {
    $dir=__DIR__.'/../storage/uploads_'.hash('sha256',__DIR__.($_SERVER['SCRIPT_NAME']??''));
    if(!is_dir($dir))mkdir($dir,0755,true);
    $log=$dir.'/documents.log'; $errors=[];
    if(isPost()) {
        verifyCsrf();
        if(input('action')==='delete'&&$deletable) {
            $name=input('stored');
            if(!preg_match('/^[a-f0-9]{32}\.(pdf|jpe?g|png|txt)$/D',$name))$errors[]='Invalid filename.';
            elseif(!is_file($dir.'/'.$name)||!unlink($dir.'/'.$name))$errors[]='File could not be deleted.';
            else redirect('index.php');
        } elseif($allowUpload) {
            $record=[]; foreach($fields as $field) { $value=input($field); if($value===''||strlen($value)>150)$errors[]=$field.' is required (maximum 150 characters).'; $record[$field]=$value; }
            $file=$_FILES['document']??null; $errors=array_merge($errors,validateUpload($file,$allowed,$limit));
            if(!$errors) {
                $stored=generateFileName(strtolower(pathinfo($file['name'],PATHINFO_EXTENSION)));
                if(!move_uploaded_file($file['tmp_name'],$dir.'/'.$stored))$errors[]='Could not store file.';
                else { $record+=['original'=>$file['name'],'stored'=>$stored,'size'=>filesize($dir.'/'.$stored),'time'=>date(DATE_ATOM)]; appendRecord($log,$record); $_SESSION['upload_message']='Saved as '.$stored; redirect('index.php'); }
            }
        }
    }
    errors($errors); if(isset($_SESSION['upload_message'])) { echo '<p class="success">'.e($_SESSION['upload_message']).'</p>'; unset($_SESSION['upload_message']); }
    echo '<p>Allowed: '.e(implode(', ',array_keys($allowed))).'. Maximum: '.e(formatBytes($limit)).'.</p>';
    if($allowUpload) { echo '<form method="post" enctype="multipart/form-data">'; csrfField(); foreach($fields as $f)field($f,ucwords(str_replace('_',' ',$f))); echo '<label>Document<input type="file" name="document" required></label><button>Upload</button></form>'; }
    $metadata=[]; foreach(readRecords($log) as $row)$metadata[$row['stored']]=$row;
    echo '<h2>Stored files</h2><table><tr><th>File</th><th>Details</th><th>Size</th><th>Modified</th><th>Actions</th></tr>';
    foreach(scandir($dir) as $name) {
        if($name==='.'||$name==='..'||$name==='documents.log'||!is_file($dir.'/'.$name))continue;
        echo '<tr><td>'.e($name).'</td><td>'.e(json_encode($metadata[$name]??[],JSON_UNESCAPED_UNICODE)).'</td><td>'.e(formatBytes(filesize($dir.'/'.$name))).'</td><td>'.e(date('Y-m-d H:i',filemtime($dir.'/'.$name))).'</td><td>';
        if($deletable) { echo '<form class="inline" method="post" data-confirm="Delete this file?">'; csrfField(); echo '<input type="hidden" name="stored" value="'.e($name).'"><button name="action" value="delete">Delete</button></form>'; }
        echo '</td></tr>';
    } echo '</table>';
}
