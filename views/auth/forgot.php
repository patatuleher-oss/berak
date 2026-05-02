<div class="max-w-md mx-auto py-16 px-4">
  <div class="card shadow-soft p-7">
    <h1 class="text-2xl font-bold">Forgot PIN</h1>
    <?php if (!empty($error)): ?><div class="mt-4 bg-rose-50 border border-rose-100 text-rose-600 text-sm p-3 rounded-lg"><?= e($error) ?></div><?php endif; ?>
    <?php if (!empty($success)): ?><div class="mt-4 bg-emerald-50 text-emerald-700 text-sm p-3 rounded-lg"><?= e($success) ?></div><?php endif; ?>
    <form method="post" class="mt-5 space-y-4">
      <?= csrf_field() ?>
      <div><label class="text-sm font-medium">Email</label><input type="email" name="email" required class="w-full mt-1 px-3 py-2 border rounded-lg"></div>
      <button class="btn btn-primary w-full justify-center">Send reset link</button>
    </form>
  </div>
</div>
