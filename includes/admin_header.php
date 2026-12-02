<?php
$pageTitle = $pageTitle ?? 'Seller Dashboard | Admiral Motors';
$activeAdminPage = $activeAdminPage ?? '';
$admin = current_user();
$baseUrl = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');
$initials = '';
foreach (preg_split('/\s+/', trim($admin['full_name'])) as $part) $initials .= strtoupper(substr($part, 0, 1));
$initials = substr($initials, 0, 2);
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e($pageTitle) ?></title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"><link href="<?= e($baseUrl) ?>/assets/css/style.css?v=20260712-4" rel="stylesheet"></head>
<body class="seller-body"><div class="seller-shell"><aside class="seller-sidebar"><a class="seller-brand" href="dashboard.php"><img src="<?= e($baseUrl) ?>/assets/images/admiral-motor-whitelogo.png" alt="Admiral Motors"></a><div class="seller-label">Seller control</div><nav class="seller-nav">
<a class="<?= $activeAdminPage === 'dashboard' ? 'active' : '' ?>" href="dashboard.php"><i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span></a>
<a class="<?= $activeAdminPage === 'inventory' ? 'active' : '' ?>" href="inventory.php"><i class="bi bi-car-front-fill"></i><span>Inventory</span></a>
<a class="<?= $activeAdminPage === 'users' ? 'active' : '' ?>" href="users.php"><i class="bi bi-people-fill"></i><span>Admin users</span></a>
<a class="<?= $activeAdminPage === 'reports' ? 'active' : '' ?>" href="reports.php"><i class="bi bi-bar-chart-fill"></i><span>Reports</span></a>
</nav><div class="seller-sidebar-bottom"><a href="../index.php"><i class="bi bi-box-arrow-up-right"></i><span>View website</span></a><a href="../pages/logout.php"><i class="bi bi-box-arrow-left"></i><span>Logout</span></a></div></aside><main class="seller-content"><header class="seller-topbar"><button class="seller-menu" type="button" aria-label="Toggle menu"><i class="bi bi-list"></i></button><div class="seller-search"><i class="bi bi-search"></i><span>Seller administration</span></div><div class="seller-profile"><div><strong><?= e($admin['full_name']) ?></strong><small>System administrator</small></div><span class="seller-avatar"><?= e($initials) ?></span></div></header><?php show_flash(); ?>