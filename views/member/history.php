<div class="card p-5">
  <h2 class="text-lg font-bold">Order History</h2>
  <table class="w-full text-sm mt-3">
    <thead><tr class="text-left text-slate-500"><th class="p-2">#</th><th class="p-2">Service</th><th class="p-2">Country</th><th class="p-2">Provider</th><th class="p-2">Phone</th><th class="p-2">Code</th><th class="p-2">Status</th><th class="p-2">Cost</th><th class="p-2">When</th></tr></thead>
    <tbody>
    <?php foreach ($orders as $o): ?>
      <tr class="border-t">
        <td class="p-2"><a class="text-blue-600" href="<?= url('/member/order/' . $o['id']) ?>">#<?= (int)$o['id'] ?></a></td>
        <td class="p-2"><?= e($o['service_name']) ?></td>
        <td class="p-2"><?= e($o['country_name']) ?></td>
        <td class="p-2"><?= e($o['provider_code']) ?></td>
        <td class="p-2 font-mono"><?= e($o['phone_number'] ?? '-') ?></td>
        <td class="p-2 font-mono"><?= e($o['sms_code'] ?? '-') ?></td>
        <td class="p-2"><span class="text-xs px-2 py-1 rounded <?= ['waiting'=>'bg-amber-50 text-amber-600','received'=>'bg-emerald-50 text-emerald-600','expired'=>'bg-slate-100 text-slate-500','cancelled'=>'bg-rose-50 text-rose-500','failed'=>'bg-rose-50 text-rose-500'][$o['status']] ?? '' ?>"><?= e($o['status']) ?></span></td>
        <td class="p-2"><?= $o['debited'] ? fmt_money($o['price_usd']) : '<span class=text-slate-400>—</span>' ?></td>
        <td class="p-2 text-slate-500"><?= e($o['created_at']) ?></td>
      </tr>
    <?php endforeach; if(!$orders): ?><tr><td colspan="9" class="p-8 text-center text-slate-400">No orders</td></tr><?php endif; ?>
    </tbody>
  </table>
  <div class="mt-4 flex justify-center gap-1">
    <?php for ($i=1; $i<=$pages; $i++): ?>
      <a href="?page=<?= $i ?>" class="px-3 py-1 text-sm rounded <?= $i===$page?'bg-blue-100 text-blue-700':'hover:bg-slate-100' ?>"><?= $i ?></a>
    <?php endfor; ?>
  </div>
</div>
