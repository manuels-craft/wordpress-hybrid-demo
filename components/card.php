<?php function renderCard(
  string $title = "Hybrid Demo",
  string $subtitle = "Welcome to my Hybrid Demo",
  string $description = "Default description"
  ) { 
    $date = date('F J, Y');
    ?>

  <article class="card">
    <div class="container">
      <h2><?= htmlspecialchars($title) ?></h2>
      <p><?= htmlspecialchars($description) ?></p>
      <small>Generated on <?= $date ?></small>
    </div>
  </article>
<?php } ?>
