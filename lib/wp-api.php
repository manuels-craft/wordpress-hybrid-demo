<?php
function getWpPage(string $slug): ?array {


    $site = 'http://hybrid-demo.local';
    $url  = $site . '/wp-json/wp/v2/pages?slug=' . urlencode($slug);

    $json = @file_get_contents($url); 
    if ($json === false) {
        return null;
    }

    $data = json_decode($json, true);
    
    if (!empty($data[0])) {
        return [
            'title' => $data[0]['title']['rendered'] ?? ucfirst($slug),
            'html'  => $data[0]['content']['rendered'] ?? '',
        ];
    }
    return null;
}
