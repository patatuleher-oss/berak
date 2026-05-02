<?php

function seo_default(): array {
    $row = setting_all();
    return [
        'site_name'   => $row['site_name']   ?? 'OTPVerify',
        'tagline'     => $row['site_tagline'] ?? 'Instant Virtual Numbers for OTP Verification',
        'description' => $row['site_description'] ?? 'Bypass SMS verification instantly with our reliable, disposable virtual numbers. Fast, secure access without sharing your real phone number.',
        'keywords'    => $row['site_keywords'] ?? 'virtual number, OTP, sms verification, temporary number, disposable phone, sms receive',
        'og_image'    => $row['site_og_image'] ?? url('assets/og-default.svg'),
        'twitter'     => $row['site_twitter']  ?? '@otpverify',
    ];
}

function seo_render(array $opts = []): string {
    $d = seo_default();
    $title = $opts['title'] ?? ($d['site_name'] . ' - ' . $d['tagline']);
    $desc  = $opts['description'] ?? $d['description'];
    $kw    = $opts['keywords'] ?? $d['keywords'];
    $url   = $opts['canonical'] ?? (($_SERVER['REQUEST_SCHEME'] ?? 'https') . '://' . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? '/'));
    $url   = strtok($url, '?');
    $img   = $opts['og_image'] ?? $d['og_image'];
    $robots = $opts['robots'] ?? 'index,follow';
    $type  = $opts['og_type'] ?? 'website';

    $jsonLd = $opts['jsonld'] ?? [
        '@context' => 'https://schema.org',
        '@type'    => 'WebSite',
        'name'     => $d['site_name'],
        'url'      => url('/'),
        'description' => $desc,
    ];

    $h  = '<title>' . e($title) . '</title>' . "\n";
    $h .= '<meta name="description" content="' . e($desc) . '">' . "\n";
    $h .= '<meta name="keywords" content="' . e($kw) . '">' . "\n";
    $h .= '<meta name="robots" content="' . e($robots) . '">' . "\n";
    $h .= '<link rel="canonical" href="' . e($url) . '">' . "\n";
    $h .= '<meta property="og:type" content="' . e($type) . '">' . "\n";
    $h .= '<meta property="og:title" content="' . e($title) . '">' . "\n";
    $h .= '<meta property="og:description" content="' . e($desc) . '">' . "\n";
    $h .= '<meta property="og:url" content="' . e($url) . '">' . "\n";
    $h .= '<meta property="og:site_name" content="' . e($d['site_name']) . '">' . "\n";
    $h .= '<meta property="og:image" content="' . e($img) . '">' . "\n";
    $h .= '<meta name="twitter:card" content="summary_large_image">' . "\n";
    $h .= '<meta name="twitter:site" content="' . e($d['twitter']) . '">' . "\n";
    $h .= '<meta name="twitter:title" content="' . e($title) . '">' . "\n";
    $h .= '<meta name="twitter:description" content="' . e($desc) . '">' . "\n";
    $h .= '<meta name="twitter:image" content="' . e($img) . '">' . "\n";
    $h .= '<script type="application/ld+json">' . json_encode($jsonLd, JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
    return $h;
}

function send_security_headers(): void {
    if (headers_sent()) return;
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
}
