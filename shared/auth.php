<?php
function currentUser(): ?array {
    $user=$_SESSION['user']??null;
    if($user && time()-($_SESSION['last_activity']??0)>1800) { unset($_SESSION['user'],$_SESSION['last_activity']); session_regenerate_id(true); return null; }
    if($user)$_SESSION['last_activity']=time();
    return $user;
}
function requireLogin(): array { $user=currentUser(); if(!$user)redirect('login.php'); return $user; }
function requireRole(string $role): void { $user=requireLogin(); if($user['role']!==$role) { http_response_code(403); pageHeader('Access denied'); echo '<p>You do not have permission for this action.</p>'; pageFooter(); exit; } }
function logoutUser(): void {
    $_SESSION=[]; $params=session_get_cookie_params();
    setcookie(session_name(),'', ['expires'=>time()-3600,'path'=>$params['path'],'secure'=>$params['secure'],'httponly'=>true,'samesite'=>'Lax']); session_destroy();
}
