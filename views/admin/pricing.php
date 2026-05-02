<div class="card p-5">
  <h2 class="text-lg font-bold">Pricing markup</h2>
  <?php if ($flash_info): ?><div class="bg-emerald-50 text-emerald-700 text-sm p-3 rounded mt-2"><?= e($flash_info) ?></div><?php endif; ?>
  <p class="text-sm text-slate-500 mt-1">Static markup applied on top of provider cost when computing public price.</p>
  <form method="post" class="mt-4 flex gap-2 items-center">
    <?= csrf_field() ?>
    <input name="markup_percent" type="number" step="0.1" value="<?= e(setting('markup_percent', 20)) ?>" class="px-3 py-2 border rounded-lg w-32">
    <span>%</span>
    <button class="btn btn-primary">Save</button>
  </form>
</div>
