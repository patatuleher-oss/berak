<div class="card p-5">
  <div class="flex items-center justify-between gap-2">
    <h2 class="text-lg font-bold">Blog posts</h2>
    <div class="flex gap-2">
      <a href="<?= url('/admin/blog/new') ?>" class="btn btn-primary">New post</a>
      <a href="<?= url('/admin/blog/export') ?>" class="btn btn-outline">Export links</a>
      <a href="<?= url('/sitemap.xml') ?>" target="_blank" class="btn btn-outline">Sitemap</a>
    </div>
  </div>
  <table class="w-full text-sm mt-3">
    <thead class="text-slate-500 text-left"><tr><th class="p-2">#</th><th class="p-2">Title</th><th class="p-2">Slug</th><th class="p-2">Status</th><th class="p-2">Updated</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($posts as $p): ?>
      <tr class="border-t"><td class="p-2">#<?= $p['id'] ?></td><td class="p-2"><?= e($p['title']) ?></td><td class="p-2 font-mono"><?= e($p['slug']) ?></td><td class="p-2"><?= e($p['status']) ?></td><td class="p-2 text-slate-500"><?= nice_time($p['updated_at']) ?></td>
        <td class="p-2 space-x-2 whitespace-nowrap">
          <?php if ($p['status']==='published'): ?><a href="<?= url('/blog/' . $p['slug'] . '.html') ?>" target=_blank class="text-emerald-600 text-xs">View</a><?php endif; ?>
          <a href="<?= url('/admin/blog/' . $p['id']) ?>" class="text-blue-600 text-xs">Edit</a>
          <form method="post" class="inline" onsubmit="return confirm('Delete?')">
            <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $p['id'] ?>">
            <button class="text-rose-500 text-xs">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
