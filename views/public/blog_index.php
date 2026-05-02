<section class="max-w-3xl mx-auto px-4 py-14">
  <h1 class="text-3xl font-extrabold tracking-tight">Blog</h1>
  <p class="text-slate-500 mt-2">News, tutorials and tips.</p>
  <div class="mt-8 space-y-5">
    <?php foreach ($posts as $p): ?>
      <article class="card shadow-soft p-5">
        <a href="<?= url('/blog/' . $p['slug'] . '.html') ?>" class="block">
          <h2 class="text-xl font-bold hover:text-emerald-600"><?= e($p['title']) ?></h2>
          <div class="text-xs text-slate-400 mt-1"><?= e(date('M j, Y', strtotime($p['published_at'] ?? $p['created_at']))) ?></div>
          <p class="text-slate-600 mt-2 text-sm"><?= e($p['excerpt']) ?></p>
        </a>
      </article>
    <?php endforeach; if (!$posts): ?><div class="text-slate-400 text-center py-8">No posts yet.</div><?php endif; ?>
  </div>
</section>
