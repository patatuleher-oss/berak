<div class="max-w-md mx-auto py-16 px-4">
  <div class="card shadow-soft p-7">
    <h1 class="text-2xl font-bold">Create your account</h1>
    <p class="text-sm text-slate-500 mt-1">It only takes 30 seconds.</p>
    <?php if (!empty($error)): ?><div class="mt-4 bg-rose-50 border border-rose-100 text-rose-600 text-sm p-3 rounded-lg"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="mt-5 space-y-4" id="reg-form">
      <?= csrf_field() ?>
      <div>
        <label class="text-sm font-medium">Name</label>
        <input name="name" required class="w-full mt-1 px-3 py-2 border rounded-lg" value="<?= e($_POST['name'] ?? '') ?>">
      </div>
      <div>
        <label class="text-sm font-medium">Email <span class="text-xs text-slate-400">(no dot in local part)</span></label>
        <input type="email" name="email" id="reg-email" required class="w-full mt-1 px-3 py-2 border rounded-lg" value="<?= e($_POST['email'] ?? '') ?>">
        <div id="reg-email-err" class="text-xs text-rose-500 mt-1 hidden"></div>
      </div>
      <div>
        <label class="text-sm font-medium">PIN <span class="text-xs text-slate-400">(6-12 digits)</span></label>
        <input name="pin" inputmode="numeric" pattern="\d{6,12}" required class="w-full mt-1 px-3 py-2 border rounded-lg font-mono">
      </div>
      <input type="hidden" name="ref" value="<?= e($_GET['ref'] ?? ($_COOKIE['ref'] ?? '')) ?>">
      <button class="btn btn-primary w-full justify-center">Create Account</button>
    </form>
    <p class="mt-4 text-sm text-center text-slate-500">Already have an account? <a class="text-emerald-600" href="<?= url('/login') ?>">Login</a></p>
  </div>
</div>
<script>
document.getElementById('reg-email').addEventListener('blur', function(){
  var v = this.value.trim();
  var err = document.getElementById('reg-email-err');
  err.classList.add('hidden');
  if (!v) return;
  if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(v)) { err.textContent='Invalid email format'; err.classList.remove('hidden'); return; }
  var local = v.split('@')[0];
  if (local.indexOf('.') !== -1) { err.textContent='Email local-part cannot contain dot. e.g. ad.aw@gmail.com is not allowed'; err.classList.remove('hidden'); }
});
</script>
