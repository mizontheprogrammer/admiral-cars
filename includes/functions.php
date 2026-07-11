<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) session_start();

function e(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect(string $url): never { header("Location: $url"); exit; }
function flash(string $type, string $message): void { $_SESSION['flash'] = [$type, $message]; }
function show_flash(): void { if (!empty($_SESSION['flash'])) { [$type, $message] = $_SESSION['flash']; unset($_SESSION['flash']); echo '<div class="alert alert-'.e($type).'">'.e($message).'</div>'; } }
function logged_in(): bool { return isset($_SESSION['user']); }
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(string $login = 'login.php'): void { if (!logged_in()) { flash('warning', 'Please log in first.'); redirect($login); } }
function require_admin(string $login = '../pages/login.php'): void { if (!logged_in() || current_user()['role'] !== 'admin') { flash('danger', 'Administrator access is required.'); redirect($login); } }
function audit(PDO $pdo, int $userId, string $action, string $entity, ?int $entityId = null, ?string $details = null): void { $q = $pdo->prepare('INSERT INTO audit_logs (user_id, action, entity_type, entity_id, details, ip_address) VALUES (?, ?, ?, ?, ?, ?)'); $q->execute([$userId, $action, $entity, $entityId, $details, $_SERVER['REMOTE_ADDR'] ?? null]); }
