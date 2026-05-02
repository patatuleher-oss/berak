<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
  <?php
  $cards = [
      ['Users', $kpi['users']],
      ['Active 30d', $kpi['active_users']],
      ['Total Orders', $kpi['orders_total']],
      ['SMS received', $kpi['orders_received']],
      ['Deposits', '$' . number_format($kpi['deposits_sum'], 2)],
      ['Revenue', '$' . number_format($kpi['revenue'], 2)],
      ['Provider cost', '$' . number_format($kpi['cost'], 2)],
      ['Profit (revenue - cost)', '$' . number_format($kpi['revenue'] - $kpi['cost'], 2)],
  ];
  foreach ($cards as $c): ?>
    <div class="card p-4">
      <div class="text-xs text-slate-500"><?= e($c[0]) ?></div>
      <div class="text-2xl font-bold mt-1"><?= e((string) $c[1]) ?></div>
    </div>
  <?php endforeach; ?>
</div>

<div class="grid md:grid-cols-2 gap-4 mt-5">
  <div class="card p-5">
    <h3 class="font-bold mb-3">Orders last 7 days</h3>
    <canvas id="chart7" height="120"></canvas>
  </div>
  <div class="card p-5">
    <h3 class="font-bold mb-3">By provider (7d)</h3>
    <table class="w-full text-sm">
      <thead class="text-slate-500 text-left"><tr><th class="p-2">Provider</th><th class="p-2">Orders</th><th class="p-2">Received</th><th class="p-2">Success %</th></tr></thead>
      <tbody>
      <?php foreach ($byProvider as $r): $rate = $r['c']>0 ? round($r['ok']*100/$r['c']) : 0; ?>
        <tr class="border-t"><td class="p-2"><?= e($r['provider_code']) ?></td><td class="p-2"><?= (int) $r['c'] ?></td><td class="p-2"><?= (int) $r['ok'] ?></td><td class="p-2"><?= $rate ?>%</td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card p-5 mt-5">
  <h3 class="font-bold mb-3">Last 10 orders</h3>
  <table class="w-full text-sm">
    <thead class="text-slate-500 text-left"><tr><th class="p-2">#</th><th class="p-2">User</th><th class="p-2">Service</th><th class="p-2">Country</th><th class="p-2">Status</th><th class="p-2">$</th><th class="p-2">When</th></tr></thead>
    <tbody>
    <?php foreach ($recentOrders as $o): ?>
      <tr class="border-t"><td class="p-2">#<?= $o['id'] ?></td><td class="p-2"><?= e($o['email']) ?></td><td class="p-2"><?= e($o['service_name']) ?></td><td class="p-2"><?= e($o['country_name']) ?></td><td class="p-2"><?= e($o['status']) ?></td><td class="p-2 font-mono">$<?= number_format($o['price_usd'], 2) ?></td><td class="p-2 text-slate-500"><?= nice_time($o['created_at']) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
const days = <?= json_encode(array_map(fn($r)=>$r['d'], $last7)) ?>;
const counts = <?= json_encode(array_map(fn($r)=>(int)$r['c'], $last7)) ?>;
new Chart(document.getElementById('chart7'), {
  type: 'line',
  data: { labels: days, datasets: [{ label:'Orders', data: counts, borderColor:'#3358ff', backgroundColor:'rgba(51,88,255,.1)', tension:.3, fill:true }] },
  options: { plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}} }
});
</script>
