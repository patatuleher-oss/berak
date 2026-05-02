<article class="max-w-3xl mx-auto px-4 py-14">
  <a href="<?= url('/blog') ?>" class="text-sm text-slate-500">← Blog</a>
  <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight mt-2"><?= e($post['title']) ?></h1>
  <div class="text-xs text-slate-400 mt-2"><?= e(date('M j, Y', strtotime($post['published_at'] ?? $post['created_at']))) ?></div>
  <?php if (!empty($post['og_image'])): ?>
    <img src="<?= e($post['og_image']) ?>" alt="" class="rounded-xl mt-6 w-full">
  <?php endif; ?>
  <div class="prose mt-8 text-slate-700 max-w-none">
    <?= $post['content'] /* HTML allowed by admin */ ?>
  </div>
</article>
