<div class="grid md:grid-cols-2 gap-4">
  <div class="card p-5">
    <div class="flex items-center justify-between gap-2">
      <h2 class="text-lg font-bold">Audit logs</h2>
      <form><input name="type" value="<?= e($type) ?>" placeholder="filter type prefix" class="px-3 py-1 border rounded text-sm"></form>
    </div>
    <table class="w-full text-xs mt-3">
      <thead class="text-slate-500 text-left"><tr><th class="p-1">Type</th><th class="p-1">User</th><th class="p-1">Message</th><th class="p-1">When</th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr class="border-t"><td class="p-1"><span class="px-1.5 rounded bg-slate-100"><?= e($r['type']) ?></span></td><td class="p-1"><?= e($r['user_id'] ?? '-') ?></td><td class="p-1 max-w-md break-words"><?= e($r['message']) ?></td><td class="p-1 text-slate-500"><?= nice_time($r['created_at']) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <div class="mt-3 flex gap-1 justify-center">
      <?php for ($i=1; $i<=min($pages,15); $i++): ?>
        <a href="?page=<?= $i ?>&type=<?= urlencode($type) ?>" class="px-2 py-0.5 text-xs rounded <?= $i===$page?'bg-blue-100 text-blue-700':'hover:bg-slate-100' ?>"><?= $i ?></a>
      <?php endfor; ?>
    </div>
  </div>
  <div class="card p-5">
    <h2 class="text-lg font-bold">Recent webhooks</h2>
    <table class="w-full text-xs mt-3">
      <thead class="text-slate-500 text-left"><tr><th class="p-1">Dir</th><th class="p-1">Endpoint</th><th class="p-1">Code</th><th class="p-1">When</th></tr></thead>
      <tbody>
      <?php foreach ($webhooks as $w): ?>
        <tr class="border-t"><td class="p-1"><?= e($w['direction']) ?></td><td class="p-1 max-w-xs break-all"><?= e($w['endpoint']) ?></td><td class="p-1"><?= (int) $w['status_code'] ?></td><td class="p-1 text-slate-500"><?= nice_time($w['created_at']) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
