<?php
$title = 'Mail Testi - NÖHÜ Siber Güvenlik Platformu';
?>
<div class="max-w-2xl mx-auto px-4 py-12">
    <div class="cyber-card p-8 border border-slate-800/80 shadow-xl">
        <h2 class="text-xl font-bold text-white mb-1"><i class="fa-solid fa-envelope-circle-check text-cyan-400 mr-2"></i>Doğrulama Maili Testi</h2>
        <p class="text-xs text-slate-400 mb-6">Kayıtta doğrulama kodu gelmiyorsa buradan test maili gönderip hangi adımda takıldığını görebilirsiniz.</p>

        <div class="grid grid-cols-2 gap-2 text-xs mb-6 font-mono">
            <div class="text-slate-400">SMTP sunucu</div><div class="text-slate-200"><?= e($status['server']) ?></div>
            <div class="text-slate-400">Port</div><div class="text-slate-200"><?= e($status['port']) ?></div>
            <div class="text-slate-400">Kullanıcı</div><div class="text-slate-200"><?= e($status['username']) ?></div>
            <div class="text-slate-400">Şifre girilmiş mi?</div>
            <div class="<?= $status['password_set'] ? 'text-emerald-400' : 'text-red-400' ?>"><?= $status['password_set'] ? 'Evet' : 'HAYIR → config.php içinde mail.password boş' ?></div>
        </div>

        <form action="<?= e('/admin/mail-test') ?>" method="POST" class="flex gap-2">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="email" name="to" value="<?= e($to) ?>" required
                class="flex-1 px-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-sm text-white focus:outline-none focus:border-blue-500">
            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium">Test Maili Gönder</button>
        </form>

        <?php if (is_array($result)): ?>
        <div class="mt-6 p-4 rounded-lg border <?= $result[0] ? 'border-emerald-700 bg-emerald-950/40' : 'border-red-700 bg-red-950/40' ?>">
            <div class="text-sm font-semibold <?= $result[0] ? 'text-emerald-300' : 'text-red-300' ?>"><?= e($result[1]) ?></div>
            <ol class="mt-3 space-y-1 text-[11px] font-mono text-slate-300 list-decimal list-inside">
                <?php foreach ($result[2] as $step): ?>
                <li class="break-all"><?= e((string)$step) ?></li>
                <?php endforeach; ?>
            </ol>
        </div>
        <?php endif; ?>
    </div>
</div>
