<div class="grid md:grid-cols-2 gap-5">
  <div class="card p-5">
    <h2 class="text-lg font-bold">Open new ticket</h2>
    <form method="post" class="space-y-3 mt-3">
      <?= csrf_field() ?>
      <input name="subject" required maxlength="180" placeholder="Subject" class="w-full px-3 py-2 border rounded-lg">
      <textarea name="body" required rows="6" placeholder="Describe your issue..." class="w-full px-3 py-2 border rounded-lg"></textarea>
      <button class="btn btn-primary">Submit</button>
    </form>
  </div>
  <div class="card p-5">
    <h2 class="text-lg font-bold">Your tickets</h2>
    <ul class="mt-3 space-y-1 text-sm">
      <?php foreach ($tickets as $t): ?>
        <li><a class="block p-2 rounded hover:bg-slate-50" href="<?= url('/member/tickets/' . $t['id']) ?>">
          <span class="text-xs px-2 py-0.5 rounded mr-2 <?= ['open'=>'bg-amber-50 text-amber-600','answered'=>'bg-emerald-50 text-emerald-600','closed'=>'bg-slate-100 text-slate-500'][$t['status']] ?? '' ?>"><?= e($t['status']) ?></span>
          <b>#<?= (int) $t['id'] ?></b> <?= e($t['subject']) ?>
          <span class="text-xs text-slate-400 float-right"><?= nice_time($t['updated_at']) ?></span>
        </a></li>
      <?php endforeach; if(!$tickets): ?><li class="text-slate-400 text-center py-6">No tickets yet</li><?php endif; ?>
    </ul>
  </div>
</div>
