<div class="card p-5">
  <h2 class="text-lg font-bold">Support Tickets</h2>
  <table class="w-full text-sm mt-3">
    <thead class="text-slate-500 text-left"><tr><th class="p-2">#</th><th class="p-2">User</th><th class="p-2">Subject</th><th class="p-2">Status</th><th class="p-2">Updated</th></tr></thead>
    <tbody>
    <?php foreach ($tickets as $t): ?>
      <tr class="border-t"><td class="p-2"><a class="text-blue-600" href="<?= url('/admin/tickets/' . $t['id']) ?>">#<?= $t['id'] ?></a></td><td class="p-2"><?= e($t['email']) ?></td><td class="p-2"><?= e($t['subject']) ?></td><td class="p-2"><?= e($t['status']) ?></td><td class="p-2 text-slate-500"><?= nice_time($t['updated_at']) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
