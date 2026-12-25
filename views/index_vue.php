<?php
$esc = static fn (mixed $v): string => htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$posts = is_array($posts ?? null) ? $posts : [];
$total = (int) ($total ?? 0);
$page = (int) ($page ?? 1);
$estAdmin = (bool) ($estAdmin ?? false);
$jeton = (string) ($jeton ?? session()->csrfToken());
?>
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0"><?= laLang('blog_titre'); ?></h2>
    </div>

    <?php if ($estAdmin): ?>
    <div class="card mb-3">
        <div class="card-header"><?= laLang('blog_creer_titre'); ?></div>
        <div class="card-body">
            <form method="post" action="<?= $esc($app->base_url('blog/creer')); ?>">
                <input type="hidden" name="le__csrf" value="<?= $esc($jeton); ?>" />
                <div class="mb-2">
                    <input type="text" name="titre" class="form-control" placeholder="<?= laLang('blog_titre_article'); ?>" required />
                </div>
                <div class="mb-2">
                    <textarea name="contenu" class="form-control" rows="4" placeholder="<?= laLang('blog_contenu'); ?>" required></textarea>
                </div>
                <div class="mb-2">
                    <select name="statut" class="form-select">
                        <option value="brouillon"><?= laLang('blog_brouillon'); ?></option>
                        <option value="publie"><?= laLang('blog_publie'); ?></option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary"><?= laLang('blog_creer'); ?></button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <div class="list-group">
        <?php foreach ($posts as $p): ?>
            <a href="<?= $esc($app->base_url('blog/lire/' . ($p['slug'] ?? ''))); ?>" class="list-group-item list-group-item-action">
                <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1"><?= $esc($p['titre'] ?? ''); ?></h5>
                    <small><?= $esc($p['created_at'] ?? ''); ?></small>
                </div>
                <p class="mb-1 text-muted small"><?= laLang('blog_par', null, $esc($p['auteur_nom'] ?? '')); ?></p>
                <?php if ($estAdmin): ?>
                    <small>
                        <a href="<?= $esc($app->base_url('blog/modifier/' . (int) ($p['id'] ?? 0))); ?>"><?= laLang('blog_modifier'); ?></a>
                        <form method="post" action="<?= $esc($app->base_url('blog/supprimer/' . (int) ($p['id'] ?? 0))); ?>" class="d-inline">
                            <input type="hidden" name="le__csrf" value="<?= $esc($jeton); ?>" />
                            <button type="submit" class="btn btn-link btn-sm text-danger p-0"><?= laLang('blog_supprimer'); ?></button>
                        </form>
                    </small>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
        <?php if ($posts === []): ?>
            <div class="list-group-item text-muted"><?= laLang('blog_aucun'); ?></div>
        <?php endif; ?>
    </div>
    <div class="mt-2 text-muted small"><?= laLang('blog_total', null, $total); ?></div>
</div>
