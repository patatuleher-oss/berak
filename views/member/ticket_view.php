<div class="card p-5">
  <a href="<?= url('/member/tickets') ?>" class="text-sm text-slate-500">← Tickets</a>
  <h2 class="text-lg font-bold mt-2">#<?= (int) $ticket['id'] ?> <?= e($ticket['subject']) ?></h2>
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
    <textarea name="body" required rows="4" placeholder="Reply..." class="w-full px-3 py-2 border rounded-lg"></textarea>
    <button class="btn btn-primary">Send reply</button>
  </form>
</div>
