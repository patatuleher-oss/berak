<div class="card p-5">
  <h2 class="text-lg font-bold">SEO Settings</h2>
  <?php if ($flash_info): ?><div class="bg-emerald-50 text-emerald-700 text-sm p-3 rounded mt-2"><?= e($flash_info) ?></div><?php endif; ?>
  <form method="post" class="mt-4 grid md:grid-cols-2 gap-4">
    <?= csrf_field() ?>
    <?php
    $keys = [
      ['site_name','Site Name','text'],
      ['site_tagline','Tagline','text'],
      ['site_twitter','Twitter handle','text'],
      ['site_og_image','Default OG image URL','text'],
      ['site_description','Meta description','textarea'],
      ['site_keywords','Meta keywords (comma)','textarea'],
      ['google_indexing_email','Google Indexing API service account email','text'],
      ['google_indexing_key','Google Indexing API service account JSON key','textarea'],
    ];
    foreach ($keys as [$k,$lbl,$type]): ?>
      <label class="block <?= $type==='textarea'?'md:col-span-2':'' ?>">
        <span class="text-sm font-medium"><?= e($lbl) ?></span>
        <?php if ($type==='textarea'): ?>
          <textarea name="<?= $k ?>" rows="3" class="w-full mt-1 px-3 py-2 border rounded-lg"><?= e(setting($k)) ?></textarea>
        <?php else: ?>
          <input name="<?= $k ?>" value="<?= e(setting($k)) ?>" class="w-full mt-1 px-3 py-2 border rounded-lg">
        <?php endif; ?>
      </label>
    <?php endforeach; ?>
    <div class="md:col-span-2"><button class="btn btn-primary">Save</button></div>
  </form>
</div>
