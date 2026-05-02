<div class="card p-5">
  <h2 class="text-lg font-bold">Footer (4 columns)</h2>
  <?php if ($flash_info): ?><div class="bg-emerald-50 text-emerald-700 text-sm p-3 rounded mt-2"><?= e($flash_info) ?></div><?php endif; ?>
  <form method="post" class="mt-4 grid md:grid-cols-2 gap-4">
    <?= csrf_field() ?>
    <?php for ($i=1; $i<=4; $i++): ?>
      <div class="card p-3">
        <div class="text-xs uppercase text-slate-400">Column <?= $i ?></div>
        <input name="footer_col<?= $i ?>_title" value="<?= e(setting("footer_col{$i}_title")) ?>" placeholder="Title" class="w-full mt-2 px-3 py-2 border rounded-lg">
        <?php if ($i === 1): ?>
          <textarea name="footer_col1_text" rows="4" placeholder="Description" class="w-full mt-2 px-3 py-2 border rounded-lg"><?= e(setting('footer_col1_text')) ?></textarea>
        <?php else: ?>
          <textarea name="footer_col<?= $i ?>_links" rows="4" placeholder='[["Label","/url"],["Other","/foo"]]' class="w-full mt-2 px-3 py-2 border rounded-lg font-mono text-xs"><?= e(setting("footer_col{$i}_links")) ?></textarea>
        <?php endif; ?>
      </div>
    <?php endfor; ?>
    <div class="md:col-span-2"><button class="btn btn-primary">Save</button></div>
  </form>
</div>
