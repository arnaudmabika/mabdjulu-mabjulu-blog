<?php

declare(strict_types=1);

namespace MabDJULU\Modules\Blog\Controllers;

use App\Controllers\BaseControllers;
use MabDJULU\Modules\Blog\Models\Post;

class Blog extends BaseControllers
{
    /** @return list<string> */
    public function actions(): array
    {
        return ['index', 'lire', 'creer', 'modifier', 'enregistrer', 'supprimer'];
    }

    private function utilisateurId(): int
    {
        return (int) (getSess('id_user') ?? 0);
    }

    private function utilisateurNom(): string
    {
        $nom = trim((string) (getSess('name_user') ?? ''));
        return $nom !== '' ? $nom : 'Anonyme';
    }

    public function index(): void
    {
        $page = max(1, (int) ($this->param(1) ?? 1));
        $estAdmin = estAdmin();
        $posts = (new Post())->tous(false, $page, 10);
        viewsAll('blog/index', [
            'app' => $this,
            'titre' => \App\AppConfigurations::NOM_APPLICATION . ' | ' . laLang('blog_titre'),
            'posts' => $posts,
            'total' => (new Post())->countAll(false),
            'page' => $page,
            'estAdmin' => $estAdmin,
            'jeton' => session()->csrfToken(),
        ]);
    }

    public function lire(): void
    {
        $slug = (string) ($this->param(1) ?? '');
        $post = (new Post())->trouverParSlug($slug);
        if ($post === null || ($post['statut'] ?? '') !== 'publie' && !estAdmin()) {
            setFlash('notifs_gritter_error', laLang('blog_erreur_introuvable'));
            redirect()->to('blog/index');
            return;
        }
        viewsAll('blog/lire', [
            'app' => $this,
            'titre' => \App\AppConfigurations::NOM_APPLICATION . ' | ' . (string) ($post['titre'] ?? ''),
            'post' => $post,
        ]);
    }

    public function creer(): void
    {
        if (!$this->estPost()) {
            redirect()->to('blog/index');
            return;
        }
        if ($this->refuserSiNonAdmin()) {
            return;
        }
        $titre = trim((string) $this->input('titre', ''));
        $contenu = trim((string) $this->input('contenu', ''));
        $statut = (string) $this->input('statut', 'brouillon');
        if (!in_array($statut, ['brouillon', 'publie'], true)) {
            $statut = 'brouillon';
        }
        if ($titre === '' || $contenu === '') {
            setFlash('notifs_gritter_error', laLang('blog_erreur_champs'));
            redirect()->to('blog/index');
            return;
        }
        $slug = $this->genererSlug($titre);
        $id = (new Post())->creer([
            'titre' => $titre,
            'slug' => $slug,
            'contenu' => $contenu,
            'auteur_id' => $this->utilisateurId(),
            'auteur_nom' => $this->utilisateurNom(),
            'statut' => $statut,
        ]);
        if ($id <= 0) {
            setFlash('notifs_gritter_error', laLang('blog_erreur_action'));
        } else {
            setFlash('notifs_gritter_success', laLang('blog_cree'));
        }
        redirect()->to('blog/index');
    }

    public function modifier(): void
    {
        if ($this->refuserSiNonAdmin()) {
            return;
        }
        $id = (int) ($this->param(1) ?? $this->input('id', 0));
        $post = $id > 0 ? (new Post())->trouver($id) : null;
        if ($post === null) {
            setFlash('notifs_gritter_error', laLang('blog_erreur_introuvable'));
            redirect()->to('blog/index');
            return;
        }
        viewsAll('blog/modifier', [
            'app' => $this,
            'titre' => \App\AppConfigurations::NOM_APPLICATION . ' | ' . laLang('blog_modifier_titre'),
            'post' => $post,
            'jeton' => session()->csrfToken(),
        ]);
    }

    public function enregistrer(): void
    {
        if ($this->refuserSiNonAdmin()) {
            return;
        }
        if (!$this->estPost()) {
            redirect()->to('blog/index');
            return;
        }
        $id = (int) $this->input('id', 0);
        $post = $id > 0 ? (new Post())->trouver($id) : null;
        if ($post === null) {
            redirect()->to('blog/index');
            return;
        }
        $titre = trim((string) $this->input('titre', ''));
        $contenu = trim((string) $this->input('contenu', ''));
        $statut = (string) $this->input('statut', 'brouillon');
        if (!in_array($statut, ['brouillon', 'publie'], true)) {
            $statut = 'brouillon';
        }
        if ($titre === '' || $contenu === '') {
            setFlash('notifs_gritter_error', laLang('blog_erreur_champs'));
            redirect()->to('blog/modifier/' . $id);
            return;
        }
        (new Post())->modifier($id, [
            'titre' => $titre,
            'slug' => $this->genererSlug($titre),
            'contenu' => $contenu,
            'statut' => $statut,
        ]);
        setFlash('notifs_gritter_success', laLang('blog_modifie'));
        redirect()->to('blog/index');
    }

    public function supprimer(): void
    {
        if ($this->refuserSiNonAdmin()) {
            return;
        }
        if (!$this->estPost()) {
            redirect()->to('blog/index');
            return;
        }
        $id = (int) ($this->param(1) ?? $this->input('id', 0));
        if ($id <= 0) {
            redirect()->to('blog/index');
            return;
        }
        (new Post())->supprimer($id);
        setFlash('notifs_gritter_success', laLang('blog_supprime'));
        redirect()->to('blog/index');
    }

    private function genererSlug(string $titre): string
    {
        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $titre) ?? '', '-'));
        if ($slug === '') {
            $slug = 'article-' . time();
        }
        return $slug;
    }
}
