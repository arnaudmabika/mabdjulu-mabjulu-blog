<?php
$esc = static fn (mixed $v): string => htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$post = is_array($post ?? null) ? $post : [];
$jeton = (string) ($jeton ?? session()->csrfToken());
$id = (int) ($post['id'] ?? 0);
?>
<div class="container-fluid py-3" style="max-width: 800px;">
    <h2 class="h4 mb-3"><?= laLang('blog_modifier_titre'); ?></h2>
    <form method="post" action="<?= $esc($app->base_url('blog/enregistrer')); ?>">
        <input type="hidden" name="le__csrf" value="<?= $esc($jeton); ?>" />
        <input type="hidden" name="id" value="<?= $id; ?>" />
        <div class="mb-3">
            <label class="form-label"><?= laLang('blog_titre_article'); ?></label>
            <input type="text" name="titre" class="form-control" value="<?= $esc($post['titre'] ?? ''); ?>" required />
        </div>
        <div class="mb-3">
            <label class="form-label"><?= laLang('blog_contenu'); ?></label>
            <textarea name="contenu" class="form-control" rows="8" required><?= $esc($post['contenu'] ?? ''); ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label"><?= laLang('blog_statut'); ?></label>
            <select name="statut" class="form-select">
                <option value="brouillon" <?= ($post['statut'] ?? '') === 'brouillon' ? 'selected' : ''; ?>><?= laLang('blog_brouillon'); ?></option>
                <option value="publie" <?= ($post['statut'] ?? '') === 'publie' ? 'selected' : ''; ?>><?= laLang('blog_publie'); ?></option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary"><?= laLang('blog_enregistrer'); ?></button>
        <a href="<?= $esc($app->base_url('blog/index')); ?>" class="btn btn-secondary"><?= laLang('blog_retour'); ?></a>
    </form>
</div>
