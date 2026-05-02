<div class="card p-5">
  <div class="flex flex-wrap items-center justify-between gap-3">
    <h2 class="text-lg font-bold">All Prices</h2>
    <input id="ps" placeholder="Search service..." class="px-3 py-2 border rounded-lg">
  </div>
  <div id="rows" class="mt-4 overflow-x-auto"></div>
  <div id="pager" class="mt-4 flex flex-wrap gap-1 justify-center"></div>
</div>
<script>
let page = 1, q = '';
function load(){
  fetch('<?= url('/member/api/inventory/services') ?>?q='+encodeURIComponent(q)+'&page='+page+'&limit=20').then(r=>r.json()).then(d=>{
    document.getElementById('rows').innerHTML = '<table class="w-full text-sm"><thead><tr class="text-left text-slate-500"><th class="p-2">Service</th><th class="p-2">Countries</th><th class="p-2">Total Stock</th><th class="p-2">Min Price</th><th class="p-2">Max Price</th></tr></thead><tbody>'
      + (d.rows.length? d.rows.map(r=>`<tr class="border-t"><td class="p-2 font-medium"><a class="text-blue-600 hover:underline" href="<?= url('/member/order') ?>?service=${encodeURIComponent(r.service_slug)}">${escapeHtml(r.service_name)}</a></td><td class="p-2">${r.countries}</td><td class="p-2">${r.total_stock}</td><td class="p-2 font-mono">$${parseFloat(r.min_price).toFixed(2)}</td><td class="p-2 font-mono">$${parseFloat(r.max_price).toFixed(2)}</td></tr>`).join('') : '<tr><td colspan=5 class="p-8 text-center text-slate-400">No results</td></tr>')
      + '</tbody></table>';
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
