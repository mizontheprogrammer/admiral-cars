<?php
require_once __DIR__.'/../includes/functions.php';
require_once __DIR__.'/../config/database.php';
require_admin();
$stats = [
  ['label'=>'Available stock','value'=>$pdo->query("SELECT COALESCE(SUM(stock_quantity),0) FROM cars WHERE car_status!='archived'")->fetchColumn(),'icon'=>'bi-car-front-fill','tone'=>'purple'],
  ['label'=>'Active vehicles','value'=>$pdo->query("SELECT COUNT(*) FROM cars WHERE car_status!='archived'")->fetchColumn(),'icon'=>'bi-box-seam-fill','tone'=>'coral'],
  ['label'=>'Total orders','value'=>$pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(),'icon'=>'bi-bag-check-fill','tone'=>'amber'],
  ['label'=>'Admin users','value'=>$pdo->query("SELECT COUNT(*) FROM users WHERE role='admin' AND account_status='active'")->fetchColumn(),'icon'=>'bi-people-fill','tone'=>'teal']
];
$lowStock=$pdo->query("SELECT car_name,stock_quantity,price FROM cars WHERE car_status!='archived' ORDER BY stock_quantity ASC LIMIT 5")->fetchAll();
$logs=$pdo->query('SELECT a.action,a.details,a.created_at,u.full_name FROM audit_logs a JOIN users u ON u.user_id=a.user_id ORDER BY a.created_at DESC LIMIT 6')->fetchAll();
$pageTitle='Seller Dashboard | Admiral Motors';$activeAdminPage='dashboard';require __DIR__.'/../includes/admin_header.php';
?>
<section class="seller-page-head"><div><span>Overview</span><h1>Dashboard</h1><p>Manage the store, inventory, administrators, and activity reports.</p></div><a class="seller-primary-btn" href="inventory.php"><i class="bi bi-plus-lg"></i> Add inventory</a></section>
<section class="seller-welcome"><div><span class="welcome-kicker">ADMIRAL MOTORS SELLER PORTAL</span><h2>Welcome back, <?=e(current_user()['full_name'])?></h2><p>Everything you need to control your online dealership is available from this dashboard.</p><div class="d-flex gap-2 flex-wrap"><a href="inventory.php" class="seller-primary-btn">Manage inventory</a><a href="reports.php" class="seller-light-btn">View reports</a></div></div></section>
<div class="seller-stat-grid"><?php foreach($stats as $stat):?><article class="seller-stat <?=$stat['tone']?>"><div class="stat-icon"><i class="bi <?=$stat['icon']?>"></i></div><div><small><?=e($stat['label'])?></small><strong><?=e((string)$stat['value'])?></strong></div><i class="bi bi-three-dots-vertical stat-more"></i></article><?php endforeach;?></div>
<div class="seller-dashboard-grid"><section class="seller-panel"><div class="seller-panel-head"><div><h2>Inventory status</h2><p>Items with the lowest remaining stock</p></div><a href="inventory.php">View all <i class="bi bi-chevron-right"></i></a></div><div class="table-responsive"><table class="table seller-table align-middle"><thead><tr><th>Vehicle</th><th>Price</th><th>Remaining</th><th>Status</th></tr></thead><tbody><?php foreach($lowStock as $car):?><tr><td><strong><?=e($car['car_name'])?></strong></td><td>PHP <?=number_format((float)$car['price'],2)?></td><td><?=e((string)$car['stock_quantity'])?></td><td><span class="stock-pill <?=$car['stock_quantity']<2?'low':'good'?>"><?=$car['stock_quantity']<2?'Low stock':'Available'?></span></td></tr><?php endforeach;?></tbody></table></div></section>
<section class="seller-panel"><div class="seller-panel-head"><div><h2>Recent activity</h2><p>Latest administrator actions</p></div><a href="reports.php">View report <i class="bi bi-chevron-right"></i></a></div><div class="activity-list"><?php foreach($logs as $log):?><div class="activity-item"><span class="activity-icon"><i class="bi bi-clock-history"></i></span><div><strong><?=e($log['action'])?></strong><p><?=e($log['full_name'])?> · <?=e(date('M j, Y g:i A',strtotime($log['created_at'])))?></p></div></div><?php endforeach;?></div></section></div>
<?php require __DIR__.'/../includes/admin_footer.php'; ?>