<?php

$slug = preg_replace('/[^a-z0-9\-]/', '', (string) ($_GET['slug'] ?? ''));
$post = db_one("SELECT * FROM blog_posts WHERE slug=? AND status='published'", [$slug]);
if (!$post) { http_response_code(404); layout('errors/404'); exit; }

$jsonld = [
    '@context' => 'https://schema.org',
    '@type'    => 'BlogPosting',
    'headline' => $post['title'],
    'datePublished' => $post['published_at'],
    'dateModified'  => $post['updated_at'],
    'mainEntityOfPage' => url('/blog/' . $post['slug'] . '.html'),
    'description' => $post['meta_description'] ?: $post['excerpt'],
    'image'   => $post['og_image'] ?: null,
    'author'  => ['@type' => 'Organization', 'name' => setting('site_name')],
    'publisher' => ['@type' => 'Organization', 'name' => setting('site_name')],
];
layout('public/blog_show', [
    'post' => $post,
    'seo'  => [
        'title'       => $post['meta_title'] ?: ($post['title'] . ' - ' . setting('site_name')),
        'description' => $post['meta_description'] ?: $post['excerpt'],
        'canonical'   => url('/blog/' . $post['slug'] . '.html'),
        'og_image'    => $post['og_image'] ?: null,
        'og_type'     => 'article',
        'jsonld'      => $jsonld,
    ],
]);
