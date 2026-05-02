<div class="card p-5">
  <h2 class="text-lg font-bold">Provider Balances</h2>
  <p class="text-sm text-slate-500 mt-1">Run via <code><?= e(url('/cron/balances?token=...')) ?></code> or use "Check $" buttons on the providers page.</p>
  <table class="w-full text-sm mt-4">
    <thead class="text-slate-500 text-left"><tr><th class="p-2">Provider</th><th class="p-2">Last balance</th><th class="p-2">Last checked</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $p): ?>
      <tr class="border-t">
        <td class="p-2"><b><?= e($p['name']) ?></b> · <?= e($p['code']) ?></td>
        <td class="p-2 font-mono"><?= $p['last_balance']!==null?'$'.number_format((float)$p['last_balance'],4):'<span class=text-slate-400>not checked</span>' ?></td>
        <td class="p-2 text-slate-500"><?= e($p['last_balance_at'] ?? '—') ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
