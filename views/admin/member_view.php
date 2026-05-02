<div class="card p-5">
  <a href="<?= url('/admin/members') ?>" class="text-sm text-slate-500">← Members</a>
  <h2 class="text-xl font-bold mt-2"><?= e($u['email']) ?> · <span class="text-slate-500"><?= e($u['name']) ?></span></h2>
  <div class="mt-3 grid md:grid-cols-3 gap-3 text-sm">
    <div class="card p-3 bg-slate-50"><div class="text-xs text-slate-500">Balance</div><div class="text-lg font-bold">$<?= number_format($u['balance'],2) ?></div></div>
    <div class="card p-3 bg-slate-50"><div class="text-xs text-slate-500">Total deposits</div><div>$<?= number_format($u['total_deposit'],2) ?></div></div>
    <div class="card p-3 bg-slate-50"><div class="text-xs text-slate-500">Total orders</div><div><?= $u['total_orders'] ?></div></div>
  </div>

  <div class="mt-4 flex gap-2 flex-wrap">
    <form method="post" class="flex gap-2 items-center">
      <?= csrf_field() ?><input type="hidden" name="action" value="add_balance">
      <input name="amount" type="number" step="0.01" min="0.01" placeholder="amount" class="px-3 py-2 border rounded-lg w-32">
      <input name="note" placeholder="note" class="px-3 py-2 border rounded-lg">
      <button class="btn btn-primary">Add balance</button>
    </form>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="toggle_status"><button class="btn btn-outline"><?= $u['status']?'Suspend':'Activate' ?></button></form>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="set_admin"><input type="hidden" name="is_admin" value="<?= $u['is_admin']?0:1 ?>"><button class="btn btn-outline"><?= $u['is_admin']?'Revoke admin':'Make admin' ?></button></form>
    <a href="<?= url('/admin/impersonate/' . $u['id']) ?>" class="btn btn-outline" onclick="return confirm('Login as this user?')">Login as user</a>
  </div>
</div>

<div class="card p-5 mt-4">
  <h3 class="font-bold">Last 30 orders</h3>
  <table class="w-full text-sm mt-2">
    <thead class="text-slate-500 text-left"><tr><th class="p-2">#</th><th class="p-2">Service</th><th class="p-2">Country</th><th class="p-2">Status</th><th class="p-2">$</th><th class="p-2">When</th></tr></thead>
    <tbody>
    <?php foreach ($orders as $o): ?>
      <tr class="border-t"><td class="p-2">#<?= $o['id'] ?></td><td class="p-2"><?= e($o['service_name']) ?></td><td class="p-2"><?= e($o['country_name']) ?></td><td class="p-2"><?= e($o['status']) ?></td><td class="p-2 font-mono">$<?= number_format($o['price_usd'],2) ?></td><td class="p-2 text-slate-500"><?= nice_time($o['created_at']) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="card p-5 mt-4">
  <h3 class="font-bold">Last deposits</h3>
  <table class="w-full text-sm mt-2">
    <thead class="text-slate-500 text-left"><tr><th class="p-2">#</th><th class="p-2">Gateway</th><th class="p-2">$</th><th class="p-2">Status</th><th class="p-2">When</th></tr></thead>
    <tbody>
    <?php foreach ($deps as $d): ?>
      <tr class="border-t"><td class="p-2">#<?= $d['id'] ?></td><td class="p-2"><?= e($d['gateway']) ?></td><td class="p-2 font-mono">$<?= number_format($d['amount_usd'],2) ?></td><td class="p-2"><?= e($d['status']) ?></td><td class="p-2 text-slate-500"><?= nice_time($d['created_at']) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
