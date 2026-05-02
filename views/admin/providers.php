<div class="card p-5">
  <h2 class="text-lg font-bold">Providers</h2>
  <?php if ($flash_info): ?><div class="bg-emerald-50 text-emerald-700 text-sm p-3 rounded mt-2"><?= e($flash_info) ?></div><?php endif; ?>
  <?php if ($flash_err): ?><div class="bg-rose-50 text-rose-600 text-sm p-3 rounded mt-2"><?= e($flash_err) ?></div><?php endif; ?>
  <table class="w-full text-sm mt-3">
    <thead class="text-slate-500 text-left"><tr><th class="p-2">Code</th><th class="p-2">Name</th><th class="p-2">Priority</th><th class="p-2">Health</th><th class="p-2">Orders</th><th class="p-2">Balance</th><th class="p-2">API key</th><th class="p-2">Last sync</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $p): $rate = $p['total_orders']>0 ? round($p['success_orders']*100/$p['total_orders']) : 100; ?>
      <tr class="border-t align-top">
        <form method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="save">
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <td class="p-2"><b><?= e($p['code']) ?></b></td>
          <td class="p-2"><input name="name" value="<?= e($p['name']) ?>" class="px-2 py-1 border rounded w-28"></td>
          <td class="p-2"><input name="priority" type="number" value="<?= (int)$p['priority'] ?>" class="px-2 py-1 border rounded w-16"></td>
          <td class="p-2"><span class="text-xs px-2 py-1 rounded <?= $rate>=80?'bg-emerald-50 text-emerald-600':($rate>=50?'bg-amber-50 text-amber-600':'bg-rose-50 text-rose-500') ?>"><?= $rate ?>%</span></td>
          <td class="p-2"><?= $p['success_orders'] ?>/<?= $p['total_orders'] ?></td>
          <td class="p-2"><?= $p['last_balance']!==null?'$'.number_format((float)$p['last_balance'],2):'<span class=text-slate-400>—</span>' ?></td>
          <td class="p-2"><textarea name="api_key" class="px-2 py-1 border rounded text-xs w-64 h-12"><?= e($p['api_key']) ?></textarea></td>
          <td class="p-2 text-slate-500"><?= e($p['last_sync_at'] ?? '—') ?></td>
          <td class="p-2 space-x-1 whitespace-nowrap">
            <button class="btn btn-outline text-xs">Save</button>
        </form>
            <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="btn btn-outline text-xs <?= $p['enabled']?'text-emerald-600':'text-rose-500' ?>"><?= $p['enabled']?'Enabled':'Disabled' ?></button></form>
            <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="action" value="sync"><input type="hidden" name="code" value="<?= e($p['code']) ?>"><button class="btn btn-outline text-xs">Sync now</button></form>
            <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="action" value="check_balance"><input type="hidden" name="code" value="<?= e($p['code']) ?>"><button class="btn btn-outline text-xs">Check $</button></form>
          </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
