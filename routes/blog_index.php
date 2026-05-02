<?php

$posts = db_all("SELECT * FROM blog_posts WHERE status='published' ORDER BY published_at DESC LIMIT 50");
layout('public/blog_index', [
    'posts' => $posts,
    'seo'   => [
        'title' => 'Blog - ' . setting('site_name'),
        'description' => 'Tutorials, news and updates from ' . setting('site_name'),
        'canonical' => url('/blog'),
        'jsonld' => ['@context' => 'https://schema.org', '@type' => 'Blog', 'name' => setting('site_name') . ' Blog', 'url' => url('/blog')],
    ],
]);
