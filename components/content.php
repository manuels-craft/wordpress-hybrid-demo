<?php

  function renderContent($content) {
      if (!$content) {
          include './pages/404.php';
          return;
      }

      echo "<main class='wrap'>";
      echo "<h1>" . htmlspecialchars($content['title']) . "</h1>";
      echo "<div>" . $content['html'] . "</div>";
      echo "</main>";
  }

  function renderPostsList($posts) {
      echo "<main class='wrap'><h1>Blog</h1>";
      foreach ($posts as $post) {
          echo "<article>";
          echo "<h2><a href='?page=" . htmlspecialchars($post['slug']) . "'>"
              . htmlspecialchars(strip_tags($post['title'])) . "</a></h2>";
          echo "<div>" . $post['html'] . "</div>";
          echo "</article>";
      }
      echo "</main>";
  }
