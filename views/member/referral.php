<div class="card p-5">
  <h2 class="text-lg font-bold">Affiliate / Referral</h2>
  <p class="text-sm text-slate-500 mt-1">Earn a commission for every user you refer.</p>
  <div class="mt-4 grid md:grid-cols-3 gap-3">
    <div class="card p-4 bg-slate-50"><div class="text-xs text-slate-500">Your code</div><div class="text-lg font-mono mt-1"><?= e($user['referral_code']) ?></div></div>
    <div class="card p-4 bg-slate-50"><div class="text-xs text-slate-500">Your link</div>
      <div class="text-sm break-all mt-1"><?= e(url('/register?ref=' . $user['referral_code'])) ?></div>
      <button onclick="navigator.clipboard.writeText('<?= e(url('/register?ref=' . $user['referral_code'])) ?>')" class="btn btn-outline mt-2">Copy</button>
    </div>
    <div class="card p-4 bg-slate-50"><div class="text-xs text-slate-500">Total referrals</div><div class="text-2xl font-bold mt-1"><?= count($list) ?></div></div>
  </div>
  <h3 class="font-bold mt-6 mb-2">Your referrals</h3>
  <table class="w-full text-sm">
    <thead class="text-slate-500 text-left"><tr><th class="p-2">Email</th><th class="p-2">Joined</th><th class="p-2">Commission</th></tr></thead>
    <tbody>
    <?php foreach ($list as $r): ?>
      <tr class="border-t"><td class="p-2"><?= e($r['email']) ?></td><td class="p-2"><?= e($r['created_at']) ?></td><td class="p-2"><?= fmt_money($r['commission_usd']) ?></td></tr>
    <?php endforeach; if(!$list): ?><tr><td colspan="3" class="p-6 text-center text-slate-400">No referrals yet</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
