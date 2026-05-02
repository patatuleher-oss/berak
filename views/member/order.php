<div class="card p-5">
  <h2 class="text-lg font-bold">New Order</h2>
  <p class="text-sm text-slate-500 mt-1">Pick a service → choose country → choose provider. Maximum <?= MAX_ACTIVE_ORDERS ?> active orders at any time.</p>

  <div class="mt-4 flex items-center gap-3">
    <input id="search" placeholder="Search service (e.g. WhatsApp, Telegram)" class="flex-1 px-3 py-2 border rounded-lg">
    <span class="text-xs text-slate-400" id="hint"></span>
  </div>

  <div id="pinned" class="mt-4"></div>

  <div id="services-grid" class="mt-4 grid sm:grid-cols-2 lg:grid-cols-3 gap-3"></div>
  <div id="pager" class="mt-5 flex flex-wrap gap-1 justify-center"></div>
</div>

<!-- popup modal -->
<div id="modal" class="fixed inset-0 bg-black/50 hidden z-40 flex items-center justify-center p-4">
  <div class="bg-white rounded-2xl max-w-2xl w-full p-5 max-h-[85vh] overflow-y-auto">
    <div class="flex items-start justify-between">
      <div>
        <div class="text-xs text-slate-500" id="step">Step 1/2</div>
        <h3 id="modal-title" class="text-lg font-bold"></h3>
      </div>
      <button onclick="closeModal()" class="text-slate-400 text-2xl leading-none">&times;</button>
    </div>
    <div id="modal-body" class="mt-4"></div>
  </div>
</div>

<script>
const csrf = "<?= e(csrf_token()) ?>";
let page = 1, query = '';

function fetchJson(u, opt){ return fetch(u, opt).then(r => r.json()); }
function escapeHtml(s){return String(s||'').replace(/[&<>"']/g, c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}

function loadServices(){
  fetchJson('<?= url('/member/api/inventory/services') ?>?q=' + encodeURIComponent(query) + '&page=' + page + '&limit=20')
    .then(d => {
      const grid = document.getElementById('services-grid');
      if (!d.rows.length) { grid.innerHTML = '<div class="col-span-full text-center text-slate-400 py-10">No services found.</div>'; document.getElementById('pager').innerHTML=''; return; }
      grid.innerHTML = d.rows.map(r => `
        <div class="card p-4 hover:shadow-soft cursor-pointer" onclick="pickService('${escapeHtml(r.service_slug)}','${escapeHtml(r.service_name)}')">
          <div class="font-semibold">${escapeHtml(r.service_name)}</div>
          <div class="text-xs text-slate-500 mt-1">${r.countries} countries · ${r.total_stock} in stock</div>
          <div class="mt-2 text-emerald-600 font-mono text-sm">From $${parseFloat(r.min_price).toFixed(2)}</div>
        </div>`).join('');
      // Pagination only if total > per_page
      const pager = document.getElementById('pager');
      if (d.total <= d.per_page) { pager.innerHTML=''; document.getElementById('hint').textContent = d.total + ' results'; return; }
      document.getElementById('hint').textContent = '';
      let html = '';
      for (let i=1;i<=d.pages;i++) {
        if (d.pages > 7 && i !== 1 && i !== d.pages && Math.abs(i - page) > 2) {
          if (i === 2 || i === d.pages - 1) html += '<span class="px-2 text-slate-400">…</span>';
          continue;
        }
        html += `<button class="px-3 py-1 text-sm rounded ${i===page?'bg-blue-100 text-blue-700':'hover:bg-slate-100'}" onclick="page=${i};loadServices();">${i}</button>`;
      }
      pager.innerHTML = html;
    });
}

function pickService(slug, name){
  document.getElementById('modal-title').textContent = name;
  document.getElementById('step').textContent = 'Step 1/2 · Choose country';
  document.getElementById('modal-body').innerHTML = '<div class="text-slate-400 text-center py-6">Loading countries...</div>';
  document.getElementById('modal').classList.remove('hidden');
  fetchJson('<?= url('/member/api/inventory/countries') ?>?service=' + encodeURIComponent(slug)).then(d => {
    document.getElementById('modal-body').innerHTML = '<input id="cs" placeholder="Filter country..." class="w-full px-3 py-2 border rounded-lg"><div id="clist" class="mt-3 grid grid-cols-2 sm:grid-cols-3 gap-2"></div>';
    function render(filter){
      const f = (filter||'').toLowerCase();
      document.getElementById('clist').innerHTML = d.rows.filter(r => r.country_name.toLowerCase().includes(f)).map(r =>
        `<button onclick="pickCountry('${escapeHtml(slug)}','${escapeHtml(name)}','${escapeHtml(r.country_slug)}','${escapeHtml(r.country_name)}')" class="text-left p-3 border rounded-lg hover:bg-slate-50">
          <div class="font-medium text-sm">${escapeHtml(r.country_name)}</div>
          <div class="text-xs text-slate-500">From $${parseFloat(r.min_price).toFixed(2)} · stock ${r.total_stock}</div>
        </button>`
      ).join('') || '<div class="col-span-full text-center text-slate-400 text-sm">No countries</div>';
    }
    render('');
    document.getElementById('cs').addEventListener('input', e => render(e.target.value));
  });
}

function pickCountry(svcSlug, svcName, ctSlug, ctName){
  document.getElementById('step').textContent = 'Step 2/2 · Choose provider · ' + ctName;
  document.getElementById('modal-body').innerHTML = '<div class="text-slate-400 text-center py-6">Loading providers...</div>';
  fetchJson('<?= url('/member/api/inventory/providers') ?>?service=' + encodeURIComponent(svcSlug) + '&country=' + encodeURIComponent(ctSlug))
    .then(d => {
      if (!d.rows.length) { document.getElementById('modal-body').innerHTML='<div class="text-slate-400 text-center py-6">Out of stock.</div>'; return; }
      document.getElementById('modal-body').innerHTML = '<div class="text-xs text-slate-500 mb-3">Sorted by cheapest. Click any provider to order.</div><div class="space-y-2">' + d.rows.map(r => `
        <div class="border rounded-lg p-3 flex items-center justify-between">
          <div>
            <div class="font-semibold">${escapeHtml(r.provider_code).toUpperCase()}</div>
            <div class="text-xs text-slate-500">Stock: ${r.stock} · Operator: ${escapeHtml(r.operator)}</div>
          </div>
          <div class="flex items-center gap-2">
            <button onclick="togglePin('${escapeHtml(r.service_slug)}','${escapeHtml(r.country_slug)}','${escapeHtml(r.provider_code)}', this)" class="text-amber-400 hover:text-amber-500" title="Pin">★</button>
            <span class="font-mono text-emerald-600">$${parseFloat(r.price_usd).toFixed(2)}</span>
            <button onclick="confirmOrder(${r.id}, this)" class="btn btn-primary">Order Now</button>
          </div>
        </div>`).join('') + '</div>';
    });
}

function togglePin(svc, cnt, prov, btn){
  fetchJson('<?= url('/member/api/pin/toggle') ?>', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded','X-CSRF-Token':csrf}, body:`_csrf=${csrf}&service=${encodeURIComponent(svc)}&country=${encodeURIComponent(cnt)}&provider=${encodeURIComponent(prov)}` })
    .then(d => { if (d.ok) btn.classList.toggle('text-amber-500', d.pinned); loadPins(); });
}

function confirmOrder(masterId, btn){
  if (btn) btn.disabled = true;
  fetchJson('<?= url('/member/api/order/create') ?>', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded','X-CSRF-Token':csrf}, body:`_csrf=${csrf}&master_id=${masterId}` })
    .then(d => {
      if (d.ok && d.redirect) location.href = d.redirect;
      else { alert(d.error || 'Order failed'); if (btn) btn.disabled = false; }
    });
}

function closeModal(){ document.getElementById('modal').classList.add('hidden'); }

function loadPins(){
  fetchJson('<?= url('/member/api/pins') ?>').then(d => {
    if (!d.rows || !d.rows.length) { document.getElementById('pinned').innerHTML=''; return; }
    document.getElementById('pinned').innerHTML = '<div class="text-xs uppercase tracking-wider text-slate-400 mb-2">Pinned services</div><div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">'
      + d.rows.filter(r => r.master_id).map(r => `
        <div class="card p-4 border-amber-200">
          <div class="font-semibold">${escapeHtml(r.service_name)} · ${escapeHtml(r.country_name)}</div>
          <div class="text-xs text-slate-500 mt-1">${escapeHtml(r.provider_code).toUpperCase()} · stock ${r.stock}</div>
          <div class="mt-2 flex justify-between items-center">
            <span class="font-mono text-emerald-600">$${parseFloat(r.price_usd).toFixed(2)}</span>
            <button onclick="confirmOrder(${r.master_id})" class="btn btn-primary">Order</button>
          </div>
        </div>`).join('') + '</div>';
  });
}

let t;
document.getElementById('search').addEventListener('input', e => { clearTimeout(t); t=setTimeout(()=>{ query=e.target.value; page=1; loadServices(); }, 200); });
loadServices(); loadPins();
</script>
