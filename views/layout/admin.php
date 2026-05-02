<?php $user = $user ?? auth_user(); ?><!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<?= seo_render($seo ?? []) ?>
<script src="https://cdn.tailwindcss.com"></script>
<style>
.card{background:#fff;border:1px solid #eef0f4;border-radius:14px;}
.shadow-soft{box-shadow:0 1px 2px rgba(0,0,0,.04),0 8px 24px -8px rgba(0,0,0,.06);}
.btn{display:inline-flex;align-items:center;gap:.4rem;padding:.5rem .9rem;border-radius:.5rem;font-weight:600;font-size:.875rem;}
.btn-primary{background:#3358ff;color:#fff;}.btn-primary:hover{background:#1f43ee;}
.btn-outline{border:1px solid #d4d4d8;background:#fff;}
.menu a{display:flex;gap:.5rem;align-items:center;padding:.45rem .7rem;border-radius:.5rem;color:#475569;font-size:.86rem;}
.menu a:hover{background:#f1f5f9;}
.menu a.active{background:#dbe7ff;color:#1735c4;font-weight:600;}
</style>
</head><body class="bg-slate-50 text-slate-800">
<div class="max-w-[1400px] mx-auto px-3 py-5 grid grid-cols-12 gap-5">
  <aside class="col-span-12 md:col-span-3 lg:col-span-2">
    <div class="card p-4">
      <div class="text-xs uppercase tracking-wider text-slate-400 mb-2">Admin</div>
      <nav class="menu space-y-1">
        <a href="<?= url('/admin') ?>" class="<?= $active==='dashboard'?'active':'' ?>">📊 Dashboard</a>
        <a href="<?= url('/admin/members') ?>" class="<?= str_contains($active,'member')?'active':'' ?>">👥 Members</a>
        <a href="<?= url('/admin/providers') ?>" class="<?= $active==='providers'?'active':'' ?>">🛰 Providers</a>
        <a href="<?= url('/admin/balances') ?>" class="<?= $active==='balances'?'active':'' ?>">💰 Provider balances</a>
        <a href="<?= url('/admin/pricing') ?>" class="<?= $active==='pricing'?'active':'' ?>">💲 Pricing markup</a>
        <a href="<?= url('/admin/kurs') ?>" class="<?= $active==='kurs'?'active':'' ?>">💱 IDR→USD rate</a>
        <a href="<?= url('/admin/seo') ?>" class="<?= $active==='seo'?'active':'' ?>">🔎 SEO</a>
        <a href="<?= url('/admin/footer') ?>" class="<?= $active==='footer'?'active':'' ?>">📝 Footer</a>
        <a href="<?= url('/admin/popup') ?>" class="<?= $active==='popup'?'active':'' ?>">🪟 Popup</a>
        <a href="<?= url('/admin/blog') ?>" class="<?= str_contains($active,'blog')?'active':'' ?>">📰 Blog</a>
        <a href="<?= url('/admin/tickets') ?>" class="<?= str_contains($active,'ticket')?'active':'' ?>">🎫 Support tickets</a>
        <a href="<?= url('/admin/telegram') ?>" class="<?= $active==='telegram'?'active':'' ?>">📨 Telegram alerts</a>
        <a href="<?= url('/admin/smtp') ?>" class="<?= $active==='smtp'?'active':'' ?>">✉️ SMTP</a>
        <a href="<?= url('/admin/logs') ?>" class="<?= $active==='logs'?'active':'' ?>">🪵 Logs</a>
        <a href="<?= url('/member') ?>" class="text-emerald-600">↩ Member view</a>
        <a href="<?= url('/logout') ?>" class="text-rose-500">🚪 Logout</a>
      </nav>
    </div>
  </aside>
  <main class="col-span-12 md:col-span-9 lg:col-span-10"><?= $__content ?? '' ?></main>
</div>
</body></html>
