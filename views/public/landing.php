<script type="application/ld+json"><?= json_encode($jsonld_extra, JSON_UNESCAPED_SLASHES) ?></script>

<!-- HERO -->
<section class="gradient-hero">
<div class="max-w-6xl mx-auto px-4 py-16 grid md:grid-cols-2 gap-10 items-center">
  <div>
    <h1 class="text-4xl md:text-5xl font-extrabold leading-tight tracking-tight">
      Instant Virtual Numbers for <span class="text-emerald-500">OTP Verification</span>
    </h1>
    <p class="mt-5 text-slate-600 text-lg">
      Bypass SMS verification instantly with our reliable, disposable virtual numbers. Fast, secure access without sharing your real phone number.
    </p>
    <div class="mt-6 flex gap-3">
      <a href="<?= url('/register') ?>" class="btn btn-primary">Get Started Now &rarr;</a>
      <a href="<?= url('/pricing') ?>" class="btn btn-outline">View Pricing</a>
    </div>
    <div class="mt-6 flex flex-wrap gap-x-6 gap-y-2 text-sm text-slate-500">
      <span>✓ Instant Payment</span>
      <span>✓ Instant Delivery</span>
      <span>✓ Crypto Accepted</span>
    </div>
  </div>

  <!-- Mockup dashboard, animated -->
  <div class="card shadow-soft p-4 md:p-5 mx-auto max-w-md w-full">
    <div class="flex items-center justify-between mb-3">
      <div class="text-sm font-semibold">Select Service</div>
      <div class="flex gap-2 text-xs">
        <span class="px-2 py-1 rounded bg-blue-50 text-blue-600">Telegram</span>
        <span class="px-2 py-1 rounded bg-emerald-50 text-emerald-600">WhatsApp</span>
        <span class="px-2 py-1 rounded bg-red-50 text-red-600">Google</span>
      </div>
    </div>
    <div class="border rounded-xl p-4 bg-slate-50">
      <div class="text-xs text-slate-500">Your Number</div>
      <div class="text-xl font-mono font-semibold mt-1" id="hero-phone">+1 (555) 019-2834</div>
    </div>
    <div class="mt-3 border rounded-xl p-4 bg-emerald-50/50 flex items-center gap-3">
      <div class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse"></div>
      <div>
        <div class="text-xs text-slate-500">Awaiting SMS...</div>
        <div id="hero-sms" class="font-medium"></div>
      </div>
    </div>
  </div>
</div>
</section>

<!-- DYNAMIC PRICING TABLE -->
<section id="services" class="max-w-6xl mx-auto px-4 py-16">
  <div class="text-center max-w-2xl mx-auto">
    <h2 class="text-3xl font-extrabold tracking-tight">Real-Time Inventory & Pricing</h2>
    <p class="text-slate-500 mt-2">Search for any service and country to see live availability and exact cost.</p>
  </div>
  <div class="mt-6 max-w-2xl mx-auto card shadow-soft p-2">
    <input id="hp-search" placeholder="Try: WhatsApp, Telegram..." class="w-full px-4 py-3 rounded-lg outline-none">
  </div>
  <div class="mt-6 max-w-3xl mx-auto card shadow-soft overflow-hidden">
    <table class="w-full text-sm">
      <thead class="bg-slate-50 text-slate-500 text-left">
        <tr><th class="p-3">Service</th><th class="p-3">Country</th><th class="p-3">Availability</th><th class="p-3">Price</th></tr>
      </thead>
      <tbody id="hp-rows">
        <tr><td colspan="4" class="p-6 text-center text-slate-400">Loading...</td></tr>
      </tbody>
    </table>
  </div>
  <div class="text-center mt-6"><a href="<?= url('/pricing') ?>" class="btn btn-outline">View All Pricing &rarr;</a></div>
</section>

<!-- WHY -->
<section class="bg-slate-50 py-16">
<div class="max-w-6xl mx-auto px-4">
  <div class="text-center max-w-2xl mx-auto">
    <h2 class="text-3xl font-extrabold tracking-tight">Why Choose Us</h2>
    <p class="text-slate-500 mt-2">The most reliable platform for SMS verification bypass and disposable virtual numbers globally.</p>
  </div>
  <div class="grid md:grid-cols-4 gap-5 mt-8">
    <?php foreach ($why as $w): ?>
      <div class="card p-5">
        <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">★</div>
        <div class="font-semibold"><?= e($w[0] ?? '') ?></div>
        <p class="text-sm text-slate-500 mt-1"><?= e($w[1] ?? '') ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</div>
</section>

<!-- SOCIAL PROOF -->
<section class="max-w-6xl mx-auto px-4 py-16">
  <div class="text-center max-w-2xl mx-auto">
    <h2 class="text-3xl font-extrabold tracking-tight">Hear from our happy customers</h2>
    <p class="text-slate-500 mt-2">Join thousands of users who rely on our platform for quick and secure verifications every day.</p>
  </div>
  <div class="grid md:grid-cols-3 gap-5 mt-8">
    <?php foreach ($tst as $t): ?>
      <div class="card p-5">
        <div class="text-amber-500 text-sm">★★★★★</div>
        <p class="text-slate-600 mt-2 italic">"<?= e($t[1] ?? '') ?>"</p>
        <div class="mt-4 text-sm font-semibold"><?= e($t[0] ?? '') ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- FAQ -->
<section id="faq" class="bg-slate-50 py-16">
<div class="max-w-3xl mx-auto px-4">
  <h2 class="text-3xl font-extrabold text-center tracking-tight">Frequently Asked Questions</h2>
  <p class="text-center text-slate-500 mt-2">Everything you need to know about our virtual numbers and OTP verification process.</p>
  <div class="mt-8 space-y-3">
    <?php foreach ($faq as $i => $q): ?>
      <details class="card p-4 group">
        <summary class="flex justify-between items-center cursor-pointer font-semibold">
          <span><?= e($q[0] ?? '') ?></span>
          <span class="text-slate-400 group-open:rotate-180 transition">▾</span>
        </summary>
        <p class="mt-3 text-slate-600 text-sm"><?= e($q[1] ?? '') ?></p>
      </details>
    <?php endforeach; ?>
  </div>
</div>
</section>

<!-- CTA -->
<section class="py-16">
<div class="max-w-3xl mx-auto px-4 text-center">
  <h2 class="text-3xl font-extrabold tracking-tight">Ready to secure your accounts?</h2>
  <p class="text-slate-500 mt-2">Join thousands of users getting instant access to global numbers. Pay only for successful verifications.</p>
  <a href="<?= url('/register') ?>" class="btn btn-primary mt-6 text-lg">Sign Up Now</a>
  <div class="text-xs text-slate-400 mt-3">No credit card required to register</div>
</div>
</section>

<script>
(function(){
  var phones = ['+1 (555) 019-2834','+44 7700 900077','+62 812-3456-7890','+91 98765-43210'];
  var msgs = ['Telegram code: <span class="text-emerald-600 font-mono">42986</span>','WhatsApp code: <span class="text-emerald-600 font-mono">837214</span>','Google code: <span class="text-emerald-600 font-mono">G-918265</span>'];
  var i=0;
  setInterval(function(){
    document.getElementById('hero-phone').textContent = phones[i % phones.length];
    document.getElementById('hero-sms').innerHTML = msgs[i % msgs.length];
    i++;
  }, 2400);
})();

function loadHpRows(q) {
  fetch('<?= url('/api/public/inventory') ?>?q=' + encodeURIComponent(q || '') + '&limit=3')
    .then(r => r.json()).then(d => {
      var tb = document.getElementById('hp-rows');
      if (!d.rows || !d.rows.length) { tb.innerHTML = '<tr><td colspan=4 class="p-6 text-center text-slate-400">No results.</td></tr>'; return; }
      tb.innerHTML = d.rows.map(r =>
        '<tr class="border-t"><td class="p-3 font-medium">'+escapeHtml(r.service_name)+'</td>'
        + '<td class="p-3">'+r.countries+' countries</td>'
        + '<td class="p-3"><span class="px-2 py-1 rounded text-xs '+(r.total_stock>1000?'bg-emerald-50 text-emerald-600':'bg-amber-50 text-amber-600')+'">'+(r.total_stock>1000?'High':'Medium')+'</span></td>'
        + '<td class="p-3 font-mono">$'+(parseFloat(r.min_price).toFixed(2))+'</td></tr>'
      ).join('');
    }).catch(()=>{
      document.getElementById('hp-rows').innerHTML = '<tr><td colspan=4 class="p-6 text-center text-slate-400">Search for a service to see live pricing.</td></tr>';
    });
}
function escapeHtml(s){return String(s||'').replace(/[&<>"']/g, c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
loadHpRows('');
var t; document.getElementById('hp-search').addEventListener('input', function(e){clearTimeout(t); t=setTimeout(()=>loadHpRows(e.target.value),250);});
</script>
