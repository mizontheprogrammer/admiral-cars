<?php
require_once __DIR__.'/../includes/functions.php';
require_once __DIR__.'/../config/database.php';
$search=trim($_GET['search']??''); $year=(int)($_GET['year']??0); $min=(float)($_GET['min_price']??0); $max=(float)($_GET['max_price']??0); $sort=$_GET['sort']??'newest';
$where=["c.car_status='available'"]; $params=[];
if($search!==''){ $where[]='c.car_name LIKE ?'; $params[]="%$search%"; }
if($year){$where[]='c.model_year=?';$params[]=$year;} if($min>0){$where[]='c.price>=?';$params[]=$min;} if($max>0){$where[]='c.price<=?';$params[]=$max;}
$order=match($sort){'price_low'=>'c.price ASC','price_high'=>'c.price DESC','name'=>'c.car_name ASC',default=>'c.created_at DESC'};
$stmt=$pdo->prepare('SELECT c.*,ca.category_name FROM cars c JOIN categories ca ON ca.category_id=c.category_id WHERE '.implode(' AND ',$where).' ORDER BY '.$order);$stmt->execute($params);$cars=$stmt->fetchAll();
$years=$pdo->query("SELECT DISTINCT model_year FROM cars WHERE car_status='available' ORDER BY model_year DESC")->fetchAll(PDO::FETCH_COLUMN);
$root='../';$pageTitle='Store | Admiral Motors';require __DIR__.'/../includes/header.php';
?>
<main class="section-pad"><div class="container">
<span class="eyebrow">Sports car catalogue</span><h1 class="section-title">Find your next drive.</h1><p class="text-secondary">Browse available performance cars and refine the results.</p><?php show_flash(); ?>
<div class="row g-4"><aside class="col-lg-3"><form class="filter-box p-4" method="get"><h2 class="h5 fw-bold">Filter cars</h2>
<label class="form-label mt-3">Search name</label><input name="search" value="<?=e($search)?>" class="form-control" placeholder="e.g. Apex">
<label class="form-label mt-3">Model year</label><select name="year" class="form-select"><option value="">All years</option><?php foreach($years as $itemYear):?><option value="<?=$itemYear?>" <?=$year==(int)$itemYear?'selected':''?>><?=$itemYear?></option><?php endforeach;?></select>
<label class="form-label mt-3">Minimum price</label><input name="min_price" value="<?=$min?:''?>" type="number" min="0" class="form-control" placeholder="₱ 0">
<label class="form-label mt-3">Maximum price</label><input name="max_price" value="<?=$max?:''?>" type="number" min="0" class="form-control" placeholder="No limit">
<input type="hidden" name="sort" value="<?=e($sort)?>"><button class="btn btn-navy w-100 mt-4">Apply filters</button><a href="store.php" class="btn btn-link w-100 mt-2">Clear filters</a></form></aside>
<section class="col-lg-9"><div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4"><p class="mb-0 text-secondary"><strong><?=count($cars)?></strong> cars found</p><form method="get"><input type="hidden" name="search" value="<?=e($search)?>"><input type="hidden" name="year" value="<?=$year?>"><input type="hidden" name="min_price" value="<?=$min?>"><input type="hidden" name="max_price" value="<?=$max?>"><select class="form-select" name="sort" onchange="this.form.submit()"><option value="newest" <?=$sort==='newest'?'selected':''?>>Newest first</option><option value="price_low" <?=$sort==='price_low'?'selected':''?>>Price: low to high</option><option value="price_high" <?=$sort==='price_high'?'selected':''?>>Price: high to low</option><option value="name" <?=$sort==='name'?'selected':''?>>Name: A–Z</option></select></form></div>
<div class="row g-4"><?php foreach($cars as $car):?><div class="col-md-6 col-xl-4"><article class="car-card h-100"><img class="car-photo" src="<?=$root.e($car['image_path']?:'assets/images/sports-car-hero.png')?>" alt="<?=e($car['car_name'])?>"><div class="card-body d-flex flex-column"><span class="eyebrow mb-2"><?=e($car['category_name'])?></span><h2 class="h5 fw-bold"><?=e($car['car_name'])?></h2><p class="car-meta"><?=e((string)$car['model_year'])?> · <?=e($car['color'])?><br><?=e($car['transmission'])?> · <?=e($car['fuel_type'])?></p><p class="price mt-auto">₱<?=number_format((float)$car['price'],2)?></p><p class="small text-secondary"><?=(int)$car['stock_quantity']?> in stock</p><a class="btn btn-navy w-100" href="cart.php?add=<?=(int)$car['car_id']?>">Add to cart</a></div></article></div><?php endforeach;?></div>
<?php if(!$cars):?><div class="text-center py-5"><h2 class="h4">No cars found</h2><a class="btn btn-outline-navy" href="store.php">Show all cars</a></div><?php endif;?></section></div></div></main><?php require __DIR__.'/../includes/footer.php'; ?>
