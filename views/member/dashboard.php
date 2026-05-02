<div class="grid md:grid-cols-3 gap-4">
  <div class="card p-5"><div class="text-slate-500 text-sm">Total Orders</div><div class="text-3xl font-bold mt-1"><?= (int) $user['total_orders'] ?></div></div>
  <div class="card p-5"><div class="text-slate-500 text-sm">Active Orders</div><div class="text-3xl font-bold mt-1"><?= (int) $stats['orders_active'] ?> / <?= MAX_ACTIVE_ORDERS ?></div></div>
  <div class="card p-5"><div class="text-slate-500 text-sm">Total Deposit</div><div class="text-3xl font-bold mt-1"><?= fmt_money($stats['deposits_total']) ?></div></div>
</div>

<div class="card p-5 mt-5">
  <div class="flex items-center justify-between mb-3">
    <h2 class="font-bold text-lg">Recent Orders</h2>
    <a href="<?= url('/member/history') ?>" class="text-sm text-emerald-600">View all →</a>
  </div>
  <?php if (!$recent): ?><div class="text-slate-400 text-center py-12 text-sm">No orders yet. <a class="text-emerald-600" href="<?= url('/member/order') ?>">Place one →</a></div><?php else: ?>
  <div class="overflow-x-auto"><table class="w-full text-sm">
    <thead class="text-left text-slate-500"><tr><th class="p-2">Service</th><th class="p-2">Country</th><th class="p-2">Phone</th><th class="p-2">Status</th><th class="p-2">Code</th><th class="p-2">When</th></tr></thead>
    <tbody>
    <?php foreach ($recent as $o): ?>
      <tr class="border-t">
        <td class="p-2 font-medium"><?= e($o['service_name']) ?></td>
        <td class="p-2"><?= e($o['country_name']) ?></td>
        <td class="p-2 font-mono"><?= e($o['phone_number'] ?? '-') ?></td>
        <td class="p-2"><span class="text-xs px-2 py-1 rounded <?= ['waiting'=>'bg-amber-50 text-amber-600','received'=>'bg-emerald-50 text-emerald-600','expired'=>'bg-slate-100 text-slate-500','cancelled'=>'bg-rose-50 text-rose-500','failed'=>'bg-rose-50 text-rose-500'][$o['status']] ?? '' ?>"><?= e($o['status']) ?></span></td>
        <td class="p-2 font-mono"><?= e($o['sms_code'] ?? '-') ?></td>
        <td class="p-2 text-slate-500"><?= nice_time($o['created_at']) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody></table></div>
  <?php endif; ?>
</div>

<div class="card p-5 mt-5">
  <h2 class="font-bold text-lg mb-2">Profile</h2>
  <div class="text-sm grid sm:grid-cols-2 gap-3">
    <div><div class="text-slate-500 text-xs">Email</div><div class="font-medium"><?= e($user['email']) ?></div></div>
    <div><div class="text-slate-500 text-xs">Member since</div><div class="font-medium"><?= e(date('M Y', strtotime($user['created_at']))) ?></div></div>
    <div><div class="text-slate-500 text-xs">Referral code</div><div class="font-mono"><?= e($user['referral_code']) ?></div></div>
    <div><div class="text-slate-500 text-xs">Last login</div><div><?= nice_time($user['last_login_at']) ?></div></div>
  </div>
</div>
