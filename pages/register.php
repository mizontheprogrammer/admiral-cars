<?php
declare(strict_types=1);

require_once __DIR__.'/../includes/functions.php';
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/mailer.php';

$error = '';
$success = '';
$name = trim($_POST['full_name'] ?? '');
$emailInput = trim($_POST['email'] ?? '');
$address = trim($_POST['address'] ?? '');
$contact = trim($_POST['contact_number'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($emailInput, FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (!$name || !$email || !$address || !$contact || !$password || !$confirm) {
        $error = 'Please complete every field with a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must contain at least 8 characters.';
    } else {
        $existing = $pdo->prepare('SELECT user_id FROM users WHERE email = ?');
        $existing->execute([$email]);

        if ($existing->fetch()) {
            $error = 'That email address is already registered.';
        } else {
            $token = bin2hex(random_bytes(32));
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $pdo->prepare('DELETE FROM pending_registrations WHERE email = ? OR expires_at <= NOW()')
                ->execute([$email]);
            $insert = $pdo->prepare(
                'INSERT INTO pending_registrations '
                .'(full_name,email,password_hash,address,contact_number,verification_token,expires_at) '
                .'VALUES (?,?,?,?,?,?,DATE_ADD(NOW(), INTERVAL 24 HOUR))'
            );
            $insert->execute([$name, $email, $passwordHash, $address, $contact, $token]);

            $scheme = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $directory = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
            $verificationUrl = $scheme.'://'.$host.$directory.'/verify_email.php?token='.urlencode($token);

            if (send_verification_email((string)$email, $name, $verificationUrl)) {
                $success = 'Check your email for the verification link. Your customer account will be created after you verify it.';
            } else {
                $pdo->prepare('DELETE FROM pending_registrations WHERE verification_token = ?')->execute([$token]);
                $error = 'The verification email could not be sent. Check the SMTP configuration and try again.';
            }
        }
    }
}

$root = '../';
$pageTitle = 'Register | Admiral Motors';
require __DIR__.'/../includes/header.php';
?>
<main class="auth-wrap"><div class="auth-card"><span class="eyebrow">Create buyer account</span><h1 class="h2 fw-bold mt-2">Register with Admiral Motors</h1>
<?php if ($success): ?><div class="alert alert-success" role="alert"><?= e($success) ?></div><a class="btn btn-outline-navy w-100" href="login.php">Go to login</a>
<?php else: ?><?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post"><div class="row g-3">
<div class="col-md-6"><label class="form-label" for="full_name">Complete name</label><input required id="full_name" name="full_name" class="form-control" value="<?= e($name) ?>"></div>
<div class="col-md-6"><label class="form-label" for="contact_number">Contact number</label><input required id="contact_number" name="contact_number" class="form-control" value="<?= e($contact) ?>"></div>
<div class="col-12"><label class="form-label" for="email">Email address</label><input required id="email" type="email" name="email" class="form-control" value="<?= e($emailInput) ?>"></div>
<div class="col-md-6"><label class="form-label" for="password">Password</label><input required minlength="8" id="password" type="password" name="password" class="form-control"></div>
<div class="col-md-6"><label class="form-label" for="confirm_password">Confirm password</label><input required minlength="8" id="confirm_password" type="password" name="confirm_password" class="form-control"></div>
<div class="col-12"><label class="form-label" for="address">Complete address</label><textarea required id="address" name="address" class="form-control" rows="3"><?= e($address) ?></textarea></div>
</div><button class="btn btn-navy w-100 mt-4">Create account</button></form><p class="text-center small mt-3 mb-0">Already registered? <a href="login.php">Login here</a></p><?php endif; ?></div></main>
<?php require __DIR__.'/../includes/footer.php'; ?>
