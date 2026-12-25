<?php

declare(strict_types=1);

namespace MabDJULU\Modules\Blog\Models;

use App\Models\BaseModels;
use App\Perso\MyQueryPerso3;

final class Post extends BaseModels
{
    public function tous(bool $publiesSeulement = false, int $page = 1, int $parPage = 20): array
    {
        $qb = (new MyQueryPerso3())
            ->select(['id', 'titre', 'slug', 'auteur_nom', 'statut', 'created_at'])
            ->from('blog_posts')
            ->orderBy(['created_at' => 'DESC']);
        if ($publiesSeulement) {
            $qb->where(['statut' => 'publie']);
        }
        try {
            return $qb->forPage(max(1, $page), max(1, $parPage))->getArray($this->pdo_gle) ?: [];
        } catch (\Throwable) {
            return [];
        }
    }

    public function countAll(bool $publiesSeulement = false): int
    {
        $qb = (new MyQueryPerso3())->from('blog_posts');
        if ($publiesSeulement) {
            $qb->where(['statut' => 'publie']);
        }
        try {
            return $qb->count($this->pdo_gle);
        } catch (\Throwable) {
            return 0;
        }
    }

    public function trouver(int $id): ?array
    {
        if ($id <= 0) {
            return null;
        }
        try {
            $res = (new MyQueryPerso3())
                ->select(['id', 'titre', 'slug', 'contenu', 'auteur_id', 'auteur_nom', 'statut', 'created_at', 'updated_at'])
                ->from('blog_posts')
                ->where(['id' => $id])
                ->firstArray($this->pdo_gle);
        } catch (\Throwable) {
            return null;
        }
        return is_array($res) && $res !== [] ? $res : null;
    }

    public function trouverParSlug(string $slug): ?array
    {
        if ($slug === '') {
            return null;
        }
        try {
            $res = (new MyQueryPerso3())
                ->select(['id', 'titre', 'slug', 'contenu', 'auteur_id', 'auteur_nom', 'statut', 'created_at', 'updated_at'])
                ->from('blog_posts')
                ->where(['slug' => $slug])
                ->firstArray($this->pdo_gle);
        } catch (\Throwable) {
            return null;
        }
        return is_array($res) && $res !== [] ? $res : null;
    }

    public function creer(array $donnees): int
    {
        try {
            (new MyQueryPerso3())
                ->insert('blog_posts', [
                    'titre' => (string) ($donnees['titre'] ?? ''),
                    'slug' => (string) ($donnees['slug'] ?? ''),
                    'contenu' => (string) ($donnees['contenu'] ?? ''),
                    'auteur_id' => (int) ($donnees['auteur_id'] ?? 0),
                    'auteur_nom' => (string) ($donnees['auteur_nom'] ?? ''),
                    'statut' => (string) ($donnees['statut'] ?? 'brouillon'),
                ])
                ->execute($this->pdo_gle, 'BOOL');
        } catch (\Throwable) {
            return 0;
        }
        try {
            $res = (new MyQueryPerso3())
                ->select(['id'])
                ->from('blog_posts')
                ->where(['slug' => (string) ($donnees['slug'] ?? '')])
                ->firstArray($this->pdo_gle);
        } catch (\Throwable) {
            return 0;
        }
        return is_array($res) ? (int) ($res['id'] ?? 0) : 0;
    }

    public function modifier(int $id, array $donnees): bool
    {
        if ($id <= 0) {
            return false;
        }
        $champs = [];
        foreach (['titre', 'slug', 'contenu', 'statut'] as $champ) {
            if (array_key_exists($champ, $donnees)) {
                $champs[$champ] = $donnees[$champ];
            }
        }
        if ($champs === []) {
            return false;
        }
        try {
            (new MyQueryPerso3())
                ->update('blog_posts', $champs)
                ->where(['id' => $id])
                ->execute($this->pdo_gle, 'BOOL');
        } catch (\Throwable) {
            return false;
        }
        return true;
    }

    public function supprimer(int $id): bool
    {
        if ($id <= 0) {
            return false;
        }
        try {
            (new MyQueryPerso3())
                ->delete('blog_posts')
                ->where(['id' => $id])
                ->execute($this->pdo_gle, 'BOOL');
        } catch (\Throwable) {
            return false;
        }
        return true;
    }
}
