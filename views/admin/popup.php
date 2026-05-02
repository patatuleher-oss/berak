<div class="card p-5">
  <h2 class="text-lg font-bold">Site popup</h2>
  <?php if ($flash_info): ?><div class="bg-emerald-50 text-emerald-700 text-sm p-3 rounded mt-2"><?= e($flash_info) ?></div><?php endif; ?>
  <form method="post" class="mt-4 space-y-3">
    <?= csrf_field() ?>
    <label class="flex items-center gap-2"><input type="checkbox" name="enabled" <?= $popup['enabled']?'checked':'' ?>> Enabled</label>
    <label class="block"><span class="text-sm font-medium">Image URL</span><input name="image_url" value="<?= e($popup['image_url']) ?>" class="w-full mt-1 px-3 py-2 border rounded-lg"></label>
    <label class="block"><span class="text-sm font-medium">Click link URL</span><input name="link_url" value="<?= e($popup['link_url']) ?>" class="w-full mt-1 px-3 py-2 border rounded-lg"></label>
    <label class="flex items-center gap-2"><input type="checkbox" name="close_button" <?= $popup['close_button']?'checked':'' ?>> Show close button</label>
    <label class="block"><span class="text-sm font-medium">"Don't show for" (days)</span><input type="number" name="dismiss_days" value="<?= (int)$popup['dismiss_days'] ?>" class="w-32 mt-1 px-3 py-2 border rounded-lg"></label>
    <button class="btn btn-primary">Save</button>
  </form>
</div>
