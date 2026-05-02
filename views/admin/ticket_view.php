<div class="card p-5">
  <a href="<?= url('/admin/tickets') ?>" class="text-sm text-slate-500">← Tickets</a>
  <h2 class="text-lg font-bold mt-2">#<?= $t['id'] ?> <?= e($t['subject']) ?> <span class="text-xs text-slate-500">by <?= e($t['email']) ?></span></h2>
  <div class="mt-4 space-y-3">
    <?php foreach ($msgs as $m): ?>
      <div class="rounded-lg p-3 <?= $m['sender']==='admin'?'bg-blue-50':'bg-slate-50' ?>">
        <div class="text-xs text-slate-500 mb-1"><b><?= e($m['sender']) ?></b> · <?= e($m['created_at']) ?></div>
        <div class="text-sm whitespace-pre-wrap"><?= e($m['body']) ?></div>
      </div>
    <?php endforeach; ?>
  </div>
  <form method="post" class="mt-5 space-y-3">
    <?= csrf_field() ?>
    <textarea name="body" rows="4" placeholder="Reply..." class="w-full px-3 py-2 border rounded-lg"></textarea>
    <div class="flex gap-2">
      <button class="btn btn-primary">Reply</button>
      <button name="close" value="1" class="btn btn-outline">Reply & Close</button>
    </div>
  </form>
</div>
