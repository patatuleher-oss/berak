<div class="grid md:grid-cols-2 gap-5">
  <div class="card p-5">
    <h2 class="text-lg font-bold">Top up balance</h2>
    <p class="text-sm text-slate-500 mt-1">Minimum deposit: $<?= DEPOSIT_MIN_USD ?>. Deposits expire after 30 minutes; you can have up to 2 active deposits.</p>
    <?php if (!empty($error)): ?><div class="mt-3 bg-rose-50 text-rose-600 text-sm p-3 rounded-lg"><?= e($error) ?></div><?php endif; ?>
    <?php if (!empty($info)): ?><div class="mt-3 bg-emerald-50 text-emerald-700 text-sm p-3 rounded-lg"><?= e($info) ?></div><?php endif; ?>
    <form method="post" class="mt-4 space-y-4">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="create">
      <div>
        <label class="text-sm font-medium">Amount (USD)</label>
        <div class="flex gap-2 mt-2">
          <?php foreach ([5,10,20,50,100] as $a): ?>
            <button type="button" onclick="document.getElementById('amt').value=<?= $a ?>" class="btn btn-outline">$<?= $a ?></button>
          <?php endforeach; ?>
        </div>
        <input id="amt" type="number" min="<?= DEPOSIT_MIN_USD ?>" step="0.01" name="amount" required class="w-full mt-2 px-3 py-2 border rounded-lg" value="10">
      </div>
      <div>
        <label class="text-sm font-medium">Payment Method</label>
        <div class="grid grid-cols-2 gap-2 mt-2">
          <?php foreach (RAMPEX_PROVIDERS as $code => $label): ?>
            <label class="border rounded-lg p-3 flex items-center gap-2 cursor-pointer hover:bg-slate-50">
              <input type="radio" name="gateway" value="<?= e($code) ?>" <?= $code==='stripe'?'checked':'' ?>>
              <span class="text-sm"><?= e($label) ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>
      <button class="btn btn-primary w-full justify-center">Continue to payment →</button>
    </form>
  </div>

  <div class="card p-5">
    <h2 class="text-lg font-bold">Active & Recent Deposits</h2>
    <table class="w-full text-sm mt-3">
      <thead class="text-slate-500 text-left"><tr><th class="p-2">#</th><th class="p-2">Amount</th><th class="p-2">Status</th><th class="p-2">Time</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($deposits as $d):
        $createdTs = strtotime($d['created_at']);
        $cancelable = $d['status'] === 'pending' && (time() - $createdTs) >= DEPOSIT_CANCEL_AFTER_MIN * 60;
      ?>
        <tr class="border-t">
          <td class="p-2 font-mono">#<?= (int) $d['id'] ?></td>
          <td class="p-2"><?= fmt_money($d['amount_usd']) ?></td>
          <td class="p-2"><span class="text-xs px-2 py-1 rounded <?= ['pending'=>'bg-amber-50 text-amber-600','completed'=>'bg-emerald-50 text-emerald-600','expired'=>'bg-slate-100 text-slate-500','cancelled'=>'bg-rose-50 text-rose-500','failed'=>'bg-rose-50 text-rose-500'][$d['status']] ?? '' ?>"><?= e($d['status']) ?></span></td>
          <td class="p-2 text-slate-500"><?= nice_time($d['created_at']) ?></td>
          <td class="p-2">
            <?php if ($d['status']==='pending'): ?>
              <a href="<?= e($d['payment_url'] ?? '#') ?>" target="_blank" class="text-blue-600 text-xs">Pay</a>
              <?php if ($cancelable): ?>
                <form method="post" class="inline" onsubmit="return confirm('Cancel deposit?')">
                  <?= csrf_field() ?><input type="hidden" name="action" value="cancel"><input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
                  <button class="text-rose-500 text-xs ml-2">Cancel</button>
                </form>
              <?php endif; ?>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; if(!$deposits): ?><tr><td colspan="5" class="p-4 text-center text-slate-400">No deposits yet</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
