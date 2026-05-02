<div class="card p-5">
  <div class="flex items-center justify-between flex-wrap gap-3">
    <div>
      <div class="text-xs text-slate-500">Order #<?= (int) $order['id'] ?> · <?= e($order['provider_code']) ?></div>
      <h2 class="text-lg font-bold"><?= e($order['service_name']) ?> · <?= e($order['country_name']) ?></h2>
    </div>
    <div class="text-right">
      <div class="text-xs text-slate-500">Phone Number</div>
      <div class="text-2xl font-mono font-semibold" id="phone-num"><?= e($order['phone_number'] ?? '...') ?></div>
      <button onclick="copy('<?= e($order['phone_number']) ?>', this)" class="text-xs text-blue-600">Copy</button>
    </div>
  </div>

  <div class="mt-4 flex items-center gap-4 flex-wrap">
    <div class="text-sm">Status: <span id="status-badge" class="text-xs px-2 py-1 rounded bg-amber-50 text-amber-600"><?= e($order['status']) ?></span></div>
    <div class="text-sm">Cost: <b><?= fmt_money($order['price_usd']) ?></b> <span class="text-xs text-slate-400">(charged only when SMS received)</span></div>
    <div class="text-sm">Expires in: <span id="countdown" class="font-mono text-rose-500"></span></div>
  </div>

  <div id="sms-area" class="mt-5 border rounded-xl p-5 bg-slate-50 min-h-[120px]">
    <?php if (!empty($order['sms_code'])): ?>
      <div class="text-xs text-slate-500">Latest SMS · OTP code</div>
      <div class="text-3xl font-mono font-bold text-emerald-600"><?= e($order['sms_code']) ?></div>
      <div class="mt-2 text-sm text-slate-600 break-all"><?= e($order['sms_text']) ?></div>
      <button onclick="copy('<?= e($order['sms_code']) ?>', this)" class="btn btn-outline mt-3">Copy OTP</button>
    <?php else: ?>
      <div class="flex items-center gap-3 text-slate-500">
        <span class="w-3 h-3 rounded-full bg-amber-500 animate-pulse"></span>
        <span>Waiting for SMS...</span>
      </div>
    <?php endif; ?>
  </div>

  <div class="mt-5 flex gap-2">
    <button id="cancel-btn" onclick="cancelOrder()" class="btn btn-outline text-rose-500" disabled>Cancel order</button>
    <a href="<?= url('/member/order') ?>" class="btn btn-outline">Back</a>
  </div>
</div>

<audio id="ding" preload="auto">
  <source src="data:audio/wav;base64,UklGRiQAAABXQVZFZm10IBAAAAABAAEAESsAACJWAAACABAAZGF0YQAAAAA=" type="audio/wav">
</audio>

<script>
const csrf = "<?= e(csrf_token()) ?>";
const orderId = <?= (int) $order['id'] ?>;
const expiresAt = new Date("<?= e(date('c', strtotime($order['expires_at']))) ?>").getTime();
const cancelAfter = new Date("<?= e(date('c', strtotime($order['cancellable_after']))) ?>").getTime();

function copy(t, btn){ navigator.clipboard.writeText(t); if(btn){ const o=btn.textContent; btn.textContent='Copied!'; setTimeout(()=>btn.textContent=o,1200); } }

function tick(){
  const now = Date.now();
  const left = Math.max(0, Math.floor((expiresAt - now) / 1000));
  const m = Math.floor(left/60), s = left%60;
  document.getElementById('countdown').textContent = String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0');
  const cb = document.getElementById('cancel-btn');
  if (cb) cb.disabled = (now < cancelAfter);
}
setInterval(tick, 1000); tick();

let stopPolling = false;
function poll(){
  if (stopPolling) return;
  fetch('<?= url('/member/api/order/status') ?>?id=' + orderId).then(r => r.json()).then(d => {
    if (!d.ok) return;
    const o = d.order;
    document.getElementById('status-badge').textContent = o.status;
    if (o.status === 'received' && o.sms_code) {
      stopPolling = true;
      document.getElementById('sms-area').innerHTML =
        '<div class="text-xs text-slate-500">Latest SMS · OTP code</div>' +
        '<div class="text-3xl font-mono font-bold text-emerald-600">'+escapeHtml(o.sms_code)+'</div>' +
        '<div class="mt-2 text-sm text-slate-600 break-all">'+escapeHtml(o.sms_text||'')+'</div>' +
        '<button onclick="copy(\''+(o.sms_code)+'\', this)" class="btn btn-outline mt-3">Copy OTP</button>';
      document.getElementById('ding').play().catch(()=>{});
      try { new Notification('OTP received: ' + o.sms_code); } catch(e){}
    } else if (['expired','cancelled','failed'].includes(o.status)) {
      stopPolling = true;
    }
  });
}
function escapeHtml(s){return String(s||'').replace(/[&<>"']/g, c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
setInterval(poll, 4000);

function cancelOrder(){
  if (!confirm('Cancel this order?')) return;
  fetch('<?= url('/member/api/order/cancel') ?>', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded','X-CSRF-Token':csrf}, body:'_csrf='+encodeURIComponent(csrf)+'&id='+orderId })
    .then(r => r.json()).then(d => { if (d.ok) location.reload(); else alert(d.error); });
}

if ('Notification' in window) Notification.requestPermission();
</script>
