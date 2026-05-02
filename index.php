<?php
declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

send_security_headers();

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = '/' . trim($path, '/');

// 1. Static-ish endpoints
if ($path === '/sitemap.xml')       { require __DIR__ . '/routes/sitemap.php'; exit; }
if ($path === '/robots.txt')        { header('Content-Type: text/plain'); echo "User-agent: *\nAllow: /\nSitemap: " . url('/sitemap.xml') . "\n"; exit; }
if ($path === '/install.php')       { require __DIR__ . '/install.php'; exit; }

// 2. Webhooks
if ($path === '/webhook/rampex')    { require __DIR__ . '/routes/webhook_rampex.php'; exit; }

// 3. Auth pages
if ($path === '/login')             { require __DIR__ . '/routes/auth_login.php'; exit; }
if ($path === '/register')          { require __DIR__ . '/routes/auth_register.php'; exit; }
if ($path === '/forgot-password')   { require __DIR__ . '/routes/auth_forgot.php'; exit; }
if ($path === '/reset-password')    { require __DIR__ . '/routes/auth_reset.php'; exit; }
if ($path === '/logout')            { logout_user(); redirect('/'); }

// 4. AJAX public endpoints
if (str_starts_with($path, '/api/public/')) {
    require __DIR__ . '/routes/api_public.php';
    exit;
}

// 5. Member area
if (str_starts_with($path, '/member')) {
    require __DIR__ . '/routes/member.php';
    exit;
}

// 6. Admin area
if (str_starts_with($path, '/admin')) {
    require __DIR__ . '/routes/admin.php';
    exit;
}

// 7. Cron endpoints (protected via token)
if (str_starts_with($path, '/cron/')) {
    require __DIR__ . '/routes/cron.php';
    exit;
}

// 8. Blog
if ($path === '/blog' || $path === '/blog/') {
    require __DIR__ . '/routes/blog_index.php';
    exit;
}
if (preg_match('~^/blog/([a-z0-9\-]+)\.html$~', $path, $m)) {
    $_GET['slug'] = $m[1];
    require __DIR__ . '/routes/blog_show.php';
    exit;
}

// 9. Public landing page
if ($path === '/' || $path === '') {
    require __DIR__ . '/routes/landing.php';
    exit;
}

if ($path === '/pricing' || $path === '/inventory') {
    require __DIR__ . '/routes/pricing.php'; exit;
}

http_response_code(404);
layout('errors/404', ['title' => 'Page not found']);
