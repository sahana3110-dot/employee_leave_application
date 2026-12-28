<?php
$pageTitle = 'Home | LeaveDesk';
include 'includes/header.php';
?>
<section class="hero">
  <div class="container">
    <h1>Plan your time off without the paperwork</h1>
    <p>Apply online, attach your documents and check the decision any time.</p>
    <a href="apply_leave.php" class="btn btn-accent btn-lg me-2 mb-2">Apply for leave</a>
    <a href="my_applications.php" class="btn btn-outline-light btn-lg mb-2">Track my application</a>
  </div>
</section>
<div class="container mt-4">
  <div class="row g-3">
    <?php
    $steps = [
      ['fa-pen-to-square', '1. Apply', 'Fill in your details and leave dates.'],
      ['fa-user-check', '2. Review', 'The administrator checks your request.'],
      ['fa-circle-check', '3. Decision', 'See whether it is approved or rejected.'],
    ];
    foreach ($steps as [$icon, $title, $text]): ?>
      <div class="col-md-4">
        <div class="card h-100 p-4">
          <i class="fa-solid <?= $icon ?> fa-2x icon mb-3"></i>
          <h2 class="h5"><?= $title ?></h2>
          <p class="mb-0"><?= $text ?></p>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
