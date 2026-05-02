<div class="card p-5">
  <h2 class="text-lg font-bold">IDR → USD divisor</h2>
  <?php if ($flash_info): ?><div class="bg-emerald-50 text-emerald-700 text-sm p-3 rounded mt-2"><?= e($flash_info) ?></div><?php endif; ?>
  <p class="text-sm text-slate-500 mt-1">Provider costs in IDR are divided by this number to compute USD cost.</p>
  <form method="post" class="mt-4 flex gap-2 items-center">
    <?= csrf_field() ?>
    <input name="rate" type="number" step="1" value="<?= e(setting('idr_to_usd_divisor', 17000)) ?>" class="px-3 py-2 border rounded-lg w-32">
    <button class="btn btn-primary">Save</button>
  </form>
</div>
