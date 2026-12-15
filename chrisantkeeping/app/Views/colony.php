<?= $this->extend('layout') ?><?= $this->section('content') ?>
<?php if (! $colony): ?><section class="not-found"><p class="eyebrow">No trail found</p><h1>This colony is resting.</h1><a class="text-link" href="<?= site_url('/') ?>">Return home ↗</a></section><?php else: ?><article class="article"><p class="eyebrow">COLONY PROFILE</p><h1><?= esc($colony['name']) ?></h1><p class="lead"><?= esc($colony['summary']) ?></p><div class="article-body"><?= nl2br(esc($colony['description'])) ?></div></article><?php endif; ?>
<?= $this->endSection() ?>
