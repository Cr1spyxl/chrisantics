<?= $this->extend('layout') ?><?= $this->section('content') ?>
<section class="auth-card"><p class="eyebrow">Account recovery</p><h1>Find your way back.</h1><?php if ($message): ?><p class="notice"><?= esc($message) ?></p><?php endif; ?><form method="post" action="<?= site_url('forgot-password') ?>"><?= csrf_field() ?><label>Email<input type="email" name="email" maxlength="254" required></label><button class="button">Send reset link</button></form><a class="text-link" href="<?= site_url('login') ?>">Back to sign in</a></section>
<?= $this->endSection() ?>
