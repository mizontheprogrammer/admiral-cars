<?php
require_once __DIR__.'/../includes/functions.php';
$root='../'; $pageTitle='About | Admiral Motors'; require __DIR__.'/../includes/header.php';
?>
<main>
  <section class="about-hero">
    <div class="container"><div class="row align-items-center g-5">
      <div class="col-lg-6"><span class="eyebrow text-white">About Admiral Motors</span><h1>Performance, presented with purpose.</h1><p>Admiral Motors is a modern online showroom made for people who appreciate the feeling behind every great drive.</p><a href="store.php" class="btn btn-light btn-lg px-4">Explore the collection <i class="bi bi-arrow-right ms-2"></i></a></div>
      <div class="col-lg-6"><img src="<?= $root ?>assets/images/admiral-veloce.png" class="img-fluid about-hero-car" alt="Admiral Veloce sports car"></div>
    </div></div>
  </section>

  <section class="section-pad"><div class="container"><div class="row g-5 align-items-center">
    <div class="col-lg-5"><span class="eyebrow">Our story</span><h2 class="section-title">A clearer way to discover sports cars.</h2></div>
    <div class="col-lg-7"><p class="lead">We built Admiral Motors as a clean, focused place to explore performance vehicles without the clutter.</p><p class="text-secondary mb-0">From inventory browsing to checkout, each step of the website is designed to make car discovery feel straightforward, confident, and enjoyable. Admiral Motors is an educational final-project website created by the Admirals group.</p></div>
  </div></div></section>

  <section class="soft section-pad"><div class="container"><div class="text-center mb-5"><span class="eyebrow">What guides us</span><h2 class="section-title">Built around the drive.</h2></div><div class="row g-4">
    <div class="col-md-4"><div class="about-value h-100"><div class="feature-icon"><i class="bi bi-speedometer2"></i></div><h3>Performance first</h3><p>Every car in our collection is chosen for its character, capability, and driving experience.</p></div></div>
    <div class="col-md-4"><div class="about-value h-100"><div class="feature-icon"><i class="bi bi-eye"></i></div><h3>Clear information</h3><p>We present pricing, stock, and specifications in a simple and easy-to-understand format.</p></div></div>
    <div class="col-md-4"><div class="about-value h-100"><div class="feature-icon"><i class="bi bi-stars"></i></div><h3>Modern experience</h3><p>Our white-and-navy showroom design keeps the focus on the cars that inspire you.</p></div></div>
  </div></div></section>

  <section class="section-pad"><div class="container"><div class="row g-5 align-items-center">
    <div class="col-lg-6"><img src="<?= $root ?>assets/images/azure-grand.png" class="img-fluid rounded-4 shadow-sm" alt="Azure Grand car"></div>
    <div class="col-lg-6"><span class="eyebrow">Our collection</span><h2 class="section-title">Made for every kind of enthusiast.</h2><p class="text-secondary">From agile sports coupes to refined grand tourers, the Admiral Motors collection celebrates different expressions of performance.</p><div class="row mt-4"><div class="col-6"><strong class="about-number">10</strong><span class="d-block text-secondary">Featured cars</span></div><div class="col-6"><strong class="about-number">2</strong><span class="d-block text-secondary">Performance categories</span></div></div></div>
  </div></div></section>

  <section class="team-section section-pad"><div class="container"><div class="text-center mb-5"><span class="eyebrow text-white">The Admirals</span><h2 class="section-title text-white">Meet the project team.</h2><p class="text-white-50 mb-0">The people behind Admiral Motors.</p></div><div class="row g-4 justify-content-center">
    <?php foreach (['Eugene Matilac','Arjay Mendoza','Misha Recente','Zyon Ronquillo'] as $member): ?><div class="col-sm-6 col-lg-3"><div class="team-card"><div class="team-initial"><?= e(strtoupper($member[0])) ?></div><h3><?= e($member) ?></h3><p>Admirals Group Member</p></div></div><?php endforeach; ?>
  </div></div></section>

  <section class="section-pad text-center"><div class="container"><span class="eyebrow">Ready to explore?</span><h2 class="section-title">Find the car that moves you.</h2><a href="store.php" class="btn btn-navy btn-lg px-4 mt-2">View sports cars</a></div></section>
</main>
<?php require __DIR__.'/../includes/footer.php'; ?>
