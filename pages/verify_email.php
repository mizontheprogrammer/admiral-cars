<?php
declare(strict_types=1);
require_once __DIR__.'/../includes/functions.php';
require_once __DIR__.'/../config/database.php';
$token=$_GET['token']??'';$message='This verification link is invalid or expired.';$type='danger';
if(ctype_xdigit($token)&&strlen($token)===64){
try{$pdo->beginTransaction();
$q=$pdo->prepare("SELECT ev.verification_id,ev.user_id,u.full_name,u.email FROM email_verifications ev JOIN users u ON u.user_id=ev.user_id WHERE ev.verification_token=? AND ev.expires_at>NOW() AND ev.verified_at IS NULL AND u.role='admin' FOR UPDATE");$q->execute([$token]);$adminVerification=$q->fetch();
if($adminVerification){
$pdo->prepare("UPDATE users SET email_verified_at=NOW(),account_status='active' WHERE user_id=? AND role='admin'")->execute([$adminVerification['user_id']]);
$pdo->prepare('UPDATE email_verifications SET verified_at=NOW() WHERE verification_id=?')->execute([$adminVerification['verification_id']]);
audit($pdo,(int)$adminVerification['user_id'],'Verified administrator email','user',(int)$adminVerification['user_id'],$adminVerification['email']);
$pdo->commit();
$_SESSION['user']=['user_id'=>(int)$adminVerification['user_id'],'full_name'=>$adminVerification['full_name'],'email'=>$adminVerification['email'],'role'=>'admin','account_status'=>'active','email_verified_at'=>date('Y-m-d H:i:s')];
redirect('../admin/dashboard.php');
}else{
$q=$pdo->prepare('SELECT * FROM pending_registrations WHERE verification_token=? AND expires_at>NOW() FOR UPDATE');$q->execute([$token]);$pending=$q->fetch();
if($pending){$pdo->prepare('INSERT INTO users (full_name,email,password_hash,address,contact_number,email_verified_at) VALUES (?,?,?,?,?,NOW())')->execute([$pending['full_name'],$pending['email'],$pending['password_hash'],$pending['address'],$pending['contact_number']]);$pdo->prepare('DELETE FROM pending_registrations WHERE pending_id=?')->execute([$pending['pending_id']]);$pdo->commit();$message='Email confirmed. Your customer account has been created and you may now log in.';$type='success';}else{$pdo->rollBack();}
}}catch(Throwable $exception){if($pdo->inTransaction())$pdo->rollBack();error_log('Email verification failed: '.$exception->getMessage());$message='We could not verify this account. It may already be registered or the link has expired.';}}
$root='../';$pageTitle='Email Verification | Admiral Motors';require __DIR__.'/../includes/header.php';
?>
<main class="auth-wrap"><div class="auth-card"><div class="alert alert-<?=e($type)?> mb-0" role="alert"><?=e($message)?></div><a class="btn btn-navy w-100 mt-3" href="login.php">Go to login</a></div></main>
<?php require __DIR__.'/../includes/footer.php'; ?>