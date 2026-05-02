<div class="grid md:grid-cols-2 gap-5">
  <div class="card p-5">
    <h2 class="text-lg font-bold">Account</h2>
    <div class="text-sm mt-3 space-y-2">
      <div><span class="text-slate-500">Email:</span> <b><?= e($user['email']) ?></b></div>
      <div><span class="text-slate-500">Name:</span> <?= e($user['name']) ?></div>
      <div><span class="text-slate-500">Balance:</span> <?= fmt_money($user['balance']) ?></div>
      <div><span class="text-slate-500">Referral code:</span> <code><?= e($user['referral_code']) ?></code></div>
    </div>

    <h3 class="font-bold mt-6 mb-2">Change PIN</h3>
    <?php if (!empty($error)): ?><div class="bg-rose-50 text-rose-600 text-sm p-3 rounded-lg mb-2"><?= e($error) ?></div><?php endif; ?>
    <?php if (!empty($info)): ?><div class="bg-emerald-50 text-emerald-700 text-sm p-3 rounded-lg mb-2"><?= e($info) ?></div><?php endif; ?>
    <form method="post" class="space-y-3">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="change_pin">
      <input name="current_pin" inputmode="numeric" placeholder="Current PIN" required class="w-full px-3 py-2 border rounded-lg font-mono">
      <input name="new_pin" inputmode="numeric" placeholder="New PIN (6-12 digits)" required class="w-full px-3 py-2 border rounded-lg font-mono">
      <button class="btn btn-primary">Update PIN</button>
    </form>
  </div>

  <div class="card p-5">
    <h2 class="text-lg font-bold">Webhook</h2>
    <p class="text-sm text-slate-500 mt-1">Receive incoming SMS via HTTP POST in real time.</p>
    <form method="post" class="space-y-3 mt-3">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="webhook">
      <input type="url" name="webhook_url" placeholder="https://yourapp.com/sms-hook" value="<?= e($user['webhook_url'] ?? '') ?>" class="w-full px-3 py-2 border rounded-lg">
      <button class="btn btn-primary">Save</button>
    </form>
  </div>
</div>
