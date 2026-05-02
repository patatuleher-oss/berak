<?php $user = $user ?? auth_user(); ?><!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<?= seo_render($seo ?? []) ?>
<script src="https://cdn.tailwindcss.com"></script>
<style>
.card{background:#fff;border:1px solid #eef0f4;border-radius:14px;}
.shadow-soft{box-shadow:0 1px 2px rgba(0,0,0,.04),0 8px 24px -8px rgba(0,0,0,.06);}
.btn{display:inline-flex;align-items:center;gap:.4rem;padding:.55rem 1rem;border-radius:.55rem;font-weight:600;font-size:.875rem;}
.btn-primary{background:#3358ff;color:#fff;} .btn-primary:hover{background:#1f43ee;}
.btn-outline{border:1px solid #d4d4d8;background:#fff;}
.menu a{display:flex;gap:.6rem;align-items:center;padding:.55rem .75rem;border-radius:.55rem;color:#475569;font-size:.92rem;}
.menu a:hover{background:#f1f5f9;color:#0f172a;}
.menu a.active{background:#dbe7ff;color:#1735c4;font-weight:600;}
</style>
</head><body class="bg-slate-50 text-slate-800">
<?php if (!empty($user['__impersonating'])): ?>
  <div class="bg-amber-100 text-amber-800 text-sm text-center py-2">You are impersonating <b><?= e($user['email']) ?></b>. <a class="underline" href="<?= url('/admin/stop-impersonate') ?>">Stop</a></div>
<?php endif; ?>
<div class="max-w-7xl mx-auto px-3 py-5 grid grid-cols-12 gap-5">
  <aside class="col-span-12 md:col-span-3 lg:col-span-2">
    <div class="card p-4">
      <div class="text-xs uppercase tracking-wider text-slate-400 mb-2">Menu</div>
      <nav class="menu space-y-1">
        <a href="<?= url('/member') ?>" class="<?= ($active==='dashboard'?'active':'') ?>">📊 Dashboard</a>
        <a href="<?= url('/member/order') ?>" class="<?= (in_array($active,['order','order_detail'])?'active':'') ?>">📞 New Order</a>
        <a href="<?= url('/member/history') ?>" class="<?= ($active==='history'?'active':'') ?>">🕘 History</a>
        <a href="<?= url('/member/pricing') ?>" class="<?= ($active==='pricing'?'active':'') ?>">💲 All Prices</a>
        <a href="<?= url('/member/deposit') ?>" class="<?= ($active==='deposit'?'active':'') ?>">💳 Top Up</a>
        <a href="<?= url('/member/referral') ?>" class="<?= ($active==='referral'?'active':'') ?>">🤝 Referral</a>
        <a href="<?= url('/member/tickets') ?>" class="<?= (in_array($active,['tickets','ticket_view'])?'active':'') ?>">🎫 Support</a>
        <a href="<?= url('/member/profile') ?>" class="<?= ($active==='profile'?'active':'') ?>">⚙️ Profile</a>
        <?php if ((int) $user['is_admin'] === 1): ?>
          <a href="<?= url('/admin') ?>" class="text-emerald-600">🛡️ Admin</a>
        <?php endif; ?>
        <a href="<?= url('/logout') ?>" class="text-rose-500">🚪 Logout</a>
      </nav>
    </div>
    <div class="card p-4 mt-4">
      <div class="text-xs text-slate-500">Current Balance</div>
      <div class="text-2xl font-bold mt-1"><?= fmt_money($user['balance']) ?></div>
      <a href="<?= url('/member/deposit') ?>" class="btn btn-primary w-full justify-center mt-3">Add Funds</a>
    </div>
  </aside>
  <main class="col-span-12 md:col-span-9 lg:col-span-10"><?= $__content ?? '' ?></main>
</div>
</body></html>
