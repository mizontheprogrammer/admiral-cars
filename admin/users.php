<?php
require_once __DIR__.'/../includes/functions.php';
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/mailer.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$name || !$email || strlen($password) < 8) {
        flash('danger', 'Enter a name, valid email, and password with at least 8 characters.');
        redirect('users.php');
    }

    $existing = $pdo->prepare('SELECT user_id FROM users WHERE email = ?');
    $existing->execute([$email]);
    if ($existing->fetch()) {
        flash('danger', 'That email address is already in use.');
        redirect('users.php');
    }

    $token = bin2hex(random_bytes(32));
    try {
        $pdo->beginTransaction();
        $insert = $pdo->prepare(
            "INSERT INTO users (full_name,email,password_hash,address,contact_number,role,account_status,email_verified_at)
             VALUES (?,?,?,'Admiral Motors Office','N/A','admin','inactive',NULL)"
        );
        $insert->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
        $userId = (int)$pdo->lastInsertId();

        $pdo->prepare(
            'INSERT INTO email_verifications (user_id,verification_token,expires_at)
             VALUES (?,?,DATE_ADD(NOW(), INTERVAL 24 HOUR))'
        )->execute([$userId, $token]);

        $scheme = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $base = rtrim(str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME']))), '/');
        $verificationUrl = $scheme.'://'.$host.$base.'/pages/verify_email.php?token='.urlencode($token);

        if (!send_verification_email((string)$email, $name, $verificationUrl, 'administrator')) {
            throw new RuntimeException('Verification email could not be sent.');
        }
        $pdo->commit();
        try {
            audit($pdo, (int)current_user()['user_id'], 'Invited admin user', 'user', $userId, (string)$email);
        } catch (Throwable $auditException) {
            error_log('Invitation audit failed: '.$auditException->getMessage());
        }
        flash('success', 'Admin invitation sent. The account will remain inactive until the email address is verified.');
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        error_log('Admin invitation failed: '.$exception->getMessage());
        flash('danger', 'The administrator could not be added. Check the SMTP settings and try again.');
    }
    redirect('users.php');
}

$admins = $pdo->query(
    "SELECT user_id,full_name,email,account_status,email_verified_at,created_at
     FROM users WHERE role='admin' ORDER BY user_id DESC"
)->fetchAll();
$activeAdminPage = 'users';
$pageTitle = 'Admin Users | Admiral Motors';
require __DIR__.'/../includes/admin_header.php';
?>
<div class="seller-admin-page">
<span class="eyebrow">Seller portal</span><h1 class="section-title">Admin user management</h1>
<p class="text-secondary">Invite administrators and manage verified admin accounts.</p>
<div class="row g-4">
<div class="col-lg-4"><form class="summary-card" method="post"><h2 class="h5 fw-bold">Invite administrator</h2>
<p class="small text-secondary">The administrator must verify their email before signing in.</p>
<label class="form-label mt-2">Full name</label><input required name="name" class="form-control">
<label class="form-label mt-3">Email address</label><input required name="email" type="email" class="form-control">
<label class="form-label mt-3">Temporary password</label><input required name="password" type="password" minlength="8" class="form-control">
<button class="btn btn-navy w-100 mt-4">Send admin invitation</button></form></div>
<div class="col-lg-8"><div class="summary-card table-responsive"><table class="table align-middle mb-0">
<thead><tr><th>Name</th><th>Email</th><th>Verification</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach($admins as $admin): ?><tr><td class="fw-semibold"><?=e($admin['full_name'])?></td><td><?=e($admin['email'])?></td>
<td><span class="badge <?=$admin['email_verified_at']?'badge-soft':'text-bg-warning'?>"><?=$admin['email_verified_at']?'Verified':'Pending'?></span></td>
<td><span class="badge <?=$admin['account_status']==='active'?'badge-soft':'text-bg-secondary'?>"><?=e($admin['account_status'])?></span></td>
<td><a class="btn btn-sm btn-outline-navy" href="edit_user.php?id=<?=(int)$admin['user_id']?>">Edit</a></td></tr><?php endforeach; ?>
</tbody></table></div></div></div></div>
<?php require __DIR__.'/../includes/admin_footer.php'; ?>