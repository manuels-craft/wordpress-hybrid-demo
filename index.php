<?php
include './components/header.php';
include './components/Content.php';
include './lib/wp-api.php';

$page = $_GET['page'] ?? 'home';

if ($page === 'blog' || $page === 'posts') {
    $posts = getWpPosts(10);
    renderPostsList($posts);
} else {
    $content = getWpPage($page) ?? getWpPost($page);
    renderContent($content);
}

include './components/footer.php';
