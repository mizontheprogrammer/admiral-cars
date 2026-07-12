<?php
declare(strict_types=1);

require_once __DIR__.'/../includes/functions.php';
require_once __DIR__.'/../config/database.php';

$token = $_GET['token'] ?? '';
$message = 'This verification link is invalid or expired.';
$type = 'danger';

if (ctype_xdigit($token) && strlen($token) === 64) {
    try {
        $pdo->beginTransaction();
        $query = $pdo->prepare(
            'SELECT * FROM pending_registrations '
            .'WHERE verification_token = ? AND expires_at > NOW() FOR UPDATE'
        );
        $query->execute([$token]);
        $pending = $query->fetch();

        if ($pending) {
            $insert = $pdo->prepare(
                'INSERT INTO users '
                .'(full_name,email,password_hash,address,contact_number,email_verified_at) '
                .'VALUES (?,?,?,?,?,NOW())'
            );
            $insert->execute([
                $pending['full_name'], $pending['email'], $pending['password_hash'],
                $pending['address'], $pending['contact_number'],
            ]);
            $pdo->prepare('DELETE FROM pending_registrations WHERE pending_id = ?')
                ->execute([$pending['pending_id']]);
            $pdo->commit();
            $message = 'Email confirmed. Your customer account has been created and you may now log in.';
            $type = 'success';
        } else {
            $pdo->rollBack();
        }
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        error_log('Email verification failed: '.$exception->getMessage());
        $message = 'We could not verify this account. It may already be registered.';
    }
}

$root = '../';
$pageTitle = 'Email Verification | Admiral Motors';
require __DIR__.'/../includes/header.php';
?>
<main class="auth-wrap"><div class="auth-card"><div class="alert alert-<?= e($type) ?> mb-0" role="alert"><?= e($message) ?></div><a class="btn btn-navy w-100 mt-3" href="login.php">Go to login</a></div></main>
<?php require __DIR__.'/../includes/footer.php'; ?>
