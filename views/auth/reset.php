<div class="max-w-md mx-auto py-16 px-4">
  <div class="card shadow-soft p-7">
    <h1 class="text-2xl font-bold">Reset PIN</h1>
    <?php if (!empty($error)): ?><div class="mt-4 bg-rose-50 text-rose-600 text-sm p-3 rounded-lg"><?= e($error) ?></div><?php endif; ?>
    <?php if (!empty($done)): ?>
      <div class="mt-4 bg-emerald-50 text-emerald-700 text-sm p-3 rounded-lg">PIN reset successfully. <a href="<?= url('/login') ?>">Login</a></div>
    <?php elseif (empty($error)): ?>
      <form method="post" class="mt-5 space-y-4">
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <div><label class="text-sm font-medium">New PIN (6-12 digits)</label><input name="pin" inputmode="numeric" pattern="\d{6,12}" required class="w-full mt-1 px-3 py-2 border rounded-lg font-mono"></div>
        <button class="btn btn-primary w-full justify-center">Update PIN</button>
      </form>
    <?php endif; ?>
  </div>
</div>
