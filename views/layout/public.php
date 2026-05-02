<?php
$user = auth_user();
$seoOpts = $seo ?? [];
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?= seo_render($seoOpts) ?>
<link rel="preconnect" href="https://cdn.tailwindcss.com">
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = { theme: { extend: { colors: { brand: { 50:'#eef4ff',100:'#dbe7ff',500:'#3358ff',600:'#1f43ee',700:'#1735c4' } } } } };
</script>
<style>
.gradient-hero{background:radial-gradient(60% 50% at 50% 0%,#e8fff0 0%,rgba(232,255,240,0) 80%),linear-gradient(180deg,#fbfbfd,#fff);}
.btn{display:inline-flex;align-items:center;gap:.5rem;padding:.65rem 1.1rem;border-radius:.6rem;font-weight:600;}
.btn-primary{background:#16a34a;color:#fff;} .btn-primary:hover{background:#138a3f;}
.btn-outline{border:1px solid #d4d4d8;background:#fff;}
.card{background:#fff;border:1px solid #eef0f4;border-radius:14px;}
.shadow-soft{box-shadow:0 1px 2px rgba(0,0,0,.04),0 8px 24px -8px rgba(0,0,0,.06);}
</style>
</head>
<body class="text-slate-800 bg-white">
<?php include VIEW_PATH . '/partials/popup.php'; ?>
<header class="border-b border-slate-100 sticky top-0 bg-white/80 backdrop-blur z-30">
  <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
    <div class="flex items-center gap-8">
      <a href="<?= url('/') ?>" class="font-bold text-xl">
        <span class="inline-block w-7 h-7 rounded-md bg-emerald-500 text-white text-center leading-7 mr-1">O</span>
        <?= e(setting('site_name', 'OTPVerify')) ?>
      </a>
      <nav class="hidden md:flex gap-6 text-sm text-slate-600">
        <a href="<?= url('/#services') ?>" class="hover:text-slate-900">Services</a>
        <a href="<?= url('/pricing') ?>" class="hover:text-slate-900">Pricing</a>
        <a href="<?= url('/blog') ?>" class="hover:text-slate-900">Blog</a>
        <a href="<?= url('/#faq') ?>" class="hover:text-slate-900">FAQ</a>
      </nav>
    </div>
    <div class="flex items-center gap-2">
      <?php if ($user): ?>
        <a href="<?= url('/member') ?>" class="btn btn-outline text-sm">Member Area</a>
      <?php else: ?>
        <a href="<?= url('/login') ?>" class="text-slate-600 text-sm hover:text-slate-900 px-3">Login</a>
        <a href="<?= url('/register') ?>" class="btn btn-primary text-sm">Get Started</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<main><?= $__content ?? '' ?></main>

<?php include VIEW_PATH . '/partials/footer.php'; ?>
</body>
</html>
