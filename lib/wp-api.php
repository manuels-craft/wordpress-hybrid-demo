<?php
const WP_API_BASE = "http://hybrid-demo.local/wp-json/wp/v2";

// small safe wrapper
function fetchJson($endpoint) {
    $url = WP_API_BASE . $endpoint;
    $json = @file_get_contents($url);
    if ($json === false) return null;
    $data = json_decode($json, true);
    return $data ?: null;
}

function getWpPage($slug) {
    $data = fetchJson("/pages?slug=" . urlencode($slug));
    if ($data && !empty($data[0])) {
        return [
            'title' => $data[0]['title']['rendered'] ?? '',
            'html'  => $data[0]['content']['rendered'] ?? '',
        ];
    }
    return null;
}

function getWpPost($slug) {
    $data = fetchJson("/posts?slug=" . urlencode($slug));
    if ($data && !empty($data[0])) {
        return [
            'title' => $data[0]['title']['rendered'] ?? '',
            'html'  => $data[0]['content']['rendered'] ?? '',
        ];
    }
    return null;
}

function getWpPosts($limit = 5) {
    $data = fetchJson("/posts?per_page=" . intval($limit));
    if (!$data) return [];
    return array_map(fn($p) => [
        'title' => $p['title']['rendered'] ?? '',
        'html'  => $p['excerpt']['rendered'] ?? '',
        'slug'  => $p['slug'] ?? '',
    ], $data);
}
