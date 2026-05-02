<section class="max-w-5xl mx-auto px-4 py-12">
  <h1 class="text-3xl font-extrabold tracking-tight">Pricing & Inventory</h1>
  <p class="text-slate-500 mt-2">Live prices across all supported services.</p>
  <div class="mt-5 card shadow-soft p-2">
    <input id="ps" placeholder="Search service..." class="w-full px-4 py-3 outline-none">
  </div>
  <div id="rows" class="mt-5 card shadow-soft overflow-hidden">
    <table class="w-full text-sm">
      <thead class="bg-slate-50 text-left text-slate-500"><tr><th class="p-3">Service</th><th class="p-3">Countries</th><th class="p-3">Stock</th><th class="p-3">Min</th><th class="p-3">Max</th></tr></thead>
      <tbody id="tb"><tr><td colspan="5" class="p-6 text-center text-slate-400">Loading...</td></tr></tbody>
    </table>
  </div>
  <div id="pager" class="mt-5 flex flex-wrap gap-1 justify-center"></div>
</section>
<script>
let page=1, q='';
function load(){
  fetch('<?= url('/api/public/inventory') ?>?q='+encodeURIComponent(q)+'&page='+page+'&limit=20').then(r=>r.json()).then(d=>{
    document.getElementById('tb').innerHTML = d.rows.length? d.rows.map(r=>`<tr class="border-t"><td class="p-3 font-medium">${escapeHtml(r.service_name)}</td><td class="p-3">${r.countries}</td><td class="p-3">${r.total_stock}</td><td class="p-3 font-mono">$${parseFloat(r.min_price).toFixed(2)}</td><td class="p-3 font-mono">$${parseFloat(r.max_price).toFixed(2)}</td></tr>`).join('') : '<tr><td colspan=5 class="p-8 text-center text-slate-400">No results</td></tr>';
    const p = document.getElementById('pager');
    if (d.total <= d.per_page) { p.innerHTML=''; return; }
    let h='';
    for (let i=1;i<=d.pages;i++) {
      if (d.pages>7 && i!==1 && i!==d.pages && Math.abs(i-page)>2) {
        if (i===2 || i===d.pages-1) h += '<span class="px-2 text-slate-400">…</span>';
        continue;
      }
      h+=`<button class="px-3 py-1 text-sm rounded ${i===page?'bg-blue-100 text-blue-700':'hover:bg-slate-100'}" onclick="page=${i};load();">${i}</button>`;
    }
    p.innerHTML=h;
  });
}
function escapeHtml(s){return String(s||'').replace(/[&<>"']/g, c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
let t; document.getElementById('ps').addEventListener('input', e=>{clearTimeout(t); t=setTimeout(()=>{q=e.target.value; page=1; load();}, 200);});
load();
</script>
