<div class="max-w-md mx-auto py-16 px-4">
  <div class="card shadow-soft p-7">
    <h1 class="text-2xl font-bold">Welcome back</h1>
    <p class="text-sm text-slate-500 mt-1">Login with your email and PIN.</p>
    <?php if (!empty($error)): ?><div class="mt-4 bg-rose-50 border border-rose-100 text-rose-600 text-sm p-3 rounded-lg"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="mt-5 space-y-4">
      <?= csrf_field() ?>
      <div><label class="text-sm font-medium">Email</label><input type="email" name="email" required class="w-full mt-1 px-3 py-2 border rounded-lg"></div>
      <div><label class="text-sm font-medium">PIN</label><input name="pin" inputmode="numeric" required class="w-full mt-1 px-3 py-2 border rounded-lg font-mono"></div>
      <button class="btn btn-primary w-full justify-center">Login</button>
    </form>
    <div class="mt-4 text-sm flex justify-between">
      <a class="text-slate-500" href="<?= url('/forgot-password') ?>">Forgot PIN?</a>
      <a class="text-emerald-600" href="<?= url('/register') ?>">Create account</a>
    </div>
  </div>
</div>
