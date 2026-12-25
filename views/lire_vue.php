<?php
$esc = static fn (mixed $v): string => htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$post = is_array($post ?? null) ? $post : [];
?>
<div class="container-fluid py-3" style="max-width: 800px;">
    <h2 class="h3"><?= $esc($post['titre'] ?? ''); ?></h2>
    <p class="text-muted small"><?= laLang('blog_par', null, $esc($post['auteur_nom'] ?? '')); ?> — <?= $esc($post['created_at'] ?? ''); ?></p>
    <div class="mt-3"><?= nl2br($esc($post['contenu'] ?? '')); ?></div>
    <div class="mt-4">
        <a href="<?= $esc($app->base_url('blog/index')); ?>" class="btn btn-secondary"><?= laLang('blog_retour'); ?></a>
    </div>
</div>
