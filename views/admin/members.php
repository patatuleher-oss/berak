<div class="card p-5">
  <div class="flex items-center justify-between gap-2">
    <h2 class="text-lg font-bold">Members</h2>
    <form><input name="q" value="<?= e($q) ?>" placeholder="search email/name" class="px-3 py-2 border rounded-lg"></form>
  </div>
  <table class="w-full text-sm mt-4">
    <thead class="text-slate-500 text-left"><tr><th class="p-2">#</th><th class="p-2">Email</th><th class="p-2">Name</th><th class="p-2">Balance</th><th class="p-2">Orders</th><th class="p-2">Joined</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $u): ?>
      <tr class="border-t"><td class="p-2">#<?= $u['id'] ?></td><td class="p-2"><?= e($u['email']) ?> <?= $u['is_admin']?'<span class=text-xs class=text-emerald-600>(admin)</span>':'' ?></td><td class="p-2"><?= e($u['name']) ?></td><td class="p-2 font-mono">$<?= number_format($u['balance'],2) ?></td><td class="p-2"><?= (int) $u['total_orders'] ?></td><td class="p-2 text-slate-500"><?= e(date('Y-m-d', strtotime($u['created_at']))) ?></td><td class="p-2"><a class="text-blue-600" href="<?= url('/admin/members/' . $u['id']) ?>">View</a></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <div class="mt-4 flex gap-1 justify-center">
    <?php for ($i=1; $i<=$pages; $i++): ?>
      <a href="?page=<?= $i ?>&q=<?= urlencode($q) ?>" class="px-3 py-1 text-sm rounded <?= $i===$page?'bg-blue-100 text-blue-700':'hover:bg-slate-100' ?>"><?= $i ?></a>
    <?php endfor; ?>
  </div>
</div>
