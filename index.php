<?php
// index.php

// Include shared parts
include './components/header.php';
include './lib/wp-api.php';

// Get the page slug from the query string (?page=about)
// Default to "home"
$page = $_GET['page'] ?? 'home';

// Fetch content from WordPress
$wpContent = getWpPage($page);

if ($wpContent) {
    ?>
    <main class="wrap">
      <h1><?= htmlspecialchars($wpContent['title']) ?></h1>
      <div><?= $wpContent['html'] ?></div>
    </main>
    <?php
} else {
    include './pages/404.php';
}

// Footer always last
include './components/footer.php';
