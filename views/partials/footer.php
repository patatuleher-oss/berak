<footer class="bg-slate-50 border-t border-slate-100 mt-20">
  <div class="max-w-6xl mx-auto px-4 py-12 grid md:grid-cols-4 gap-8 text-sm">
    <?php foreach ([1,2,3,4] as $i):
      $title = setting("footer_col{$i}_title");
      if ($i === 1) {
        $text = setting("footer_col1_text", 'The most reliable platform for SMS verification bypass and disposable virtual numbers worldwide.');
        echo '<div><div class="font-bold mb-3">' . e($title ?: 'OTPVerify') . '</div><p class="text-slate-500">' . e($text) . '</p></div>';
        continue;
      }
      $links = json_decode((string) setting("footer_col{$i}_links"), true) ?: [];
    ?>
    <div>
      <div class="font-bold mb-3"><?= e($title ?: 'Links') ?></div>
      <ul class="space-y-2 text-slate-500">
        <?php foreach ($links as $l): ?>
          <li><a href="<?= e($l[1] ?? '#') ?>" class="hover:text-slate-900"><?= e($l[0] ?? '') ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="border-t border-slate-100 py-6 text-center text-xs text-slate-400">© <?= date('Y') ?> <?= e(setting('site_name', 'OTPVerify')) ?>. All rights reserved.</div>
</footer>
