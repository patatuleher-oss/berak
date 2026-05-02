<?php
$pop = db_one('SELECT * FROM popup WHERE id=1');
if (!$pop || !$pop['enabled'] || empty($pop['image_url'])) return;
?>
<div id="otpv-popup" data-days="<?= (int) $pop['dismiss_days'] ?>" class="fixed inset-0 z-50 hidden bg-black/50 flex items-center justify-center p-4">
  <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl relative">
    <?php if ($pop['close_button']): ?>
      <button onclick="otpvClosePopup()" class="absolute top-2 right-3 text-slate-400 hover:text-slate-700 text-2xl">&times;</button>
    <?php endif; ?>
    <a href="<?= e($pop['link_url'] ?? '#') ?>"><img src="<?= e($pop['image_url']) ?>" class="w-full block" alt=""></a>
    <label class="flex items-center gap-2 p-3 text-xs text-slate-500 border-t">
      <input type="checkbox" id="otpv-popup-dismiss"> I don't want to see this for <?= (int) $pop['dismiss_days'] ?> days
    </label>
  </div>
</div>
<script>
(function(){
  var k = 'otpv_popup_dismissed';
  var until = parseInt(localStorage.getItem(k)||'0',10);
  if (Date.now() < until) return;
  var p = document.getElementById('otpv-popup');
  if (!p) return;
  setTimeout(function(){ p.classList.remove('hidden'); }, 1500);
  window.otpvClosePopup = function(){
    var d = document.getElementById('otpv-popup-dismiss');
    if (d && d.checked) {
      var days = parseInt(p.dataset.days||'7',10);
      localStorage.setItem(k, Date.now() + days*86400000);
    }
    p.classList.add('hidden');
  };
})();
</script>
